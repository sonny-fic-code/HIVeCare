<?php
// Start output buffering
if (ob_get_level() === 0) { ob_start(); }

// Include database configuration
require_once '../../config/database.php';

// Include models
require_once '../../models/hospitaladmin/HospitalAdminsTestKitOrders.php';
require_once '../../models/hospitaladmin/HospitalAdminsMedsOrders.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    if (ob_get_level()) { ob_clean(); }
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Initialize models
$orderModel = new HospitalAdminsTestKitOrders($db);
$medOrderModel = new HospitalAdminsMedsOrders($db);

// Start session
session_start();

// Always return JSON and clean buffer
header('Content-Type: application/json');
if (ob_get_level()) { ob_clean(); }

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    error_log("HospitalAdminsOrderTracking Controller: User not logged in");
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get the hospital name associated with the logged-in admin
$hospital_name = $_SESSION['affiliated_hospital'] ?? '';
error_log("HospitalAdminsOrderTracking Controller: affiliated_hospital from session = '" . ($hospital_name ?: 'NULL/EMPTY') . "'");
if (empty($hospital_name)) {
    error_log("HospitalAdminsOrderTracking Controller: Hospital affiliation missing, returning error");
    echo json_encode(['error' => 'Hospital affiliation not found in session. Please log in again.']);
    exit;
}

try {
    // Handle AJAX requests
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        switch ($action) {
            // Test Kit Order stats
            case 'get_stats':
                $stats = $orderModel->getStats($hospital_name);
                echo json_encode($stats);
                break;

            // Test Kit Orders
            case 'get_orders':
                $orders = $orderModel->getAllByHospital($hospital_name);
                error_log("HospitalAdminsTestKitOrders: Returning " . count($orders) . " orders. Sample: " . (count($orders) > 0 ? json_encode($orders[0]) : 'empty'));
                error_log("HospitalAdminsTestKitOrders: Full response: " . json_encode($orders));
                echo json_encode($orders);
                break;

            case 'update_order':
                $id = $_POST['id'] ?? 0;
                $delivery_date = $_POST['delivery_date'] ?? null;
                $delivery_status = $_POST['delivery_status'] ?? 'pending';

                $data = [
                    'delivery_date' => $delivery_date,
                    'delivery_status' => $delivery_status
                ];

                if ($orderModel->update($id, $data, $hospital_name)) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Failed to update order']);
                }
                break;

            case 'delete_order':
                $id = $_POST['id'] ?? 0;
                if ($orderModel->delete($id, $hospital_name)) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Failed to delete order']);
                }
                break;

            // Medication Order stats
            case 'get_meds_stats':
                $stats = $medOrderModel->getStats($hospital_name);
                echo json_encode($stats);
                break;

            // Medication Orders
            case 'get_meds_orders':
                $orders = $medOrderModel->getAllByHospital($hospital_name);
                error_log("HospitalAdminsMedsOrders: Returning " . count($orders) . " orders. Sample: " . (count($orders) > 0 ? json_encode($orders[0]) : 'empty'));
                error_log("HospitalAdminsMedsOrders: Full response: " . json_encode($orders));
                echo json_encode($orders);
                break;

            case 'update_med_order':
                $id = $_POST['id'] ?? 0;
                $delivery_date = $_POST['delivery_date'] ?? null;
                $delivery_status = $_POST['delivery_status'] ?? 'pending';

                $data = [
                    'delivery_date' => $delivery_date,
                    'delivery_status' => $delivery_status
                ];

                if ($medOrderModel->update($id, $data, $hospital_name)) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Failed to update medication order']);
                }
                break;

            case 'delete_med_order':
                $id = $_POST['id'] ?? 0;
                if ($medOrderModel->delete($id, $hospital_name)) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Failed to delete medication order']);
                }
                break;

            case 'print_order':
                $id = $_POST['id'] ?? $_GET['id'] ?? 0;
                $type = $_POST['type'] ?? $_GET['type'] ?? 'test_kit';

                // Redirect to the print view with parameters
                header('Location: /project/views/hospitaladmin/print_order.php?id=' . urlencode($id) . '&type=' . urlencode($type));
                exit;

            default:
                echo json_encode(['error' => 'Invalid action']);
        }
        exit;
    }

    // If not a POST request, redirect to order tracking page
    header('Location: /project/views/hospitaladmin/order_tracking.php');
    exit;
} catch (Exception $e) {
    error_log("HospitalAdminsOrderTracking Controller Exception: " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
    echo json_encode(['error' => 'Server error occurred. Please contact support.']);
    exit;
}