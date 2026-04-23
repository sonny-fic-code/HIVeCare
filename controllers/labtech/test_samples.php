<?php
// Ensure JSON output for all API calls
if (isset($_GET['action']) && $_GET['action'] !== 'view') {
    header('Content-Type: application/json');
    // Disable error output for JSON responses to prevent HTML in JSON
    error_reporting(0);
    ini_set('display_errors', 0);

    // Catch-all: ensure we always return valid JSON
    function shutdown_handler() {
        $error = error_get_last();
        if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
            error_log('Fatal error in test_samples.php: ' . json_encode($error));
            if (!headers_sent() && isset($_GET['action']) && $_GET['action'] !== 'view') {
                // For debugging, show the actual error
                echo json_encode(['success' => false, 'message' => 'Fatal error: ' . $error['message'] . ' in ' . $error['file'] . ':' . $error['line']]);
            } else {
                echo 'Fatal error: ' . $error['message'] . ' in ' . $error['file'] . ':' . $error['line'];
            }
            exit;
        }
    }
    register_shutdown_function('shutdown_handler');
}

session_start();

// Define base path for includes
$basePath = realpath(__DIR__ . '/../../'); // Get absolute path to project root

try {
    // Include required files with absolute paths
    require_once $basePath . '/config/database.php';
    require_once $basePath . '/models/labtech/LabTechSelfTestSamples.php';
    require_once $basePath . '/models/labtech/LabTechFacilityTestSamples.php';
    require_once $basePath . '/models/labtech/LabTechSelfTestResults.php';
    require_once $basePath . '/models/labtech/LabTechFacilityTestResults.php';
} catch (Exception $e) {
    if (isset($_GET['action']) && $_GET['action'] !== 'view') {
        echo json_encode(['success' => false, 'message' => 'Include error: ' . $e->getMessage()]);
        exit;
    } else {
        throw $e;
    }
}

// Check authentication for API calls
if (isset($_GET['action']) && $_GET['action'] !== 'view' && !isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$action = $_GET['action'] ?? 'view';

try {
    // Database connection
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        if (isset($_GET['action']) && $_GET['action'] !== 'view') {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            exit;
        } else {
            throw new Exception('Database connection failed');
        }
    }

    $selfTestModel = new LabTechSelfTestSamples($db);
    $facilityTestModel = new LabTechFacilityTestSamples($db);
    $selfResultModel = new LabTechSelfTestResults($db);
    $facilityResultModel = new LabTechFacilityTestResults($db);

    switch ($action) {
    case 'get_self_stats':
        try {
            $stats = $selfTestModel->getStatistics();
            echo json_encode($stats);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Failed to get statistics: ' . $e->getMessage()]);
        }
        exit;

    case 'get_facility_stats':
        try {
            $stats = $facilityTestModel->getStatistics();
            echo json_encode($stats);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Failed to get statistics: ' . $e->getMessage()]);
        }
        exit;

    case 'get_self_samples':
        try {
            $samples = $selfTestModel->getAllSamples();
            echo json_encode($samples);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Failed to get samples: ' . $e->getMessage()]);
        }
        exit;

    case 'get_facility_samples':
        try {
            $samples = $facilityTestModel->getAllSamples();
            echo json_encode($samples);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Failed to get samples: ' . $e->getMessage()]);
        }
        exit;

    case 'add_self_sample':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'patient_code' => trim($_POST['patient_code'] ?? ''),
                    'sample_code' => trim($_POST['sample_code'] ?? ''),
                    'test_type' => trim($_POST['test_type'] ?? ''),
                    'sample_date' => trim($_POST['sample_date'] ?? ''),
                    'status' => $_POST['status'] ?? 'pending'
                ];

                // Validate required fields
                if (empty($data['patient_code']) || empty($data['sample_code']) || empty($data['test_type']) || empty($data['sample_date'])) {
                    echo json_encode(['success' => false, 'message' => 'All fields are required']);
                    exit;
                }

                $sampleId = $selfTestModel->addSample($data);

                if ($sampleId) {
                    // Insert corresponding entry into test results
                    try {
                        $resultData = [
                            'patient_code' => $data['patient_code'],
                            'order_id' => $data['sample_code'],
                            'sample_type' => $data['test_type'],
                            'sample_date' => $data['sample_date'],
                            'status' => 'pending'
                        ];
                        $resultSuccess = $selfResultModel->addResult($resultData);

                        if (!$resultSuccess) {
                            // Log the error but don't fail the whole operation
                            error_log('Failed to create result entry for sample ID: ' . $sampleId);
                        }
                    } catch (Exception $resultException) {
                        // Log the error but don't fail the sample insertion
                        error_log('Exception creating result entry: ' . $resultException->getMessage());
                    }
                }

                echo json_encode(['success' => (bool)$sampleId, 'sample_id' => $sampleId]);
                exit;
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
                exit;
            }
        }
        break;

    case 'add_facility_sample':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'patient_code' => trim($_POST['patient_code'] ?? ''),
                    'booking_id' => trim($_POST['booking_id'] ?? ''),
                    'test_type' => trim($_POST['test_type'] ?? ''),
                    'sample_date' => trim($_POST['sample_date'] ?? ''),
                    'status' => $_POST['status'] ?? 'pending'
                ];

                // Validate required fields
                if (empty($data['patient_code']) || empty($data['booking_id']) || empty($data['test_type']) || empty($data['sample_date'])) {
                    echo json_encode(['success' => false, 'message' => 'All fields are required']);
                    exit;
                }

                $sampleId = $facilityTestModel->addSample($data);

                if ($sampleId) {
                    // Insert corresponding entry into test results
                    try {
                        $resultData = [
                            'patient_code' => $data['patient_code'],
                            'booking_id' => $data['booking_id'],
                            'sample_type' => $data['test_type'],
                            'sample_date' => $data['sample_date'],
                            'status' => 'pending'
                        ];
                        $resultSuccess = $facilityResultModel->addResult($resultData);

                        if (!$resultSuccess) {
                            // Log the error but don't fail the whole operation
                            error_log('Failed to create result entry for facility sample ID: ' . $sampleId);
                        }
                    } catch (Exception $resultException) {
                        // Log the error but don't fail the sample insertion
                        error_log('Exception creating facility result entry: ' . $resultException->getMessage());
                    }
                }

                echo json_encode(['success' => (bool)$sampleId, 'sample_id' => $sampleId]);
                exit;
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
                exit;
            }
        }
        break;

    case 'update_self_sample':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id = $_POST['id'];
                $data = [
                    'patient_code' => trim($_POST['patient_code']),
                    'sample_code' => trim($_POST['sample_code']),
                    'test_type' => trim($_POST['test_type']),
                    'sample_date' => trim($_POST['sample_date']),
                    'status' => $_POST['status']
                ];
                $result = $selfTestModel->updateSample($id, $data);
                echo json_encode(['success' => $result]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Update failed: ' . $e->getMessage()]);
            }
            exit;
        }
        break;

    case 'update_facility_sample':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id = $_POST['id'];
                $data = [
                    'patient_code' => trim($_POST['patient_code']),
                    'booking_id' => trim($_POST['booking_id']),
                    'test_type' => trim($_POST['test_type']),
                    'sample_date' => trim($_POST['sample_date']),
                    'status' => $_POST['status']
                ];
                $result = $facilityTestModel->updateSample($id, $data);
                echo json_encode(['success' => $result]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Update failed: ' . $e->getMessage()]);
            }
            exit;
        }
        break;

    case 'delete_self_sample':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id = $_POST['id'];
                $result = $selfTestModel->deleteSample($id);
                echo json_encode(['success' => $result]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Delete failed: ' . $e->getMessage()]);
            }
            exit;
        }
        break;

    case 'delete_facility_sample':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id = $_POST['id'];
                $result = $facilityTestModel->deleteSample($id);
                echo json_encode(['success' => $result]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Delete failed: ' . $e->getMessage()]);
            }
            exit;
        }
        break;

    default:
        // For API calls with unknown actions, return error
        if (isset($_GET['action'])) {
            echo json_encode(['success' => false, 'message' => 'Unknown action']);
            exit;
        }
        // Load the view for regular page loads
        include $basePath . '/views/labtech/test_samples.php';
        break;
    }
} catch (Exception $e) {
    error_log('Error in test_samples.php: ' . $e->getMessage());
    if (isset($_GET['action']) && $_GET['action'] !== 'view') {
        echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
    } else {
        // For view requests, show error on page
        echo '<h1>Error</h1><p>' . htmlspecialchars($e->getMessage()) . '</p>';
    }
    exit;
}

// Final safety net for API calls - ensure we always return JSON
if (isset($_GET['action']) && $_GET['action'] !== 'view' && !headers_sent()) {
    echo json_encode(['success' => false, 'message' => 'Unexpected end of script']);
}
?>
