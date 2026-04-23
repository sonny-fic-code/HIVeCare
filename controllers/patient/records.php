<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../../config/database.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $input['action'] ?? '';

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
        $s = $pdo->prepare("SELECT patient_id FROM patients WHERE username = ?");
        $s->execute([$_SESSION['username']]);
        $pat = $s->fetch(PDO::FETCH_ASSOC);
        if (!$pat) {
            echo json_encode(['success' => false, 'message' => 'Patient not found']);
            exit;
        }
        $patient_id = $pat['patient_id'];
    }

    switch ($action) {
        case 'delete_prescription':
            $prescription_id = (int)($input['prescription_id'] ?? 0);
            if (!$prescription_id) {
                echo json_encode(['success' => false, 'message' => 'Prescription ID required']);
                exit;
            }

            // Delete only if it belongs to the current patient
            $stmt = $pdo->prepare("DELETE FROM patient_prescription_records WHERE id = ? AND patient_id = ?");
            $stmt->execute([$prescription_id, $patient_id]);

            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Prescription deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Prescription not found or access denied']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }

} catch (Exception $e) {
    error_log('Patient records controller: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>