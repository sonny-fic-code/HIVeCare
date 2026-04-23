<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../../config/database.php';
require_once '../../models/doctor/DoctorNotes.php';

header('Content-Type: application/json');

$input  = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $input['action'] ?? '';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    if (!$pdo) { echo json_encode(['success' => false, 'message' => 'DB connection failed']); exit; }

    $model = new DoctorNotes($pdo);

    // Resolve doctor_id
    $doctor_id = $_SESSION['doctor_id'] ?? null;
    if (!$doctor_id) {
        $s = $pdo->prepare("SELECT doctor_id FROM doctors WHERE username = ?");
        $s->execute([$_SESSION['username']]);
        $doc = $s->fetch(PDO::FETCH_ASSOC);
        if (!$doc) { echo json_encode(['success' => false, 'message' => 'Doctor not found']); exit; }
        $doctor_id = $doc['doctor_id'];
    }

    switch ($action) {

        case 'get_notes':
            $notes = $model->getNotesByDoctor($doctor_id);
            echo json_encode(['success' => true, 'notes' => $notes]);
            break;

        case 'get_note':
            $note_id = (int)($input['note_id'] ?? 0);
            if (!$note_id) { echo json_encode(['success' => false, 'message' => 'note_id required']); exit; }
            $note = $model->getNoteById($note_id, $doctor_id);
            echo json_encode($note ? ['success' => true, 'note' => $note] : ['success' => false, 'message' => 'Not found']);
            break;

        case 'save_note':
            $note_id = (int)($input['note_id'] ?? 0);
            if (!$note_id) { echo json_encode(['success' => false, 'message' => 'note_id required']); exit; }
            $ok = $model->saveNote($note_id, $doctor_id, $input);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Note saved' : 'Failed to save']);
            break;

        case 'delete_note':
            $note_id = (int)($input['note_id'] ?? 0);
            if (!$note_id) { echo json_encode(['success' => false, 'message' => 'note_id required']); exit; }
            $ok = $model->deleteNote($note_id, $doctor_id);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Deleted' : 'Not found or permission denied']);
            break;

        case 'send_to_patient':
            $note_id = (int)($input['note_id'] ?? 0);
            if (!$note_id) { echo json_encode(['success' => false, 'message' => 'note_id required']); exit; }
            $ok = $model->sendToPatient($note_id, $doctor_id);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Prescription sent to patient' : 'Failed to send prescription']);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }

} catch (Exception $e) {
    error_log('Doctor notes controller: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>
