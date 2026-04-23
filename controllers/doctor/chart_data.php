<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'doctor') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Include database configuration
require_once '../../config/database.php';

// Include doctor models
require_once '../../models/doctor/DoctorAppointments.php';

// Database connection
$database = new Database();
$pdo = $database->getConnection();

if (!$pdo) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

try {
    // Get doctor ID from session
    $doctorId = $_SESSION['doctor_id'] ?? null;
    if (!$doctorId) {
        throw new Exception('Doctor ID not found in session');
    }

    // Get appointment status distribution
    $statusQuery = "
        SELECT
            SUM(CASE WHEN status = 'scheduled' THEN 1 ELSE 0 END) as scheduled,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
            SUM(CASE WHEN status = 'no-show' THEN 1 ELSE 0 END) as no_show
        FROM doctor_appointments
        WHERE doctor_id = :doctor_id
    ";
    $statusStmt = $pdo->prepare($statusQuery);
    $statusStmt->execute(['doctor_id' => $doctorId]);
    $statusData = $statusStmt->fetch(PDO::FETCH_ASSOC);

    // Return data
    echo json_encode([
        'success' => true,
        'scheduled' => (int)($statusData['scheduled'] ?? 0),
        'completed' => (int)($statusData['completed'] ?? 0),
        'cancelled' => (int)($statusData['cancelled'] ?? 0),
        'noShow' => (int)($statusData['no_show'] ?? 0)
    ]);

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>