<?php
// Start output buffering
if (ob_get_level() === 0) { ob_start(); }

// Include database configuration
require_once '../../config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    if (ob_get_level()) { ob_clean(); }
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Start session
session_start();

// Always return JSON and clean buffer
header('Content-Type: application/json');
if (ob_get_level()) { ob_clean(); }

// Check if user is logged in and is a doctor
if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'doctor') {
    error_log("DoctorsFeedback Controller: User not logged in or not a doctor");
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get the doctor ID from session
$doctor_id = $_SESSION['doctor_id'] ?? null;
if (empty($doctor_id)) {
    error_log("DoctorsFeedback Controller: Doctor ID missing from session");
    echo json_encode(['error' => 'User session invalid. Please log in again.']);
    exit;
}

try {
    // Handle AJAX requests
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        switch ($action) {
            case 'submit_feedback':
                $title = trim($_POST['feedbackTitle'] ?? '');
                $message = trim($_POST['feedbackMessage'] ?? '');

                // Validate input
                if (empty($title) || strlen($title) < 3) {
                    echo json_encode(['success' => false, 'message' => 'Title must be at least 3 characters long']);
                    exit;
                }

                if (empty($message) || strlen($message) < 10) {
                    echo json_encode(['success' => false, 'message' => 'Message must be at least 10 characters long']);
                    exit;
                }

                // Insert feedback into system_admin_feedback table
                $query = "INSERT INTO system_admin_feedback (user_id, user_type, feedback_title, feedback_message, status, created_at)
                          VALUES (:user_id, 'doctor', :title, :message, 'pending', NOW())";

                $stmt = $db->prepare($query);
                $result = $stmt->execute([
                    ':user_id' => $doctor_id,
                    ':title' => $title,
                    ':message' => $message
                ]);

                if ($result) {
                    echo json_encode(['success' => true, 'message' => 'Feedback submitted successfully']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to submit feedback. Please try again.']);
                }
                break;

            case 'get_history':
                // Get feedback history for the current doctor
                $query = "SELECT id, feedback_title, feedback_message, status, created_at, updated_at
                          FROM system_admin_feedback
                          WHERE user_id = :doctor_id AND user_type = 'doctor'
                          ORDER BY created_at DESC";

                $stmt = $db->prepare($query);
                $stmt->execute([':doctor_id' => $doctor_id]);
                $feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);

                echo json_encode([
                    'success' => true,
                    'feedback' => $feedback
                ]);
                break;

            case 'delete_feedback':
                $feedback_id = $_POST['id'] ?? '';

                if (empty($feedback_id) || !is_numeric($feedback_id)) {
                    echo json_encode(['success' => false, 'message' => 'Invalid feedback ID']);
                    exit;
                }

                // Delete feedback (ensure it belongs to the current doctor)
                $query = "DELETE FROM doctors_feedback
                         WHERE id = :id AND doctor_id = :doctor_id";

                $stmt = $db->prepare($query);
                $result = $stmt->execute([
                    ':id' => $feedback_id,
                    ':doctor_id' => $doctor_id
                ]);

                if ($result && $stmt->rowCount() > 0) {
                    echo json_encode(['success' => true, 'message' => 'Feedback deleted successfully']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to delete feedback or feedback not found']);
                }
                break;

            default:
                echo json_encode(['error' => 'Invalid action']);
        }
        exit;
    }

    // If not a POST request, redirect to feedback page
    header('Location: /project/views/doctor/feedback.php');
    exit;
} catch (Exception $e) {
    error_log("DoctorsFeedback Controller Exception: " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
    echo json_encode(['error' => 'Server error occurred. Please contact support.']);
    exit;
}
?>