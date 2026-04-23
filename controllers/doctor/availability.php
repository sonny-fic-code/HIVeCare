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
require_once '../../models/doctor/DoctorAvailability.php';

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

    $availabilityModel = new DoctorAvailability($pdo);

    // Get doctor ID from session (you may need to adjust this based on your session structure)
    $doctor_id = $_SESSION['doctor_id'] ?? null;

    if (!$doctor_id) {
        // Try to get doctor ID from username
        $stmt = $pdo->prepare("SELECT doctor_id FROM doctors WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
        $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$doctor) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Doctor not found']);
            exit;
        }

        $doctor_id = $doctor['doctor_id'];
    }

    // Get date from request or use current date
    $date = $data['date'] ?? date('Y-m-d');

    switch ($action) {
        case 'mark_unavailable':
            $result = $availabilityModel->markSlotsAsUnavailable($doctor_id, $date, $data['slots']);
            if ($result) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Time slots marked as unavailable successfully']);
            }
            else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Failed to mark slots as unavailable']);
            }
            break;

        case 'remove_all':
            $result = $availabilityModel->markAllAvailableAsUnavailable($doctor_id, $date);
            if ($result) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'All available time slots marked as unavailable successfully']);
            }
            else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Failed to mark all slots as unavailable']);
            }
            break;

        case 'get_availability':
            $availability = $availabilityModel->getAvailabilityByDate($doctor_id, $date);
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'data' => $availability]);
            break;

        case 'initialize_default':
            $result = $availabilityModel->initializeDefaultAvailability($doctor_id, $date);
            if ($result) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Default availability initialized successfully']);
            }
            else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Failed to initialize default availability']);
            }
            break;

        case 'get_weekly_availability':
            $startDate = $data['start_date'] ?? date('Y-m-d');
            $endDate = $data['end_date'] ?? date('Y-m-d', strtotime('+6 days', strtotime($startDate)));

            $availability = $availabilityModel->getAvailabilityByDateRange($doctor_id, $startDate, $endDate);
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'data' => $availability]);
            break;

        case 'save_weekly_availability':
            if (!isset($data['slots']) || !is_array($data['slots'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Invalid slots data']);
                exit;
            }

            // Optional: validate date range if provided, otherwise infer or ignore
            $startDate = $data['start_date'] ?? null;
            $endDate = $data['end_date'] ?? null;

            $result = $availabilityModel->updateAvailabilityBatch($doctor_id, $data['slots'], $startDate, $endDate);

            if ($result) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Availability saved successfully']);
            }
            else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Failed to save availability']);
            }
            break;

        case 'mark_day_unavailable':
            $dateToClear = $data['date'] ?? null;
            if (!$dateToClear) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Date is required']);
                exit;
            }
            // Mark all slots in that day as unavailable
            // We can reuse markAllAvailableAsUnavailable but we might need to create unavailable slots if they don't exist
            // For simplicity in this implementation, let's just use what we have, or better:
            // The frontend can send a "save_weekly_availability" with all slots for that day set to unavailable.
            // But let's support a direct backend call for efficiency if needed. 
            // Actually, markAllAvailableAsUnavailable only updates *existing* available slots. 
            // If we want to strictly enforce "Day is Unavailable", we should probably ensure all slots exist and are unavailable.
            // Let's rely on the frontend sending the batch update for "Mark Day as Unavailable" for now to keep controller simple, 
            // OR reuse the 'remove_all' which marks available -> unavailable.

            $result = $availabilityModel->markAllAvailableAsUnavailable($doctor_id, $dateToClear);
            if ($result) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Day marked as unavailable']);
            }
            else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Failed to mark day unavailable']);
            }
            break;

        default:
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            exit;
    }


}
catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

?>