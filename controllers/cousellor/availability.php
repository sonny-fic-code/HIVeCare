<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

require_once '../../config/database.php';
require_once '../../models/cousellor/CounsellorAvailability.php';

header('Content-Type: application/json');

$input = file_get_contents('php://input');
$data  = json_decode($input, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid request data']);
    exit;
}

$action = $data['action'] ?? '';

try {
    $database = new Database();
    $pdo      = $database->getConnection();

    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    $model = new CounsellorAvailability($pdo);

    // Resolve counsellor_id from session or DB lookup
    $counsellor_id = $_SESSION['counsellor_id'] ?? null;
    if (!$counsellor_id) {
        $stmt = $pdo->prepare("SELECT counsellor_id FROM counsellors WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            echo json_encode(['success' => false, 'message' => 'Counsellor not found']);
            exit;
        }
        $counsellor_id = $row['counsellor_id'];
    }

    switch ($action) {
        case 'get_weekly_availability':
            $startDate = $data['start_date'] ?? date('Y-m-d');
            $endDate   = $data['end_date']   ?? date('Y-m-d', strtotime('+6 days', strtotime($startDate)));
            $rows      = $model->getAvailabilityByDateRange($counsellor_id, $startDate, $endDate);
            echo json_encode(['success' => true, 'data' => $rows]);
            break;

        case 'save_weekly_availability':
            if (!isset($data['slots']) || !is_array($data['slots'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid slots data']);
                exit;
            }
            $startDate = $data['start_date'] ?? null;
            $endDate   = $data['end_date']   ?? null;
            $result    = $model->updateAvailabilityBatch($counsellor_id, $data['slots'], $startDate, $endDate);
            echo json_encode($result
                ? ['success' => true,  'message' => 'Availability saved successfully']
                : ['success' => false, 'message' => 'Failed to save availability']
            );
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    error_log('Counsellor availability controller error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}
?>
