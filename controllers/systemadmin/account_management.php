<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and is system admin
if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

require_once '../../config/database.php';
require_once '../../models/doctor/Doctor.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    switch ($_GET['action']) {
        case 'get_pending_doctors':
            try {
                $doctorModel = new Doctor($db);
                $pendingDoctors = $doctorModel->getPendingDoctors();

                echo json_encode([
                    'success' => true,
                    'data' => $pendingDoctors
                ]);
            } catch (Exception $e) {
                error_log('Get pending doctors error: ' . $e->getMessage());
                echo json_encode(['success' => false, 'message' => 'Failed to retrieve pending doctors']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    switch ($_POST['action']) {
        case 'approve_doctor':
            $doctorId = isset($_POST['doctor_id']) ? (int)$_POST['doctor_id'] : 0;

            if ($doctorId <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid doctor ID']);
                exit;
            }

            try {
                $doctorModel = new Doctor($db);
                $result = $doctorModel->updateDoctorStatus($doctorId, 'active');

                if ($result) {
                    echo json_encode(['success' => true, 'message' => 'Doctor account approved successfully']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to approve doctor account']);
                }
            } catch (Exception $e) {
                error_log('Approve doctor error: ' . $e->getMessage());
                echo json_encode(['success' => false, 'message' => 'Failed to approve doctor account']);
            }
            break;

        case 'reject_doctor':
            $doctorId = isset($_POST['doctor_id']) ? (int)$_POST['doctor_id'] : 0;

            if ($doctorId <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid doctor ID']);
                exit;
            }

            try {
                $doctorModel = new Doctor($db);
                $result = $doctorModel->updateDoctorStatus($doctorId, 'rejected');

                if ($result) {
                    echo json_encode(['success' => true, 'message' => 'Doctor account rejected']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to reject doctor account']);
                }
            } catch (Exception $e) {
                error_log('Reject doctor error: ' . $e->getMessage());
                echo json_encode(['success' => false, 'message' => 'Failed to reject doctor account']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>