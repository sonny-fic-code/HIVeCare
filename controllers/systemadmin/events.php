<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

require_once '../../config/database.php';
require_once '../../models/systemadmin/EventManagement.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    $eventModel = new EventManagement($db);

    switch ($_GET['action']) {
        case 'get_events':
            try {
                $events = $eventModel->getAllEventsWithInactive();
                echo json_encode(['success' => true, 'events' => $events]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Failed to load events']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action'])) {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    $eventModel = new EventManagement($db);

    switch ($_GET['action']) {
        case 'create':
            try {
                $data = $_POST;
                $required = ['event_name', 'description', 'event_date', 'event_time', 'venue', 'event_type'];
                foreach ($required as $field) {
                    if (empty($data[$field])) {
                        throw new Exception("Missing required field: $field");
                    }
                }
                $eventData = [
                    'event_name' => $data['event_name'],
                    'description' => $data['description'],
                    'event_date' => $data['event_date'],
                    'event_time' => $data['event_time'],
                    'venue' => $data['venue'],
                    'event_type' => $data['event_type'],
                    'registration_link' => $data['registration_link'] ?? null,
                    'max_participants' => $data['max_participants'] ?? null,
                    'event_image' => null
                ];
                if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = '../../uploads/events/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $fileName = uniqid() . '_' . basename($_FILES['event_image']['name']);
                    $targetPath = $uploadDir . $fileName;
                    if (move_uploaded_file($_FILES['event_image']['tmp_name'], $targetPath)) {
                        $eventData['event_image'] = '/project/uploads/events/' . $fileName;
                    }
                }
                $eventModel->createEvent($eventData);
                echo json_encode(['success' => true, 'message' => 'Event created successfully']);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
            break;

        case 'update':
            try {
                $data = $_POST;
                $eventId = $data['event_id'] ?? null;
                if (!$eventId) {
                    throw new Exception("Event ID required");
                }
                $eventData = [
                    'event_name' => $data['event_name'],
                    'description' => $data['description'],
                    'event_date' => $data['event_date'],
                    'event_time' => $data['event_time'],
                    'venue' => $data['venue'],
                    'event_type' => $data['event_type'],
                    'registration_link' => $data['registration_link'] ?? null,
                    'max_participants' => $data['max_participants'] ?? null,
                    'status' => $data['status'] ?? 'active'
                ];
                if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = '../../uploads/events/';
                    $fileName = uniqid() . '_' . basename($_FILES['event_image']['name']);
                    $targetPath = $uploadDir . $fileName;
                    if (move_uploaded_file($_FILES['event_image']['tmp_name'], $targetPath)) {
                        $eventData['event_image'] = '/project/uploads/events/' . $fileName;
                    }
                }
                $eventModel->updateEvent($eventId, $eventData);
                echo json_encode(['success' => true, 'message' => 'Event updated successfully']);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
            break;

        case 'delete':
            try {
                $eventId = $_POST['event_id'] ?? null;
                if (!$eventId) {
                    throw new Exception("Event ID required");
                }
                $eventModel->deleteEvent($eventId);
                echo json_encode(['success' => true, 'message' => 'Event deleted successfully']);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>