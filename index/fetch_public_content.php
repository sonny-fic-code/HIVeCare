<?php
// get_public_content.php - Fetch single content for public viewing (no auth required)

include '../config/database.php';
include '../models/systemadmin/ContentManagement.php';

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

    // Only return active content
    if ($content['status'] !== 'active') {
        throw new Exception('Content not available');
    }

    echo json_encode([
        'success' => true,
        'content' => $content
    ]);

} catch (Exception $e) {
    error_log('Get Public Content Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>