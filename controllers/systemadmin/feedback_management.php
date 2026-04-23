<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

require_once '../../config/database.php';
require_once '../../models/systemadmin/FeedbackManagement.php';

header('Content-Type: application/json');

try {
    $database = new Database();
    $db = $database->getConnection();
    $feedbackModel = new FeedbackManagement($db);

    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';

    switch ($action) {
        case 'get_feedback':
            $feedbacks = $feedbackModel->getAllFeedback();
            echo json_encode(['success' => true, 'data' => $feedbacks]);
            break;

        case 'update_status':
            $feedbackId = $input['feedback_id'] ?? 0;
            $userType = $input['user_type'] ?? '';
            $status = $input['status'] ?? 'pending';

            if (!$feedbackId || !$userType) {
                echo json_encode(['success' => false, 'message' => 'Invalid feedback ID or user type']);
                exit;
            }

            $result = $feedbackModel->updateFeedbackStatus($feedbackId, $userType, $status);
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Feedback status updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update feedback status']);
            }
            break;

        case 'delete_feedback':
            $feedbackId = $input['feedback_id'] ?? 0;
            $userType = $input['user_type'] ?? '';

            if (!$feedbackId || !$userType) {
                echo json_encode(['success' => false, 'message' => 'Invalid feedback ID or user type']);
                exit;
            }

            $result = $feedbackModel->deleteFeedback($feedbackId, $userType);
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Feedback deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete feedback']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }

} catch (Exception $e) {
    error_log('Feedback management controller error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Internal server error']);
}
?>