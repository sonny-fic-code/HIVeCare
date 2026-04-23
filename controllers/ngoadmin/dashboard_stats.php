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

try {
    // Get NGO ID from session
    $ngoId = $_SESSION['ngoadmin_id'] ?? null;
    if (!$ngoId) {
        throw new Exception('NGO ID not found in session');
    }

    // Initialize database connection
    $database = new Database();
    $pdo = $database->getConnection();

    if (!$pdo) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    // Get NGO name from ngo_admins table
    $ngoNameQuery = "SELECT ngo_name FROM ngo_admins WHERE admin_id = :ngo_id";
    $ngoNameStmt = $pdo->prepare($ngoNameQuery);
    $ngoNameStmt->execute(['ngo_id' => $ngoId]);
    $ngoName = $ngoNameStmt->fetchColumn();
    if (!$ngoName) {
        throw new Exception('NGO name not found');
    }

    // Get total affiliated personnel count
    $personnelQuery = "
        SELECT
            (SELECT COUNT(*) FROM doctors WHERE workplace = :ngo_name AND status = 'active') +
            (SELECT COUNT(*) FROM counsellors WHERE workplace = :ngo_name AND status = 'active') +
            (SELECT COUNT(*) FROM lab_technicians WHERE workplace = :ngo_name AND status = 'active') as total
    ";
    $personnelStmt = $pdo->prepare($personnelQuery);
    $personnelStmt->execute(['ngo_name' => $ngoName]);
    $totalPersonnel = $personnelStmt->fetchColumn();

    // Get total program activities (doctor appointments + counselling sessions + lab tests)
    $programQuery = "
        SELECT
            (SELECT COUNT(*) FROM doctor_appointments da
             JOIN doctors d ON da.doctor_id = d.doctor_id
             WHERE d.workplace = :ngo_name) +
            (SELECT COUNT(*) FROM patient_counselling_sessions pcs
             JOIN counsellors c ON pcs.counsellor_id = c.counsellor_id
             WHERE c.workplace = :ngo_name) +
            (SELECT COUNT(*) FROM lab_tech_facilitytest_results) +
            (SELECT COUNT(*) FROM lab_tech_selftest_results) as total
    ";
    $programStmt = $pdo->prepare($programQuery);
    $programStmt->execute(['ngo_name' => $ngoName]);
    $totalPrograms = $programStmt->fetchColumn();

    // Get active doctors count
    $activeDoctorsQuery = "
        SELECT COUNT(*) as total
        FROM doctors
        WHERE workplace = :ngo_name
        AND status = 'active'
    ";
    $activeDoctorsStmt = $pdo->prepare($activeDoctorsQuery);
    $activeDoctorsStmt->execute(['ngo_name' => $ngoName]);
    $activeDoctors = $activeDoctorsStmt->fetchColumn();

    // Get pending tasks (unapproved orders, pending appointments, etc.)
    $pendingTasksQuery = "
        SELECT
            (SELECT COUNT(*) FROM ngo_admins_testkit_orders WHERE hospital_name = :ngo_name AND delivery_status = 'pending') +
            (SELECT COUNT(*) FROM ngo_admin_meds_orders WHERE hospital_name = :ngo_name AND delivery_status = 'pending') +
            (SELECT COUNT(*) FROM doctor_appointments da
             JOIN doctors d ON da.doctor_id = d.doctor_id
             WHERE d.workplace = :ngo_name AND da.status = 'pending') as total
    ";
    $pendingTasksStmt = $pdo->prepare($pendingTasksQuery);
    $pendingTasksStmt->execute(['ngo_name' => $ngoName, 'ngo_id' => $ngoId]);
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