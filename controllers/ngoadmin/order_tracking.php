<?php
// Start output buffering
if (ob_get_level() === 0) { ob_start(); }

// Include database configuration
require_once '../../config/database.php';

// Include models
require_once '../../models/ngoadmin/NGOAdminsTestKitOrders.php';
require_once '../../models/ngoadmin/NGOAdminsMedsOrders.php';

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
$orderModel = new NGOAdminsTestKitOrders($db);
$medOrderModel = new NGOAdminsMedsOrders($db);

// Start session
session_start();

// Always return JSON and clean buffer
header('Content-Type: application/json');
if (ob_get_level()) { ob_clean(); }

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    error_log("NGOAdminsOrderTracking Controller: User not logged in");
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get the NGO name associated with the logged-in admin
$ngo_name = $_SESSION['affiliated_ngo'] ?? $_SESSION['ngo_name'] ?? '';
error_log("NGOAdminsOrderTracking Controller: affiliated_ngo/ngo_name from session = '" . ($ngo_name ?: 'NULL/EMPTY') . "'");
if (empty($ngo_name)) {
    error_log("NGOAdminsOrderTracking Controller: NGO affiliation missing, returning error");
    echo json_encode(['error' => 'NGO affiliation not found in session. Please log in again.']);
    exit;
}

try {
    // Handle AJAX requests
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        switch ($action) {
            // Test Kit Order stats
            case 'get_stats':
                $stats = $orderModel->getStats($ngo_name);
                echo json_encode($stats);
                break;

            // Test Kit Orders
            case 'get_orders':
                $orders = $orderModel->getAllByNGO($ngo_name);
                error_log("NGOAdminsTestKitOrders: Returning " . count($orders) . " orders. Sample: " . (count($orders) > 0 ? json_encode($orders[0]) : 'empty'));
                error_log("NGOAdminsTestKitOrders: Full response: " . json_encode($orders));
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

                if ($orderModel->update($id, $data, $ngo_name)) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Failed to update order']);
                }
                break;

            case 'delete_order':
                $id = $_POST['id'] ?? 0;
                if ($orderModel->delete($id, $ngo_name)) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Failed to delete order']);
                }
                break;

            // Medication Order stats
            case 'get_meds_stats':
                $stats = $medOrderModel->getStats($ngo_name);
                echo json_encode($stats);
                break;

            // Medication Orders
            case 'get_meds_orders':
                $orders = $medOrderModel->getAllByNGO($ngo_name);
                error_log("NGOAdminsMedsOrders: Returning " . count($orders) . " orders. Sample: " . (count($orders) > 0 ? json_encode($orders[0]) : 'empty'));
                error_log("NGOAdminsMedsOrders: Full response: " . json_encode($orders));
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

                if ($medOrderModel->update($id, $data, $ngo_name)) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Failed to update medication order']);
                }
                break;

            case 'delete_med_order':
                $id = $_POST['id'] ?? 0;
                if ($medOrderModel->delete($id, $ngo_name)) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Failed to delete medication order']);
                }
                break;

            case 'print_order':
                $id = $_POST['id'] ?? $_GET['id'] ?? 0;
                $type = $_POST['type'] ?? $_GET['type'] ?? 'test_kit';

                // Redirect to the print view with parameters
                header('Location: /project/views/ngoadmin/print_order.php?id=' . urlencode($id) . '&type=' . urlencode($type));
                exit;

            default:
                echo json_encode(['error' => 'Invalid action']);
        }
        exit;
    }

    // If not a POST request, redirect to order tracking page
    header('Location: /project/views/ngoadmin/order_tracking.php');
    exit;
} catch (Exception $e) {
    error_log("NGOAdminsOrderTracking Controller Exception: " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
    echo json_encode(['error' => 'Server error occurred. Please contact support.']);
    exit;
}