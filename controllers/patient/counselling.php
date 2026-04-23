<?php
// Patient Counselling Sessions Controller

require_once '../../config/database.php';
require_once '../../models/patient/PatientCounsellingSessions.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /project/index/login.php');
    exit;
}

if (!isset($_SESSION['patient_id']) || $_SESSION['user_type'] !== 'patient') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$patientId = $_SESSION['patient_id'];

try {
    $database = new Database();
    $db = $database->getConnection();
    if (!$db) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    $model = new PatientCounsellingSessions($db);

    // Decode JSON body
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    $_POST  = array_merge($_POST, $input);

    $action = $_POST['action'] ?? '';

    switch ($action) {

        case 'get_sessions':
            $sessions = $model->getPatientSessions($patientId);
            if ($sessions !== false) {
                foreach ($sessions as &$s) {
                    $s['session_time_raw'] = $s['session_time'];
                    $s['session_time']     = date('h:i A', strtotime($s['session_time']));
                }
                $stats = $model->getSessionStatistics($patientId);
                echo json_encode(['success' => true, 'sessions' => $sessions, 'statistics' => $stats]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to fetch sessions']);
            }
            break;

        case 'get_counsellors':
            $keyword = $_POST['keyword'] ?? '';
            $list = $keyword
                ? $model->getCounsellorsBySpecialization($keyword)
                : $model->getActiveCounsellors();
            echo json_encode(['success' => $list !== false, 'counsellors' => $list ?: []]);
            break;

        // NEW: fetch counsellors filtered by UI problem-area slug
        case 'get_counsellors_by_area':
            $area = $_POST['area'] ?? '';
            if (empty($area)) {
                echo json_encode(['success' => false, 'message' => 'Area is required']);
                exit;
            }
            $list = $model->getCounsellorsByArea($area);
            echo json_encode(['success' => $list !== false, 'counsellors' => $list ?: []]);
            break;

        // NEW: fetch available time slots for a counsellor on a date
        case 'get_available_time_slots':
            $counsellorId = $_POST['counsellor_id'] ?? '';
            $sessionDate  = $_POST['session_date']  ?? '';
            if (empty($counsellorId) || empty($sessionDate)) {
                echo json_encode(['success' => false, 'message' => 'Counsellor ID and date are required']);
                exit;
            }
            $slots = $model->getAvailableTimeSlots($counsellorId, $sessionDate);
            if ($slots !== false) {
                echo json_encode(['success' => true, 'time_slots' => $slots]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to fetch time slots']);
            }
            break;

        case 'get_session_by_id':
            $sid = $_POST['session_id'] ?? '';
            if (empty($sid)) { echo json_encode(['success' => false, 'message' => 'Session ID required']); exit; }
            $session = $model->getSessionById($sid, $patientId);
            if ($session !== false) {
                echo json_encode(['success' => true, 'session' => $session]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Session not found']);
            }
            break;

        case 'create_session':
            $counsellorId    = $_POST['counsellor_id']    ?? '';
            $sessionDate     = $_POST['session_date']     ?? '';
            $sessionTime     = $_POST['session_time']     ?? '';
            $mode            = $_POST['mode']             ?? 'online';
            $videoLink       = $_POST['video_link']       ?? null;
            $callbackNumber  = $_POST['callback_number']  ?? null;

            if (empty($counsellorId) || empty($sessionDate) || empty($sessionTime)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                exit;
            }
            $result = $model->createSession($patientId, $counsellorId, $sessionDate, $sessionTime, $mode, $videoLink ?: null, $callbackNumber ?: null);
            echo json_encode($result);
            break;

        case 'update_session':
            $sessionId       = $_POST['session_id']      ?? '';
            $sessionDate     = $_POST['session_date']    ?? '';
            $sessionTime     = $_POST['session_time']    ?? '';
            $mode            = $_POST['mode']            ?? '';
            $videoLink       = $_POST['video_link']      ?? null;
            $callbackNumber  = $_POST['callback_number'] ?? null;

            if (empty($sessionId) || empty($sessionDate) || empty($sessionTime) || empty($mode)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                exit;
            }
            $result = $model->updateSession($sessionId, $patientId, $sessionDate, $sessionTime, $mode, $videoLink ?: null, $callbackNumber ?: null);
            echo json_encode($result);
            break;

        case 'delete_session':
            $sessionId = $_POST['session_id'] ?? '';
            if (empty($sessionId)) { echo json_encode(['success' => false, 'message' => 'Session ID required']); exit; }
            $result = $model->deleteSession($sessionId, $patientId);
            echo json_encode($result);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }

} catch (Exception $e) {
    error_log('Counselling sessions controller error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
    exit;
}
?>
