<?php
// Disable error output for JSON responses
error_reporting(0);
ini_set('display_errors', 0);

session_start();
if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Set JSON response header for API responses
if (isset($_GET['action']) && $_GET['action'] !== 'view') {
    header('Content-Type: application/json');
}

require_once '../../models/labtech/LabTechSelfTestResults.php';
require_once '../../models/labtech/LabTechFacilityTestResults.php';
require_once '../../models/patient/PatientSelftestResults.php';
require_once '../../models/patient/PatientFacilitybasedtestResults.php';

$action = $_GET['action'] ?? 'view';

try {
    require_once '../../config/database.php';
    $database = new Database();
    $pdo = $database->getConnection();

    $selfResultModel = new LabTechSelfTestResults($pdo);
    $facilityResultModel = new LabTechFacilityTestResults($pdo);
    $patientSelfResultModel = new PatientSelftestResults($pdo);
    $patientFacilityResultModel = new PatientFacilitybasedtestResults($pdo);

    switch ($action) {
    case 'get_self_stats':
        $stats = $selfResultModel->getStatistics();
        echo json_encode($stats);
        break;

    case 'get_facility_stats':
        $stats = $facilityResultModel->getStatistics();
        echo json_encode($stats);
        break;

    case 'get_self_results':
        $results = $selfResultModel->getAllResults();
        echo json_encode($results);
        break;

    case 'get_facility_results':
        $results = $facilityResultModel->getAllResults();
        echo json_encode($results);
        break;

    case 'upload_result':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultId = $_POST['result_id'];
            
            // Handle file upload
            if (isset($_FILES['result_file']) && $_FILES['result_file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['result_file'];
                $fileName = basename($file['name']);
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                
                // Validate file type
                $allowedTypes = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
                if (!in_array($fileExt, $allowedTypes)) {
                    echo json_encode(['success' => false, 'message' => 'Invalid file type']);
                    exit;
                }
                
                // Validate file size (10MB max)
                if ($file['size'] > 10 * 1024 * 1024) {
                    echo json_encode(['success' => false, 'message' => 'File too large']);
                    exit;
                }
                
                // Create uploads directory if not exists
                $uploadDir = '../../uploads/results/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                // Generate unique filename
                $uniqueName = uniqid() . '_' . $fileName;
                $filePath = $uploadDir . $uniqueName;
                
                if (move_uploaded_file($file['tmp_name'], $filePath)) {
                    // Update database - check if self or facility
                    $selfResult = $selfResultModel->getResultById($resultId);
                    if ($selfResult) {
                        $selfResultModel->updateResultFile($resultId, $uniqueName);
                    } else {
                        $facilityResultModel->updateResultFile($resultId, $uniqueName);
                    }
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Upload failed']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'No file uploaded']);
            }
        }
        break;

    case 'send_to_patient':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $success = false;
            $message = 'Unknown error';

            error_log("send_to_patient started for id: $id");

            try {
                // Check if self or facility
                $selfResult = $selfResultModel->getResultById($id);
                error_log("selfResult: " . json_encode($selfResult));
                if ($selfResult) {
                    // Get patient_id from order_id
                    $query = "SELECT patient_id FROM patient_selfTesting_orders WHERE order_id = ?";
                    $stmt = $pdo->prepare($query);
                    $stmt->execute([$selfResult['order_id']]);
                    $order = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (!$order) {
                        $message = 'Order not found for order_id: ' . $selfResult['order_id'];
                        error_log($message);
                        echo json_encode(['success' => false, 'message' => $message]);
                        exit;
                    } else {
                        $patientId = $order['patient_id'];

                        // Insert into patient_selftest_results
                        error_log("Attempting to insert: patient_id=$patientId, order_id={$selfResult['order_id']}, sample_type={$selfResult['sample_type']}, sample_date={$selfResult['sample_date']}, result_file={$selfResult['result_file']}");
                        $insertResult = $patientSelfResultModel->createResult($patientId, $selfResult['order_id'], $selfResult['sample_type'], $selfResult['sample_date'], $selfResult['result_file']);
                        if ($insertResult === true) {
                            $selfResultModel->markAsSent($id);
                            $success = true;
                            $message = 'Result sent to patient successfully';
                            error_log('Successfully inserted self test result for patient_id: ' . $patientId);
                        } else {
                            // Debug the insertion failure
                            $message = 'Failed to insert into patient results table. Error: ' . $insertResult;
                            error_log('Patient self result insert failed: ' . $insertResult . ' for patient_id: ' . $patientId);
                        }
                    }
                } else {
                    $facilityResult = $facilityResultModel->getResultById($id);
                    error_log("facilityResult: " . json_encode($facilityResult));
                    if ($facilityResult) {
                        // Get patient_id from booking_id
                        $query = "SELECT patient_id FROM patient_facilityTesting_booking WHERE booking_id = ?";
                        $stmt = $pdo->prepare($query);
                        $stmt->execute([$facilityResult['booking_id']]);
                        $booking = $stmt->fetch(PDO::FETCH_ASSOC);
                        if (!$booking) {
                            $message = 'Booking not found for booking_id: ' . $facilityResult['booking_id'];
                            error_log($message);
                            echo json_encode(['success' => false, 'message' => $message]);
                            exit;
                        } else {
                            $patientId = $booking['patient_id'];

                            // Insert into patient_facilitybasedtest_results
                            $insertResult = $patientFacilityResultModel->createResult($patientId, $facilityResult['booking_id'], $facilityResult['sample_type'], $facilityResult['sample_date'], $facilityResult['result_file']);
                            if ($insertResult === true) {
                                $facilityResultModel->markAsSent($id);
                                $success = true;
                                $message = 'Result sent to patient successfully';
                                error_log('Successfully inserted facility test result for patient_id: ' . $patientId);
                            } else {
                                // Debug the insertion failure
                                $message = 'Failed to insert into patient results table. Error: ' . $insertResult;
                                error_log('Patient facility result insert failed: ' . $insertResult . ' for patient_id: ' . $patientId);
                            }
                        }
                    } else {
                        $message = 'Result not found';
                    }
                }
            } catch (Exception $e) {
                $message = 'Error: ' . $e->getMessage();
                error_log("Exception in send_to_patient: " . $e->getMessage());
            }

            error_log("Final response: success=$success, message=$message");
            echo json_encode(['success' => $success, 'message' => $message]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
        }
        break;

    case 'delete_self_result':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
            $id = $_GET['id'];
            $result = $selfResultModel->deleteResult($id);
            echo json_encode(['success' => $result]);
        }
        break;

    case 'delete_facility_result':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
            $id = $_GET['id'];
            $result = $facilityResultModel->deleteResult($id);
            echo json_encode(['success' => $result]);
        }
        break;

    default:
        // Load the view
        include '../../views/labtech/test_results.php';
        break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>