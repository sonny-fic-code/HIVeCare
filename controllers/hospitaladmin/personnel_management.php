<?php
// Include database configuration
require_once '../../config/database.php';

// Include models
require_once '../../models/hospitaladmin/DoctorHospital.php';
require_once '../../models/hospitaladmin/CounsellorHospital.php';
require_once '../../models/hospitaladmin/LabTechnicianHospital.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize models
$doctorModel = new DoctorHospital($db);
$counsellorModel = new CounsellorHospital($db);
$labTechModel = new LabTechnicianHospital($db);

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
            $doctorCount = $doctorModel->countByHospital($hospital_name);
            $counsellorCount = $counsellorModel->countByHospital($hospital_name);
            $labTechCount = $labTechModel->countByHospital($hospital_name);
            $totalPersonnel = $doctorCount + $counsellorCount + $labTechCount;

            echo json_encode([
                'doctorCount' => $doctorCount,
                'counsellorCount' => $counsellorCount,
                'labTechCount' => $labTechCount,
                'totalPersonnel' => $totalPersonnel
            ]);
            break;

        case 'get_doctors':
            $doctors = $doctorModel->getAllByHospital($hospital_name);
            echo json_encode($doctors);
            break;

        case 'get_counsellors':
            $counsellors = $counsellorModel->getAllByHospital($hospital_name);
            echo json_encode($counsellors);
            break;

        case 'get_lab_technicians':
            $labTechs = $labTechModel->getAllByHospital($hospital_name);
            echo json_encode($labTechs);
            break;

        default:
            echo json_encode(['error' => 'Invalid action']);
    }
    exit;
}

// If not a POST request, redirect to personnel management page
header('Location: /project/views/hospitaladmin/personnel_management.php');
exit;
?>