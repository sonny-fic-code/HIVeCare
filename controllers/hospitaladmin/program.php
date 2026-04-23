<?php
// Include database configuration
require_once '../../config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get the hospital name associated with the logged-in admin
$hospital_name = $_SESSION['affiliated_hospital'] ?? '';
if (empty($hospital_name)) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Hospital affiliation not found in session']);
    exit;
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'get_stats':
            // Count doctor appointments for affiliated doctors
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM patient_doctor_appointments pda JOIN doctors d ON pda.doctor_id = d.doctor_id WHERE d.affiliated_hospital = :hospital_name");
            $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
            $stmt->execute();
            $doctorAppointmentsCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

            // Count counselling sessions for affiliated counsellors
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM patient_counselling_sessions pcs JOIN counsellors c ON pcs.counsellor_id = c.counsellor_id WHERE c.affiliated_hospital = :hospital_name");
            $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
            $stmt->execute();
            $counsellingSessionsCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

            // Count lab tests for patients who have appointments/sessions with affiliated personnel
            $stmt = $db->prepare("SELECT COUNT(DISTINCT pftb.booking_id) as count
                FROM patient_facilityTesting_booking pftb
                WHERE pftb.patient_id IN (
                    SELECT DISTINCT pda.patient_id FROM patient_doctor_appointments pda
                    JOIN doctors d ON pda.doctor_id = d.doctor_id
                    WHERE d.affiliated_hospital = :hospital_name
                    UNION
                    SELECT DISTINCT pcs.patient_id FROM patient_counselling_sessions pcs
                    JOIN counsellors c ON pcs.counsellor_id = c.counsellor_id
                    WHERE c.affiliated_hospital = :hospital_name
                ) AND pftb.status != 'cancelled'");
            $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
            $stmt->execute();
            $labTestsCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

            $totalPrograms = $doctorAppointmentsCount + $counsellingSessionsCount + $labTestsCount;

            echo json_encode([
                'doctorAppointmentsCount' => $doctorAppointmentsCount,
                'counsellingSessionsCount' => $counsellingSessionsCount,
                'labTestsCount' => $labTestsCount,
                'totalPrograms' => $totalPrograms
            ]);
            break;

        case 'get_doctor_appointments':
            $stmt = $db->prepare("SELECT
                pda.patient_appointment_id,
                pda.patient_id,
                pda.doctor_id,
                pda.appointment_date,
                pda.appointment_time,
                pda.mode,
                pda.status,
                pda.created_at,
                d.full_name as doctor_name,
                d.specialty,
                p.patient_code
            FROM patient_doctor_appointments pda
            JOIN doctors d ON pda.doctor_id = d.doctor_id
            LEFT JOIN patients p ON pda.patient_id = p.patient_id
            WHERE d.affiliated_hospital = :hospital_name
            ORDER BY pda.appointment_date DESC, pda.appointment_time DESC
            LIMIT 100");
            $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
            $stmt->execute();
            $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($appointments);
            break;

        case 'get_counselling_sessions':
            $stmt = $db->prepare("SELECT
                pcs.session_id,
                pcs.patient_id,
                pcs.counsellor_id,
                pcs.session_date,
                pcs.session_time,
                pcs.mode,
                pcs.status,
                pcs.created_at,
                c.full_name as counsellor_name,
                c.specialization,
                p.patient_code
            FROM patient_counselling_sessions pcs
            JOIN counsellors c ON pcs.counsellor_id = c.counsellor_id
            LEFT JOIN patients p ON pcs.patient_id = p.patient_id
            WHERE c.affiliated_hospital = :hospital_name
            ORDER BY pcs.session_date DESC, pcs.session_time DESC
            LIMIT 100");
            $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
            $stmt->execute();
            $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($sessions);
            break;

        case 'get_lab_tests':
            $stmt = $db->prepare("SELECT
                pftb.booking_id,
                pftb.patient_id,
                pftb.test_name,
                pftb.hospital,
                pftb.district,
                pftb.appointment_date,
                pftb.appointment_time,
                pftb.status,
                pftb.created_at,
                p.patient_code
            FROM patient_facilityTesting_booking pftb
            LEFT JOIN patients p ON pftb.patient_id = p.patient_id
            WHERE pftb.patient_id IN (
                SELECT DISTINCT pda.patient_id FROM patient_doctor_appointments pda
                JOIN doctors d ON pda.doctor_id = d.doctor_id
                WHERE d.affiliated_hospital = :hospital_name
                UNION
                SELECT DISTINCT pcs.patient_id FROM patient_counselling_sessions pcs
                JOIN counsellors c ON pcs.counsellor_id = c.counsellor_id
                WHERE c.affiliated_hospital = :hospital_name
            ) AND pftb.status != 'cancelled'
            ORDER BY pftb.appointment_date DESC, pftb.appointment_time DESC
            LIMIT 100");
            $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
            $stmt->execute();
            $tests = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($tests);
            break;

        default:
            echo json_encode(['error' => 'Invalid action']);
    }
    exit;
}

// If not a POST request, redirect to program management page
header('Location: /project/views/hospitaladmin/program.php');
exit;
?>