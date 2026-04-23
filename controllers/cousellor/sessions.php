<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

// Include database connection
require_once '../../config/database.php';
require_once '../../models/cousellor/CounsellorAppointments.php';

// Get POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request data']);
    exit;
}

$action = $data['action'] ?? '';

try {
    $database = new Database();
    $pdo = $database->getConnection();

    if (!$pdo) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    $appointmentsModel = new CounsellorAppointments($pdo);

    // Get counsellor ID from session (you may need to adjust this based on your session structure)
    $counsellor_id = $_SESSION['counsellor_id'] ?? null;

    if (!$counsellor_id) {
        // Try to get counsellor ID from username
        $stmt = $pdo->prepare("SELECT counsellor_id FROM counsellors WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
        $counsellor = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$counsellor) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Counsellor not found']);
            exit;
        }

        $counsellor_id = $counsellor['counsellor_id'];
    }

    switch ($action) {
        case 'get_sessions':
            $appointments = $appointmentsModel->getAppointmentsByCounsellor($counsellor_id);
            $statistics = $appointmentsModel->getAppointmentStatistics($counsellor_id);

            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'appointments' => $appointments,
                'statistics' => $statistics
            ]);
            break;

        case 'get_statistics':
            $statistics = $appointmentsModel->getAppointmentStatistics($counsellor_id);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'statistics' => $statistics]);
            break;

        case 'get_sessions_by_status':
            $status = $data['status'] ?? '';
            if (empty($status)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Status parameter required']);
                exit;
            }

            $appointments = $appointmentsModel->getAppointmentsByStatus($counsellor_id, $status);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'appointments' => $appointments]);
            break;

        case 'get_sessions_by_date':
            $date = $data['date'] ?? '';
            if (empty($date)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Date parameter required']);
                exit;
            }

            $appointments = $appointmentsModel->getAppointmentsByDate($counsellor_id, $date);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'appointments' => $appointments]);
            break;

        case 'update_status':
            $appointment_id = $data['appointment_id'] ?? '';
            $status = $data['status'] ?? '';

            if (empty($appointment_id) || empty($status)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Appointment ID and status required']);
                exit;
            }

            // Validate status
            $valid_statuses = ['scheduled', 'completed', 'cancelled', 'no-show'];
            if (!in_array($status, $valid_statuses)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                exit;
            }

            $result = $appointmentsModel->updateAppointmentStatus($appointment_id, $status);

            if ($result) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Session status updated successfully']);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Failed to update session status']);
            }
            break;

        case 'delete_session':
            $session_id = $data['session_id'] ?? '';

            if (empty($session_id)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Session ID required']);
                exit;
            }

            $result = $appointmentsModel->deleteAppointment($session_id, $counsellor_id);

            if ($result) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Session deleted successfully']);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Failed to delete session']);
            }
            break;

        default:
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            exit;
    }

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
    exit;
}
?>