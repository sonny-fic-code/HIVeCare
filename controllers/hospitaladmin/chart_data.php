<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Include database configuration
require_once '../../config/database.php';

// Database connection
$database = new Database();
$pdo = $database->getConnection();

if (!$pdo) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

try {
    // Get Hospital ID from session (admin_id is the primary key)
    $adminId = $_SESSION['admin_id'] ?? null;
    if (!$adminId) {
        throw new Exception('Admin ID not found in session');
    }

    // Get personnel distribution for this hospital
    $hospitalName = $_SESSION['affiliated_hospital'] ?? '';
    $doctorsQuery = "SELECT COUNT(*) as count FROM doctors WHERE status = 'active' AND affiliated_hospital = :hospital_name";
    $doctorsStmt = $pdo->prepare($doctorsQuery);
    $doctorsStmt->execute(['hospital_name' => $hospitalName]);
    $doctors = $doctorsStmt->fetchColumn();

    $counsellorsQuery = "SELECT COUNT(*) as count FROM counsellors WHERE status = 'active' AND affiliated_hospital = :hospital_name";
    $counsellorsStmt = $pdo->prepare($counsellorsQuery);
    $counsellorsStmt->execute(['hospital_name' => $hospitalName]);
    $counsellors = $counsellorsStmt->fetchColumn();

    $labTechsQuery = "SELECT COUNT(*) as count FROM lab_technicians WHERE status = 'active' AND affiliated_hospital = :hospital_name";
    $labTechsStmt = $pdo->prepare($labTechsQuery);
    $labTechsStmt->execute(['hospital_name' => $hospitalName]);
    $labTechs = $labTechsStmt->fetchColumn();

    // Get program activities for this hospital
    $doctorAppointmentsQuery = "
        SELECT COUNT(*) as count
        FROM patient_doctor_appointments pda
        JOIN doctors d ON pda.doctor_id = d.doctor_id
        WHERE d.affiliated_hospital = :hospital_name
    ";
    $doctorAppointmentsStmt = $pdo->prepare($doctorAppointmentsQuery);
    $doctorAppointmentsStmt->execute(['hospital_name' => $hospitalName]);
    $doctorAppointments = $doctorAppointmentsStmt->fetchColumn();

    $counsellingSessionsQuery = "
        SELECT COUNT(*) as count
        FROM patient_counselling_sessions pcs
        JOIN counsellors c ON pcs.counsellor_id = c.counsellor_id
        WHERE c.affiliated_hospital = :hospital_name
    ";
    $counsellingSessionsStmt = $pdo->prepare($counsellingSessionsQuery);
    $counsellingSessionsStmt->execute(['hospital_name' => $hospitalName]);
    $counsellingSessions = $counsellingSessionsStmt->fetchColumn();

    $labTestsQuery = "
        SELECT
            (SELECT COUNT(*) FROM lab_tech_facilitytest_results) +
            (SELECT COUNT(*) FROM lab_tech_selftest_results) as count
    ";
    $labTestsStmt = $pdo->prepare($labTestsQuery);
    $labTestsStmt->execute();
    $labTests = $labTestsStmt->fetchColumn();

    // Get pending tasks count
    try {
        $pendingTasksQuery = "
            SELECT
                (SELECT COUNT(*) FROM hospital_admins_testkit_orders WHERE hospital_name = :hospital_name AND delivery_status = 'pending') +
                (SELECT COUNT(*) FROM hospital_admin_meds_orders WHERE hospital_name = :hospital_name AND delivery_status = 'pending') +
                (SELECT COUNT(*) FROM patient_doctor_appointments pda
                 JOIN doctors d ON pda.doctor_id = d.doctor_id
                 WHERE d.affiliated_hospital = :hospital_name AND pda.status = 'pending') as total
        ";
        $pendingStmt = $pdo->prepare($pendingTasksQuery);
        $pendingStmt->execute(['hospital_name' => $hospitalName]);
        $pendingTasks = $pendingStmt->fetchColumn();
    } catch (Exception $e) {
        error_log("Error fetching pending tasks: " . $e->getMessage());
        $pendingTasks = 0;
    }

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'doctors' => (int)$doctors,
        'counsellors' => (int)$counsellors,
        'labTechs' => (int)$labTechs,
        'doctorAppointments' => (int)$doctorAppointments,
        'counsellingSessions' => (int)$counsellingSessions,
        'labTests' => (int)$labTests,
        'pendingTasks' => (int)$pendingTasks
    ]);

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>