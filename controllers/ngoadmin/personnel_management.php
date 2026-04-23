<?php
// Include database configuration
require_once '../../config/database.php';

// Include models
require_once '../../models/ngoadmin/NGOAdmin.php';
require_once '../../models/ngoadmin/DoctorNGO.php';
require_once '../../models/ngoadmin/CounsellorNGO.php';
require_once '../../models/ngoadmin/LabTechnicianNGO.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize models
$ngoAdminModel = new NGOAdmin($db);
$doctorModel = new DoctorNGO($db);
$counsellorModel = new CounsellorNGO($db);
$labTechModel = new LabTechnicianNGO($db);

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get the NGO admin data from database
$adminData = $ngoAdminModel->getNGOAdminByUsername($_SESSION['username']);
if (!$adminData) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'NGO admin not found']);
    exit;
}

// Get the NGO name associated with the logged-in admin
$ngo_name = $adminData['ngo_name'] ?? '';
if (empty($ngo_name)) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'NGO affiliation not found']);
    exit;
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'get_stats':
            $doctorCount = $doctorModel->countByNGO($ngo_name);
            $counsellorCount = $counsellorModel->countByNGO($ngo_name);
            $labTechCount = $labTechModel->countByNGO($ngo_name);
            $totalPersonnel = $doctorCount + $counsellorCount + $labTechCount;

            echo json_encode([
                'doctorCount' => $doctorCount,
                'counsellorCount' => $counsellorCount,
                'labTechCount' => $labTechCount,
                'totalPersonnel' => $totalPersonnel
            ]);
            break;

        case 'get_doctors':
            $doctors = $doctorModel->getAllByNGO($ngo_name);
            echo json_encode($doctors);
            break;

        case 'get_counsellors':
            $counsellors = $counsellorModel->getAllByNGO($ngo_name);
            echo json_encode($counsellors);
            break;

        case 'get_lab_technicians':
            $labTechs = $labTechModel->getAllByNGO($ngo_name);
            echo json_encode($labTechs);
            break;

        default:
            echo json_encode(['error' => 'Invalid action']);
    }
    exit;
}

// If not a POST request, redirect to personnel management page
header('Location: /project/views/ngoadmin/personnel_management.php');
exit;
?>
