<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'counsellor') {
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
    // Get counsellor ID from session
    $counsellorId = $_SESSION['counsellor_id'] ?? null;
    // For testing, use a dummy ID if not set
    if (!$counsellorId) {
        $counsellorId = 1; // dummy
    }

    // Get total sessions count
    $totalSessionsQuery = "
        SELECT COUNT(*) as total
        FROM patient_counselling_sessions
        WHERE counsellor_id = :counsellor_id
    ";
    $totalSessionsStmt = $pdo->prepare($totalSessionsQuery);
    $totalSessionsStmt->execute(['counsellor_id' => $counsellorId]);
    $totalSessions = $totalSessionsStmt->fetchColumn();

    // Get today's sessions count
    $today = date('Y-m-d');
    $todaySessionsQuery = "
        SELECT COUNT(*) as total
        FROM patient_counselling_sessions
        WHERE counsellor_id = :counsellor_id
        AND session_date = :today
        AND status = 'scheduled'
    ";
    $todaySessionsStmt = $pdo->prepare($todaySessionsQuery);
    $todaySessionsStmt->execute(['counsellor_id' => $counsellorId, 'today' => $today]);
    $todaySessions = $todaySessionsStmt->fetchColumn();

    // Get pending sessions count (scheduled sessions)
    $pendingSessionsQuery = "
        SELECT COUNT(*) as total
        FROM patient_counselling_sessions
        WHERE counsellor_id = :counsellor_id
        AND status = 'scheduled'
    ";
    $pendingSessionsStmt = $pdo->prepare($pendingSessionsQuery);
    $pendingSessionsStmt->execute(['counsellor_id' => $counsellorId]);
    $pendingSessions = $pendingSessionsStmt->fetchColumn();

    // Get completed sessions count
    $completedSessionsQuery = "
        SELECT COUNT(*) as total
        FROM patient_counselling_sessions
        WHERE counsellor_id = :counsellor_id
        AND status = 'completed'
    ";
    $completedSessionsStmt = $pdo->prepare($completedSessionsQuery);
    $completedSessionsStmt->execute(['counsellor_id' => $counsellorId]);
    $completedSessions = $completedSessionsStmt->fetchColumn();

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'totalAppointments' => (int)$totalSessions,
        'todayAppointments' => (int)$todaySessions,
        'pendingConsultations' => (int)$pendingSessions,
        'completedConsultations' => (int)$completedSessions
    ]);

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>