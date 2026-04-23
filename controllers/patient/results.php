<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../../config/database.php';
require_once '../../models/patient/PatientSelftestResults.php';
require_once '../../models/patient/PatientFacilitybasedtestResults.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $input['action'] ?? $_GET['action'] ?? '';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'DB connection failed']);
        exit;
    }

    // Resolve patient_id
    $patient_id = $_SESSION['patient_id'] ?? null;
    if (!$patient_id) {
        $s = $pdo->prepare("SELECT patient_id FROM patients WHERE username = ? OR email = ? LIMIT 1");
        $s->execute([$_SESSION['username'], $_SESSION['email'] ?? '']);
        $pat = $s->fetch(PDO::FETCH_ASSOC);
        if (!$pat) {
            echo json_encode(['success' => false, 'message' => 'Patient not found']);
            exit;
        }
        $patient_id = $pat['patient_id'];
    }

    switch ($action) {
        case 'get_selftest_results':
            try {
                $model = new PatientSelftestResults($pdo);
                $results = $model->getResults($patient_id);
                echo json_encode(['success' => true, 'data' => $results]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Error loading self test results: ' . $e->getMessage()]);
            }
            break;

        case 'get_facility_results':
            try {
                $model = new PatientFacilitybasedtestResults($pdo);
                $results = $model->getResults($patient_id);
                echo json_encode(['success' => true, 'data' => $results]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Error loading facility test results: ' . $e->getMessage()]);
            }
            break;

        case 'delete_selftest_result':
            try {
                $id = $input['id'] ?? null;
                if (!$id) {
                    echo json_encode(['success' => false, 'message' => 'Result ID required']);
                    break;
                }
                $model = new PatientSelftestResults($pdo);
                $deleted = $model->deleteResult($id, $patient_id);
                if ($deleted) {
                    echo json_encode(['success' => true, 'message' => 'Result deleted successfully']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to delete result or result not found']);
                }
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Error deleting self test result: ' . $e->getMessage()]);
            }
            break;

        case 'delete_facility_result':
            try {
                $id = $input['id'] ?? null;
                if (!$id) {
                    echo json_encode(['success' => false, 'message' => 'Result ID required']);
                    break;
                }
                $model = new PatientFacilitybasedtestResults($pdo);
                $deleted = $model->deleteResult($id, $patient_id);
                if ($deleted) {
                    echo json_encode(['success' => true, 'message' => 'Result deleted successfully']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to delete result or result not found']);
                }
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Error deleting facility test result: ' . $e->getMessage()]);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>