<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

require_once '../../config/database.php';
require_once '../../models/systemadmin/ContentManagement.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    $contentModel = new ContentManagement($db);

    switch ($_GET['action']) {
        case 'get':
            try {
                $contentId = $_GET['id'] ?? null;
                if (!$contentId) {
                    throw new Exception("Content ID required");
                }
                $content = $contentModel->getContentById($contentId);
                echo json_encode(['success' => true, 'content' => $content]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
            break;

        case 'get_all':
            try {
                $content = $contentModel->getAllContent();
                echo json_encode(['success' => true, 'content' => $content]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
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

    $contentModel = new ContentManagement($db);

    switch ($_GET['action']) {
        case 'create':
            try {
                $required = ['topic', 'author', 'content_text'];
                foreach ($required as $field) {
                    if (empty($_POST[$field])) {
                        throw new Exception("Missing required field: " . str_replace('_', ' ', $field));
                    }
                }
                $imagePath = null;
                if (isset($_FILES['content_image']) && $_FILES['content_image']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = '../../uploads/content/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $file = $_FILES['content_image'];
                    $fileName = uniqid() . '_' . basename($file['name']);
                    $targetPath = $uploadDir . $fileName;
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
                    $fileType = mime_content_type($file['tmp_name']);
                    if (!in_array($fileType, $allowedTypes)) {
                        throw new Exception('Invalid file type. Only JPG, PNG, GIF allowed.');
                    }
                    if ($file['size'] > 5 * 1024 * 1024) {
                        throw new Exception('File too large. Maximum 5MB allowed.');
                    }
                    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                        throw new Exception('Failed to upload image.');
                    }
                    $imagePath = '/project/uploads/content/' . $fileName;
                }
                $contentData = [
                    'topic' => $_POST['topic'],
                    'author' => $_POST['author'],
                    'content_text' => $_POST['content_text'],
                    'content_image' => $imagePath
                ];
                if ($contentModel->createContent($contentData)) {
                    echo json_encode(['success' => true, 'message' => 'Content created successfully']);
                } else {
                    throw new Exception('Failed to create content in database');
                }
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
            break;

        case 'update':
            try {
                $contentId = $_POST['content_id'] ?? null;
                if (!$contentId) {
                    throw new Exception("Content ID required");
                }
                $contentData = [
                    'topic' => $_POST['topic'],
                    'author' => $_POST['author'],
                    'content_text' => $_POST['content_text']
                ];
                if (isset($_FILES['content_image']) && $_FILES['content_image']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = '../../uploads/content/';
                    $file = $_FILES['content_image'];
                    $fileName = uniqid() . '_' . basename($file['name']);
                    $targetPath = $uploadDir . $fileName;
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
                    $fileType = mime_content_type($file['tmp_name']);
                    if (!in_array($fileType, $allowedTypes)) {
                        throw new Exception('Invalid file type. Only JPG, PNG, GIF allowed.');
                    }
                    if ($file['size'] > 5 * 1024 * 1024) {
                        throw new Exception('File too large. Maximum 5MB allowed.');
                    }
                    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                        throw new Exception('Failed to upload image.');
                    }
                    $contentData['content_image'] = '/project/uploads/content/' . $fileName;
                }
                if ($contentModel->updateContent($contentId, $contentData)) {
                    echo json_encode(['success' => true, 'message' => 'Content updated successfully']);
                } else {
                    throw new Exception('Failed to update content');
                }
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
            break;

        case 'delete':
            try {
                $contentId = $_POST['content_id'] ?? null;
                if (!$contentId) {
                    throw new Exception("Content ID required");
                }
                if ($contentModel->deleteContent($contentId)) {
                    echo json_encode(['success' => true, 'message' => 'Content deleted successfully']);
                } else {
                    throw new Exception('Failed to delete content');
                }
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