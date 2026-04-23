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

// Include counsellor models
require_once '../../models/cousellor/CounsellorAppointments.php';
require_once '../../models/cousellor/CounsellorNotes.php';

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
    if (!$counsellorId) {
        throw new Exception('Counsellor ID not found in session');
    }

    // Initialize models
    $appointmentsModel = new CounsellorAppointments($pdo);
    $notesModel = new CounsellorNotes($pdo);

    // Get counts
    $counsellingSessions = $appointmentsModel->getSessionCount($counsellorId);
    $notes = $notesModel->getNoteCount($counsellorId);
    $feedback = 0; // Counsellors may not provide feedback in this system
    $other = 0; // Placeholder

    // Return data
    echo json_encode([
        'success' => true,
        'counsellingSessions' => $counsellingSessions,
        'notes' => $notes,
        'feedback' => $feedback,
        'other' => $other
    ]);

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>