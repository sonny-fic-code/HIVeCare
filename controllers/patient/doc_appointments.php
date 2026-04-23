<?php
// Patient Doctor Appointments Controller
// Handles patient-doctor appointment management

// Include database configuration
require_once '../../config/database.php';

// Include patient appointments model
require_once '../../models/patient/PatientDoctorAppointments.php';

// Start session
session_start();

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /project/index/login.php');
    exit;
}

// Check if user is logged in as patient
if (!isset($_SESSION['patient_id']) || $_SESSION['user_type'] !== 'patient') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$patientId = $_SESSION['patient_id'];

try {
    // Database connection
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    $appointmentsModel = new PatientDoctorAppointments($db);

    // Log all requests
    error_log('doc_appointments controller hit. Method: ' . $_SERVER['REQUEST_METHOD']);
    error_log('POST data: ' . print_r($_POST, true));

    // Get JSON body if POST is empty (which it will be for JSON requests)
    $inputJSON = file_get_contents('php://input');
    $input = json_decode($inputJSON, TRUE); //convert JSON into array

    // Merge input into POST for easier handling if it's JSON
    if (!empty($input)) {
        $_POST = array_merge($_POST, $input);
        error_log('JSON Input decoded: ' . print_r($input, true));
    }

    // Check action again after merge
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'get_appointments':
            // Get all appointments for the patient
            $appointments = $appointmentsModel->getPatientAppointments($patientId);

            if ($appointments !== false) {
                // Format time for display (preserve raw value for editing)
                foreach ($appointments as &$appointment) {
                    $appointment['appointment_time_raw'] = $appointment['appointment_time'];
                    $appointment['appointment_time'] = date('h:i A', strtotime($appointment['appointment_time']));
                }

                // Get statistics
                $statistics = $appointmentsModel->getPatientAppointmentStatistics($patientId);

                echo json_encode([
                    'success' => true,
                    'appointments' => $appointments,
                    'statistics' => $statistics
                ]);
            }
            else {
                echo json_encode(['success' => false, 'message' => 'Failed to fetch appointments']);
            }
            break;

        case 'get_doctors':
            // Get available doctors
            $doctors = $appointmentsModel->getAvailableDoctors();

            if ($doctors !== false) {
                echo json_encode(['success' => true, 'doctors' => $doctors]);
            }
            else {
                echo json_encode(['success' => false, 'message' => 'Failed to fetch doctors']);
            }
            break;

        case 'get_doctors_by_specialty':
            if (!isset($_POST['specialty'])) {
                echo json_encode(['success' => false, 'message' => 'Specialty is required']);
                exit;
            }

            $specialty = $_POST['specialty'];
            $doctors = $appointmentsModel->getDoctorsBySpecialty($specialty);

            if ($doctors !== false) {
                echo json_encode(['success' => true, 'doctors' => $doctors]);
            }
            else {
                echo json_encode(['success' => false, 'message' => 'Failed to fetch doctors']);
            }
            break;

        case 'get_available_time_slots':
            // Get available time slots for a doctor on a specific date
            $doctorId = $_POST['doctor_id'] ?? '';
            $appointmentDate = $_POST['appointment_date'] ?? '';

            if (empty($doctorId) || empty($appointmentDate)) {
                echo json_encode(['success' => false, 'message' => 'Doctor ID and date are required']);
                exit;
            }

            $timeSlots = $appointmentsModel->getAvailableTimeSlots($doctorId, $appointmentDate);

            if ($timeSlots !== false) {
                echo json_encode(['success' => true, 'time_slots' => $timeSlots]);
            }
            else {
                echo json_encode(['success' => false, 'message' => 'Failed to fetch available time slots']);
            }
            break;

        case 'create_appointment':
            // Create new appointment
            $doctorId = $_POST['doctor_id'] ?? '';
            $appointmentDate = $_POST['appointment_date'] ?? '';
            $appointmentTime = $_POST['appointment_time'] ?? '';
            $mode = $_POST['mode'] ?? 'in-person'; // Default to in-person if not set
            $video_link = $_POST['video_link'] ?? null;
            $callback_number = $_POST['callback_number'] ?? null;

            // Validate inputs
            if (empty($doctorId) || empty($appointmentDate) || empty($appointmentTime)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                exit;
            }

            // Validate date format
            $date = DateTime::createFromFormat('Y-m-d', $appointmentDate);
            if (!$date || $date->format('Y-m-d') !== $appointmentDate) {
                echo json_encode(['success' => false, 'message' => 'Invalid date format']);
                exit;
            }

            // Check if appointment date is in the past
            if ($date < new DateTime()) {
                echo json_encode(['success' => false, 'message' => 'Cannot book appointments in the past']);
                exit;
            }

            // Validate time format
            $time = DateTime::createFromFormat('H:i:s', $appointmentTime);
            if (!$time || $time->format('H:i:s') !== $appointmentTime) {
                echo json_encode(['success' => false, 'message' => 'Invalid time format']);
                exit;
            }

            // Validate Mode Specifics
            // If mode is online (Video link required)
            // If mode is in-person (or callback?), phone might be required? 
            // The prompt says "Video call or call back". 
            // If Video Call -> video_link.
            // If Call Back -> callback_number.
            // I will assume the Frontend passes 'online' for Video and 'online' for Call Back??
            // Wait, earlier I decided "Video Call" -> 'online', "Call Back" -> 'online' (with callback_number).
            // Or maybe "Call Back" -> 'in-person'?
            // Let's stick to what the form sends. The form sends `mode` as 'online' or 'in-person'.
            // In the JS:
            // if (mode === 'online') { data.video_link = ... }
            // else { data.doctor_phone = ... } <-- Current JS logic sends doctor_phone but user asked for USER to enter phone number.
            // Correct logic should be:
            // User selects "Video Call" -> Enter Link.
            // User selects "Call Back" -> Enter Phone Number.
            // The table has `video_link` and `callback_number`.
            // I will pass these to `createAppointment`.


            // Check if doctor exists and is active
            $doctors = $appointmentsModel->getAvailableDoctors();
            $doctorExists = false;
            foreach ($doctors as $doctor) {
                if ($doctor['doctor_id'] == $doctorId) {
                    $doctorExists = true;
                    break;
                }
            }

            if (!$doctorExists) {
                echo json_encode(['success' => false, 'message' => 'Selected doctor not found or not available']);
                exit;
            }

            // Check if time slot is available
            if (!$appointmentsModel->isTimeSlotAvailable($doctorId, $appointmentDate, $appointmentTime)) {
                echo json_encode(['success' => false, 'message' => 'This time slot is already booked']);
                exit;
            }

            // Create appointment
            $result = $appointmentsModel->createAppointment($patientId, $doctorId, $appointmentDate, $appointmentTime, $mode, $video_link, $callback_number);
            echo json_encode($result);
            break;

        case 'cancel_appointment':
            // Cancel appointment
            $appointmentId = $_POST['appointment_id'] ?? '';

            if (empty($appointmentId)) {
                echo json_encode(['success' => false, 'message' => 'Appointment ID is required']);
                exit;
            }

            $result = $appointmentsModel->cancelAppointment($appointmentId, $patientId);
            echo json_encode($result);
            break;

        case 'get_upcoming_appointments':
            // Get upcoming appointments
            $upcoming = $appointmentsModel->getUpcomingAppointments($patientId);

            if ($upcoming !== false) {
                // Format time for display
                foreach ($upcoming as &$appointment) {
                    $appointment['appointment_time'] = date('h:i A', strtotime($appointment['appointment_time']));
                }

                echo json_encode(['success' => true, 'appointments' => $upcoming]);
            }
            else {
                echo json_encode(['success' => false, 'message' => 'Failed to fetch upcoming appointments']);
            }
            break;

        case 'get_appointment_by_id':
            // Get specific appointment
            $appointmentId = $_POST['appointment_id'] ?? '';

            if (empty($appointmentId)) {
                echo json_encode(['success' => false, 'message' => 'Appointment ID is required']);
                exit;
            }

            $appointment = $appointmentsModel->getAppointmentById($appointmentId, $patientId);

            if ($appointment !== false) {
                // Return raw time (H:i:s) so the edit modal can pre-select the correct slot
                echo json_encode(['success' => true, 'appointment' => $appointment]);
            }
            else {
                echo json_encode(['success' => false, 'message' => 'Appointment not found']);
            }
            break;

        case 'update_appointment':
            // Edit an existing scheduled appointment
            $appointmentId   = $_POST['appointment_id']   ?? '';
            $appointmentDate = $_POST['appointment_date'] ?? '';
            $appointmentTime = $_POST['appointment_time'] ?? '';
            $mode            = $_POST['mode']            ?? '';
            $video_link      = $_POST['video_link']      ?? null;
            $callback_number = $_POST['callback_number'] ?? null;

            if (empty($appointmentId) || empty($appointmentDate) || empty($appointmentTime) || empty($mode)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                exit;
            }

            // Validate date format
            $date = DateTime::createFromFormat('Y-m-d', $appointmentDate);
            if (!$date || $date->format('Y-m-d') !== $appointmentDate) {
                echo json_encode(['success' => false, 'message' => 'Invalid date format']);
                exit;
            }

            // Validate time format
            $time = DateTime::createFromFormat('H:i:s', $appointmentTime);
            if (!$time || $time->format('H:i:s') !== $appointmentTime) {
                echo json_encode(['success' => false, 'message' => 'Invalid time format']);
                exit;
            }

            $result = $appointmentsModel->updateAppointment($appointmentId, $patientId, $appointmentDate, $appointmentTime, $mode, $video_link ?: null, $callback_number ?: null);
            echo json_encode($result);
            break;

        case 'delete_appointment':
            // Hard-delete: physically remove the appointment row
            $appointmentId = $_POST['appointment_id'] ?? '';

            if (empty($appointmentId)) {
                echo json_encode(['success' => false, 'message' => 'Appointment ID is required']);
                exit;
            }

            $result = $appointmentsModel->hardDeleteAppointment($appointmentId, $patientId);
            echo json_encode($result);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }

}
catch (Exception $e) {
    error_log('Patient appointments controller error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
    exit;
}
?>