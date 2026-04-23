<?php
// get_content.php - Fetch single content for view modal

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

    echo json_encode([
        'success' => true,
        'content' => $content
    ]);

} catch (Exception $e) {
    error_log('Get Content Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>