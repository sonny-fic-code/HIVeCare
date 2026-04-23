<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
// if (!isset($_SESSION['username'])) {
//     header('Content-Type: application/json');
//     echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
//     exit;
// }

// Include database configuration
require_once '../../config/database.php';

// Include model classes
require_once '../../models/patient/PatientCounsellingSessions.php';
require_once '../../models/patient/PatientFacilityTestingBooking.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

try {
    // Get NGO ID from session
    $ngoId = $_SESSION['ngoadmin_id'] ?? null;
    if (!$ngoId) {
        throw new Exception('NGO ID not found in session');
    }

    // Get NGO name from ngo_admins table
    $ngoNameQuery = "SELECT ngo_name FROM ngo_admins WHERE admin_id = :ngo_id";
    $ngoNameStmt = $db->prepare($ngoNameQuery);
    $ngoNameStmt->execute(['ngo_id' => $ngoId]);
    $ngoName = $ngoNameStmt->fetchColumn();
    if (!$ngoName) {
        throw new Exception('NGO name not found');
    }

    // Get personnel distribution
    $doctors = $db->prepare("SELECT COUNT(*) FROM doctors WHERE workplace = :ngo_name AND status = 'active'");
    $doctors->execute(['ngo_name' => $ngoName]);
    $doctorsCount = $doctors->fetchColumn();

    $counsellors = $db->prepare("SELECT COUNT(*) FROM counsellors WHERE workplace = :ngo_name AND status = 'active'");
    $counsellors->execute(['ngo_name' => $ngoName]);
    $counsellorsCount = $counsellors->fetchColumn();

    $labTechs = $db->prepare("SELECT COUNT(*) FROM lab_technicians WHERE workplace = :ngo_name AND status = 'active'");
    $labTechs->execute(['ngo_name' => $ngoName]);
    $labTechsCount = $labTechs->fetchColumn();

    // Initialize models for counselling sessions and lab tests
    $counsellingModel = new PatientCounsellingSessions($db);
    $testingModel = new PatientFacilityTestingBooking($db);

    // Get counts
    // Doctor appointments from patient_doctor_appointments (join with doctors to filter by NGO)
    $appointmentsQuery = "SELECT COUNT(*) as count FROM patient_doctor_appointments pda
                         JOIN doctors d ON pda.doctor_id = d.doctor_id
                         WHERE d.workplace = :ngo_name";
    $appointmentsStmt = $db->prepare($appointmentsQuery);
    $appointmentsStmt->execute(['ngo_name' => $ngoName]);
    $doctorAppointments = $appointmentsStmt->fetchColumn();

    $counsellingSessions = $counsellingModel->getSessionCountForNGO($ngoName);
    $labTests = $testingModel->getTestCountForNGO($ngoName);

    // Get pending tasks count (with safe fallback)
    try {
        $pendingTasksQuery = "
            SELECT
                (SELECT COUNT(*) FROM ngo_admins_testkit_orders WHERE hospital_name = :ngo_name AND delivery_status = 'pending') +
                (SELECT COUNT(*) FROM ngo_admin_meds_orders WHERE hospital_name = :ngo_name AND delivery_status = 'pending') +
                (SELECT COUNT(*) FROM patient_doctor_appointments pda
                 JOIN doctors d ON pda.doctor_id = d.doctor_id
                 WHERE d.workplace = :ngo_name AND pda.status = 'pending') as total
        ";
        $pendingStmt = $db->prepare($pendingTasksQuery);
        $pendingStmt->execute(['ngo_name' => $ngoName]);
        $pendingTasks = $pendingStmt->fetchColumn();
    } catch (Exception $e) {
        error_log("Error fetching pending tasks: " . $e->getMessage());
        $pendingTasks = 0;
    }

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'doctors' => (int)$doctorsCount,
        'counsellors' => (int)$counsellorsCount,
        'labTechs' => (int)$labTechsCount,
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
