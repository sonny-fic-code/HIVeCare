<?php
// Start output buffering
if (ob_get_level() === 0) { ob_start(); }

// Include database configuration
require_once '../../config/database.php';

// Include model for medication orders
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

// Initialize model
$medOrderModel = new NGOAdminsMedsOrders($db);

// Start session
session_start();

// Always return JSON and clean buffer
header('Content-Type: application/json');
if (ob_get_level()) { ob_clean(); }

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    error_log("NGOAdminsMedsOrders Controller: User not logged in");
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get the NGO name associated with the logged-in admin
$ngo_name = $_SESSION['affiliated_ngo'] ?? $_SESSION['ngo_name'] ?? '';
error_log("NGOAdminsMedsOrders Controller: affiliated_ngo/ngo_name from session = '" . ($ngo_name ?: 'NULL/EMPTY') . "'");
if (empty($ngo_name)) {
    error_log("NGOAdminsMedsOrders Controller: NGO affiliation missing, returning error");
    echo json_encode(['error' => 'NGO affiliation not found in session. Please log in again.']);
    exit;
}

// Ensure we have a valid database connection in model
try {
    // Handle AJAX requests
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        switch ($action) {
            // Medication Order stats
            case 'get_meds_stats':
                $stats = $medOrderModel->getStats($ngo_name);
                echo json_encode($stats);
                break;

            // Medication Order actions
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

            default:
                echo json_encode(['error' => 'Invalid action']);
        }
        exit;
    }

    // If not a POST request, redirect to medication orders page
    header('Location: /project/views/ngoadmin/medication_orders.php');
    exit;
} catch (Exception $e) {
    error_log("NGOAdminsMedsOrders Controller Exception: " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
    echo json_encode(['error' => 'Server error occurred. Please contact support.']);
    exit;
}