<?php
// Patient Chart Data Controller
// Provides statistical data for patient dashboard charts

// Include database configuration
require_once '../../config/database.php';

// Include patient models
require_once '../../models/patient/PatientDoctorAppointments.php';
require_once '../../models/patient/PatientCounsellingSessions.php';
require_once '../../models/patient/PatientMeds.php';
require_once '../../models/patient/PatientFacilityTestingBooking.php';

// Start session
session_start();

// Check if user is logged in as patient
if (!isset($_SESSION['patient_id']) || $_SESSION['user_type'] !== 'patient') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$patientId = $_SESSION['patient_id'];

try {
    // Database connection
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    // Initialize models
    $appointmentsModel = new PatientDoctorAppointments($db);
    $counsellingModel = new PatientCounsellingSessions($db);
    $medsModel = new PatientMeds($db);
    $testingModel = new PatientFacilityTestingBooking($db);

    // Get counts
    $doctorAppointments = $appointmentsModel->getAppointmentCount($patientId);
    $counsellingSessions = $counsellingModel->getSessionCount($patientId);
    $medications = $medsModel->getMedicationCount($patientId);
    $testResults = $testingModel->getTestCount($patientId);

    // Return data
    echo json_encode([
        'success' => true,
        'doctorAppointments' => $doctorAppointments,
        'counsellingSessions' => $counsellingSessions,
        'medications' => $medications,
        'testResults' => $testResults
    ]);

} catch (Exception $e) {
    error_log('Error in patient chart_data: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error fetching chart data']);
}
?>