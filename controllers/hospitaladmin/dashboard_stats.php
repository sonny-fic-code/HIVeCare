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

    // Get total personnel count (doctors + counsellors + lab technicians) for this hospital
    $hospitalName = $_SESSION['affiliated_hospital'] ?? '';
    $personnelQuery = "
        SELECT
            (SELECT COUNT(*) FROM doctors WHERE status = 'active' AND affiliated_hospital = :hospital_name) +
            (SELECT COUNT(*) FROM counsellors WHERE status = 'active' AND affiliated_hospital = :hospital_name) +
            (SELECT COUNT(*) FROM lab_technicians WHERE status = 'active' AND affiliated_hospital = :hospital_name) as total
    ";
    $personnelStmt = $pdo->prepare($personnelQuery);
    $personnelStmt->execute(['hospital_name' => $hospitalName]);
    $totalPersonnel = $personnelStmt->fetchColumn();

    // Get total program activities (doctor appointments + counselling sessions + lab tests) for this hospital
    $programQuery = "
        SELECT
            (SELECT COUNT(*) FROM patient_doctor_appointments pda
             JOIN doctors d ON pda.doctor_id = d.doctor_id
             WHERE d.affiliated_hospital = :hospital_name) +
            (SELECT COUNT(*) FROM patient_counselling_sessions pcs
             JOIN counsellors c ON pcs.counsellor_id = c.counsellor_id
             WHERE c.affiliated_hospital = :hospital_name) +
            (SELECT COUNT(*) FROM lab_tech_facilitytest_results) +
            (SELECT COUNT(*) FROM lab_tech_selftest_results) as total
    ";
    $programStmt = $pdo->prepare($programQuery);
    $programStmt->execute(['hospital_name' => $hospitalName]);
    $totalPrograms = $programStmt->fetchColumn();

    // Get active doctors count for this hospital
    $activeDoctorsQuery = "
        SELECT COUNT(*) as total
        FROM doctors
        WHERE status = 'active' AND affiliated_hospital = :hospital_name
    ";
    $activeDoctorsStmt = $pdo->prepare($activeDoctorsQuery);
    $activeDoctorsStmt->execute(['hospital_name' => $hospitalName]);
    $activeDoctors = $activeDoctorsStmt->fetchColumn();

    // Get pending tasks (unapproved orders, pending appointments, etc.) for this hospital
    $pendingTasksQuery = "
        SELECT
            (SELECT COUNT(*) FROM hospital_admins_testkit_orders WHERE hospital_name = :hospital_name AND delivery_status = 'pending') +
            (SELECT COUNT(*) FROM hospital_admin_meds_orders WHERE hospital_name = :hospital_name AND delivery_status = 'pending') +
            (SELECT COUNT(*) FROM patient_doctor_appointments pda
             JOIN doctors d ON pda.doctor_id = d.doctor_id
             WHERE d.affiliated_hospital = :hospital_name AND pda.status = 'pending') as total
    ";
    $pendingTasksStmt = $pdo->prepare($pendingTasksQuery);
    $pendingTasksStmt->execute(['hospital_name' => $hospitalName]);
    $pendingTasks = $pendingTasksStmt->fetchColumn();

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'totalPersonnel' => (int)$totalPersonnel,
        'totalPrograms' => (int)$totalPrograms,
        'activeDoctors' => (int)$activeDoctors,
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