<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'labtech') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Include database configuration
require_once __DIR__ . '/../../config/database.php';

$database = new Database();
$pdo = $database->getConnection();
if (!$pdo) {
    throw new Exception('Database connection failed');
}

try {
    // Get lab technician ID from session
    // $labTechId = $_SESSION['lab_tech_id'] ?? null;
    // if (!$labTechId) {
    //     throw new Exception('Lab technician ID not found in session');
    // }

    // Get total test samples (facility + self-test)
    $totalFacilitySamplesQuery = "SELECT COUNT(*) as total FROM lab_tech_FacilityTest_samples";
    $totalFacilitySamplesStmt = $pdo->prepare($totalFacilitySamplesQuery);
    $totalFacilitySamplesStmt->execute();
    $totalFacilitySamples = $totalFacilitySamplesStmt->fetchColumn();

    $totalSelfSamplesQuery = "SELECT COUNT(*) as total FROM lab_tech_selfTest_samples";
    $totalSelfSamplesStmt = $pdo->prepare($totalSelfSamplesQuery);
    $totalSelfSamplesStmt->execute();
    $totalSelfSamples = $totalSelfSamplesStmt->fetchColumn();

    $totalTestSamples = $totalFacilitySamples + $totalSelfSamples;

    // Get today's test samples
    $today = date('Y-m-d');
    $todayFacilitySamplesQuery = "SELECT COUNT(*) as total FROM lab_tech_FacilityTest_samples WHERE DATE(created_at) = :today";
    $todayFacilitySamplesStmt = $pdo->prepare($todayFacilitySamplesQuery);
    $todayFacilitySamplesStmt->execute(['today' => $today]);
    $todayFacilitySamples = $todayFacilitySamplesStmt->fetchColumn();

    $todaySelfSamplesQuery = "SELECT COUNT(*) as total FROM lab_tech_selfTest_samples WHERE DATE(created_at) = :today";
    $todaySelfSamplesStmt = $pdo->prepare($todaySelfSamplesQuery);
    $todaySelfSamplesStmt->execute(['today' => $today]);
    $todaySelfSamples = $todaySelfSamplesStmt->fetchColumn();

    $todayTestSamples = $todayFacilitySamples + $todaySelfSamples;

    // Get pending samples (facility + self-test)
    $pendingFacilitySamplesQuery = "SELECT COUNT(*) as total FROM lab_tech_FacilityTest_samples WHERE status = 'pending'";
    $pendingFacilitySamplesStmt = $pdo->prepare($pendingFacilitySamplesQuery);
    $pendingFacilitySamplesStmt->execute();
    $pendingFacilitySamples = $pendingFacilitySamplesStmt->fetchColumn();

    $pendingSelfSamplesQuery = "SELECT COUNT(*) as total FROM lab_tech_selfTest_samples WHERE status = 'pending'";
    $pendingSelfSamplesStmt = $pdo->prepare($pendingSelfSamplesQuery);
    $pendingSelfSamplesStmt->execute();
    $pendingSelfSamples = $pendingSelfSamplesStmt->fetchColumn();

    $pendingSamples = $pendingFacilitySamples + $pendingSelfSamples;

    // Get completed results (facility + self-test)
    $completedFacilityResultsQuery = "SELECT COUNT(*) as total FROM lab_tech_facilitytest_results WHERE status IN ('completed', 'sent')";
    $completedFacilityResultsStmt = $pdo->prepare($completedFacilityResultsQuery);
    $completedFacilityResultsStmt->execute();
    $completedFacilityResults = $completedFacilityResultsStmt->fetchColumn();

    $completedSelfResultsQuery = "SELECT COUNT(*) as total FROM lab_tech_selftest_results WHERE status IN ('completed', 'sent')";
    $completedSelfResultsStmt = $pdo->prepare($completedSelfResultsQuery);
    $completedSelfResultsStmt->execute();
    $completedSelfResults = $completedSelfResultsStmt->fetchColumn();

    $completedResults = $completedFacilityResults + $completedSelfResults;

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'totalTestSamples' => (int)$totalTestSamples,
        'todayTestSamples' => (int)$todayTestSamples,
        'pendingSamples' => (int)$pendingSamples,
        'completedResults' => (int)$completedResults
    ]);

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>