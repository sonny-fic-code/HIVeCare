<?php
// delete_event.php - Handle event deletion

session_start();

// Check if user is logged in and is system admin
if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Include database configuration
require_once '../../config/database.php';
require_once '../../models/systemadmin/EventManagement.php';

header('Content-Type: application/json');

try {
    $database = new Database();
    $db = $database->getConnection();
    $eventModel = new EventManagement($db);

    // Get event ID
    $eventId = $_POST['event_id'] ?? null;
    if (!$eventId) {
        throw new Exception('Event ID is required');
    }

    // Check if event exists
    $event = $eventModel->getEventById($eventId);
    if (!$event) {
        throw new Exception('Event not found');
    }

    // Delete event image if exists
    if ($event['event_image']) {
        $imagePath = str_replace('/project/', '../../', $event['event_image']);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    // Permanently delete from database
    if ($eventModel->hardDelete($eventId)) {
        echo json_encode([
            'success' => true,
            'message' => 'Event deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete event from database');
    }

} catch (Exception $e) {
    error_log('Delete Event Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>