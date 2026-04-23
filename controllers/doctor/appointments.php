<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

// Include database connection
require_once '../../config/database.php';
require_once '../../models/doctor/DoctorAppointments.php';

// Get POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request data']);
    exit;
}

$action = $data['action'] ?? '';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    if (!$pdo) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }
    
    $appointmentsModel = new DoctorAppointments($pdo);
    
    // Get doctor ID from session (you may need to adjust this based on your session structure)
    $doctor_id = $_SESSION['doctor_id'] ?? null;
    
    if (!$doctor_id) {
        // Try to get doctor ID from username
        $stmt = $pdo->prepare("SELECT doctor_id FROM doctors WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
        $doctor = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$doctor) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Doctor not found']);
            exit;
        }
        
        $doctor_id = $doctor['doctor_id'];
    }
    
    switch ($action) {
        case 'get_appointments':
            $appointments = $appointmentsModel->getAppointmentsByDoctor($doctor_id);
            $statistics = $appointmentsModel->getAppointmentStatistics($doctor_id);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true, 
                'appointments' => $appointments,
                'statistics' => $statistics
            ]);
            break;
            
        case 'get_statistics':
            $statistics = $appointmentsModel->getAppointmentStatistics($doctor_id);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'statistics' => $statistics]);
            break;
            
        case 'get_appointments_by_status':
            $status = $data['status'] ?? '';
            if (empty($status)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Status parameter required']);
                exit;
            }
            
            $appointments = $appointmentsModel->getAppointmentsByStatus($doctor_id, $status);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'appointments' => $appointments]);
            break;
            
        case 'get_appointments_by_date':
            $date = $data['date'] ?? '';
            if (empty($date)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Date parameter required']);
                exit;
            }
            
            $appointments = $appointmentsModel->getAppointmentsByDate($doctor_id, $date);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'appointments' => $appointments]);
            break;
            
        case 'update_status':
            $appointment_id = $data['appointment_id'] ?? '';
            $status = $data['status'] ?? '';
            
            if (empty($appointment_id) || empty($status)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Appointment ID and status required']);
                exit;
            }
            
            // Validate status
            $valid_statuses = ['scheduled', 'completed', 'cancelled', 'no-show'];
            if (!in_array($status, $valid_statuses)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                exit;
            }
            
            $result = $appointmentsModel->updateAppointmentStatus($appointment_id, $status);
            
            if ($result) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Appointment status updated successfully']);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Failed to update appointment status']);
            }
            break;
            
        case 'get_appointment':
            $appointment_id = $data['appointment_id'] ?? '';
            if (empty($appointment_id)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Appointment ID required']);
                exit;
            }
            
            $appointment = $appointmentsModel->getAppointmentById($appointment_id);
            
            if ($appointment) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'appointment' => $appointment]);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Appointment not found']);
            }
            break;
            
        case 'get_upcoming':
            $limit = $data['limit'] ?? 10;
            $appointments = $appointmentsModel->getUpcomingAppointments($doctor_id, $limit);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'appointments' => $appointments]);
            break;
            
        case 'get_todays':
            $appointments = $appointmentsModel->getTodaysAppointments($doctor_id);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'appointments' => $appointments]);
            break;
            
        case 'check_availability':
            $date = $data['date'] ?? '';
            $time = $data['time'] ?? '';
            
            if (empty($date) || empty($time)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Date and time parameters required']);
                exit;
            }
            
            $available = $appointmentsModel->isTimeSlotAvailable($doctor_id, $date, $time);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'available' => $available]);
            break;
            
        case 'get_summary':
            $limit = $data['limit'] ?? 30;
            $summary = $appointmentsModel->getAppointmentSummary($doctor_id, $limit);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'summary' => $summary]);
            break;
            
        default:
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            exit;
    }
    
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

?>