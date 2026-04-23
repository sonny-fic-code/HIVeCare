<?php
// delete_content.php - Handle content deletion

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

    $contentId = $_POST['content_id'] ?? null;
    if (!$contentId) {
        throw new Exception('Content ID is required');
    }

    $content = $contentModel->getContentById($contentId);
    if (!$content) {
        throw new Exception('Content not found');
    }

    // Delete image if exists
    if ($content['content_image']) {
        $imagePath = str_replace('/project/', '../../', $content['content_image']);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    // Hard delete from database
    if ($contentModel->hardDelete($contentId)) {
        echo json_encode([
            'success' => true,
            'message' => 'Content deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete content from database');
    }

} catch (Exception $e) {
    error_log('Delete Content Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>