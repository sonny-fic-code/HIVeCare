<?php
// Lab Technician Chart Data Controller
// Provides statistical data for lab technician dashboard charts

// Include database configuration
require_once '../../config/database.php';

// Include lab technician models
require_once '../../models/labtech/LabTechFacilityTestSamples.php';
require_once '../../models/labtech/LabTechSelfTestSamples.php';
require_once '../../models/labtech/LabTechFacilityTestResults.php';
require_once '../../models/labtech/LabTechSelfTestResults.php';

// Start session
session_start();

// Check if user is logged in as lab technician
if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'labtech') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

try {
    // Database connection
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    // Initialize models
    $facilitySamplesModel = new LabTechFacilityTestSamples($db);
    $selfTestSamplesModel = new LabTechSelfTestSamples($db);
    $facilityResultsModel = new LabTechFacilityTestResults($db);
    $selfTestResultsModel = new LabTechSelfTestResults($db);

    // Get counts
    $facilitySamples = $facilitySamplesModel->getSampleCount();
    $selfTestSamples = $selfTestSamplesModel->getSampleCount();
    $facilityResults = $facilityResultsModel->getResultCount();
    $selfTestResults = $selfTestResultsModel->getResultCount();

    // Return data
    echo json_encode([
        'success' => true,
        'facilitySamples' => (int)$facilitySamples,
        'selfTestSamples' => (int)$selfTestSamples,
        'facilityResults' => (int)$facilityResults,
        'selfTestResults' => (int)$selfTestResults
    ]);

} catch (Exception $e) {
    error_log('Error in labtech chart_data: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error fetching chart data']);
}
?>