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

    // Get total appointments count
    $totalAppointmentsQuery = "
        SELECT COUNT(*) as total
        FROM doctor_appointments
        WHERE doctor_id = :doctor_id
    ";
    $totalAppointmentsStmt = $pdo->prepare($totalAppointmentsQuery);
    $totalAppointmentsStmt->execute(['doctor_id' => $doctorId]);
    $totalAppointments = $totalAppointmentsStmt->fetchColumn();

    // Get today's appointments count
    $today = date('Y-m-d');
    $todayAppointmentsQuery = "
        SELECT COUNT(*) as total
        FROM doctor_appointments
        WHERE doctor_id = :doctor_id
        AND appointment_date = :today
        AND status = 'scheduled'
    ";
    $todayAppointmentsStmt = $pdo->prepare($todayAppointmentsQuery);
    $todayAppointmentsStmt->execute(['doctor_id' => $doctorId, 'today' => $today]);
    $todayAppointments = $todayAppointmentsStmt->fetchColumn();

    // Get pending consultations count (scheduled appointments)
    $pendingConsultationsQuery = "
        SELECT COUNT(*) as total
        FROM doctor_appointments
        WHERE doctor_id = :doctor_id
        AND status = 'scheduled'
    ";
    $pendingConsultationsStmt = $pdo->prepare($pendingConsultationsQuery);
    $pendingConsultationsStmt->execute(['doctor_id' => $doctorId]);
    $pendingConsultations = $pendingConsultationsStmt->fetchColumn();

    // Get completed consultations count
    $completedConsultationsQuery = "
        SELECT COUNT(*) as total
        FROM doctor_appointments
        WHERE doctor_id = :doctor_id
        AND status = 'completed'
    ";
    $completedConsultationsStmt = $pdo->prepare($completedConsultationsQuery);
    $completedConsultationsStmt->execute(['doctor_id' => $doctorId]);
    $completedConsultations = $completedConsultationsStmt->fetchColumn();

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'totalAppointments' => (int)$totalAppointments,
        'todayAppointments' => (int)$todayAppointments,
        'pendingConsultations' => (int)$pendingConsultations,
        'completedConsultations' => (int)$completedConsultations
    ]);

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>