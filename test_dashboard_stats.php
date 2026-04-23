<?php
// Test dashboard stats
require_once 'config/database.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();

    // Get total test samples (facility + self-test)
    $totalFacilitySamples = $pdo->query("SELECT COUNT(*) FROM lab_tech_FacilityTest_samples")->fetchColumn();
    $totalSelfSamples = $pdo->query("SELECT COUNT(*) FROM lab_tech_selfTest_samples")->fetchColumn();
    $totalTestSamples = $totalFacilitySamples + $totalSelfSamples;

    // Get today's test samples
    $today = date('Y-m-d');
    $todayFacilitySamples = $pdo->prepare("SELECT COUNT(*) FROM lab_tech_FacilityTest_samples WHERE DATE(created_at) = ?");
    $todayFacilitySamples->execute([$today]);
    $todayFacilitySamples = $todayFacilitySamples->fetchColumn();

    $todaySelfSamples = $pdo->prepare("SELECT COUNT(*) FROM lab_tech_selfTest_samples WHERE DATE(created_at) = ?");
    $todaySelfSamples->execute([$today]);
    $todaySelfSamples = $todaySelfSamples->fetchColumn();

    $todayTestSamples = $todayFacilitySamples + $todaySelfSamples;

    // Get pending samples
    $pendingFacilitySamples = $pdo->query("SELECT COUNT(*) FROM lab_tech_FacilityTest_samples WHERE status = 'pending'")->fetchColumn();
    $pendingSelfSamples = $pdo->query("SELECT COUNT(*) FROM lab_tech_selfTest_samples WHERE status = 'pending'")->fetchColumn();
    $pendingSamples = $pendingFacilitySamples + $pendingSelfSamples;

    // Get completed results
    $completedFacilityResults = $pdo->query("SELECT COUNT(*) FROM lab_tech_facilitytest_results WHERE status IN ('completed', 'sent')")->fetchColumn();
    $completedSelfResults = $pdo->query("SELECT COUNT(*) FROM lab_tech_selftest_results WHERE status IN ('completed', 'sent')")->fetchColumn();
    $completedResults = $completedFacilityResults + $completedSelfResults;

    echo "Dashboard Stats:\n";
    echo "Total Test Samples: $totalTestSamples\n";
    echo "Today's Test Samples: $todayTestSamples\n";
    echo "Pending Samples: $pendingSamples\n";
    echo "Completed Results: $completedResults\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>