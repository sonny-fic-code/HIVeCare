<?php
// Include database configuration
require_once '../../config/database.php';

// Include models
require_once '../../models/hospitaladmin/HospitalInventorySelfTestKits.php';
require_once '../../models/hospitaladmin/HospitalInventoryFacilityBasedTestKits.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize models
$selfTestModel = new HospitalInventorySelfTestKits($db);
$facilityTestModel = new HospitalInventoryFacilityBasedTestKits($db);

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get the hospital name associated with the logged-in admin
$hospital_name = $_SESSION['affiliated_hospital'] ?? '';
if (empty($hospital_name)) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Hospital affiliation not found in session']);
    exit;
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'get_stats':
            // Get statistics for the dashboard scoped to the hospital
            $selfTotal = $selfTestModel->getTotalStock($hospital_name);
            $facilityTotal = $facilityTestModel->getTotalStock($hospital_name);
            $selfLowStock = $selfTestModel->getLowStockCount($hospital_name);
            $facilityLowStock = $facilityTestModel->getLowStockCount($hospital_name);

            echo json_encode([
                'selfTotal' => $selfTotal,
                'facilityTotal' => $facilityTotal,
                'selfLowStock' => $selfLowStock,
                'facilityLowStock' => $facilityLowStock
            ]);
            break;

        case 'get_self_inventory':
            // Ensure default inventory exists for this hospital
            $selfTestModel->seedDefaultInventory($hospital_name);
            $inventory = $selfTestModel->getAll($hospital_name);
            echo json_encode($inventory);
            break;

        case 'get_facility_inventory':
            // Ensure default inventory exists for this hospital
            $facilityTestModel->seedDefaultInventory($hospital_name);
            $inventory = $facilityTestModel->getAll($hospital_name);
            echo json_encode($inventory);
            break;

        case 'update_self_stock':
            $id = $_POST['id'] ?? 0;
            $count = $_POST['count'] ?? 0;

            if ($selfTestModel->updateStock($id, $count, $hospital_name)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Failed to update stock']);
            }
            break;

        case 'update_facility_stock':
            $id = $_POST['id'] ?? 0;
            $count = $_POST['count'] ?? 0;

            if ($facilityTestModel->updateStock($id, $count, $hospital_name)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Failed to update stock']);
            }
            break;

        default:
            echo json_encode(['error' => 'Invalid action']);
    }
    exit;
}

// If not a POST request, redirect to inventory page
header('Location: /project/views/hospitaladmin/inventory.php');
exit;
?>