<?php
// create_content.php - Handle new content creation with image upload

session_start();

if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

require_once '../../config/database.php';
require_once '../../models/systemadmin/ContentManagement.php';

header('Content-Type: application/json');

try {
    $database = new Database();
    $db = $database->getConnection();
    $contentModel = new ContentManagement($db);

    // Validate required fields
    $required = ['topic', 'author', 'content_text'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Missing required field: " . str_replace('_', ' ', $field));
        }
    }

    // Handle image upload
    $imagePath = null;
    if (isset($_FILES['content_image']) && $_FILES['content_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/content/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $file = $_FILES['content_image'];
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

        $imagePath = '/project/uploads/content/' . $fileName;
    }

    // Prepare content data
    $contentData = [
        'topic' => $_POST['topic'],
        'author' => $_POST['author'],
        'content_text' => $_POST['content_text'],
        'content_image' => $imagePath
    ];

    // Create content
    if ($contentModel->createContent($contentData)) {
        echo json_encode([
            'success' => true,
            'message' => 'Content created successfully'
        ]);
    } else {
        throw new Exception('Failed to create content in database');
    }

} catch (Exception $e) {
    error_log('Create Content Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>