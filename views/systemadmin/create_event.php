<?php
// create_event.php - Handle new event creation with image upload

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

    // Validate required fields
    $required = ['event_name', 'event_type', 'description', 'event_date', 'event_time', 'venue'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Missing required field: " . str_replace('_', ' ', $field));
        }
    }

    // Handle image upload
    $imagePath = null;
    if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/events/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $file = $_FILES['event_image'];
        $fileName = uniqid() . '_' . basename($file['name']);
        $targetPath = $uploadDir . $fileName;

        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        $fileType = mime_content_type($file['tmp_name']);
        if (!in_array($fileType, $allowedTypes)) {
            throw new Exception('Invalid file type. Only JPG, PNG, GIF allowed.');
        }

        // Validate file size (max 5MB)
        if ($file['size'] > 5 * 1024 * 1024) {
            throw new Exception('File too large. Maximum 5MB allowed.');
        }

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            throw new Exception('Failed to upload image.');
        }

        $imagePath = '/project/uploads/events/' . $fileName;
    }

    // Prepare event data
    $eventData = [
        'event_name' => $_POST['event_name'],
        'event_type' => $_POST['event_type'],
        'description' => $_POST['description'],
        'event_date' => $_POST['event_date'],
        'event_time' => $_POST['event_time'],
        'venue' => $_POST['venue'],
        'event_image' => $imagePath,
        'registration_link' => $_POST['registration_link'] ?? null
    ];

    // Create event
    if ($eventModel->createEvent($eventData)) {
        echo json_encode([
            'success' => true,
            'message' => 'Event created successfully'
        ]);
    } else {
        throw new Exception('Failed to create event in database');
    }

} catch (Exception $e) {
    error_log('Create Event Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>