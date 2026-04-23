<?php
// Start session
session_start();

// Check if user is logged in and is system admin
if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Include database configuration
require_once '../../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    $account_id = $_POST['account_id'] ?? 0;
    $actor_type = $_POST['actor_type'] ?? '';

    // Validate input
    if (!$account_id || !$actor_type) {
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
        exit;
    }

    // Define table names and id fields
    $actor_tables = [
        'doctors' => ['table' => 'doctors', 'id_field' => 'doctor_id'],
        'counsellors' => ['table' => 'system_admin_counsellorAcc', 'id_field' => 'id'],
        'lab_technicians' => ['table' => 'system_admin_labtechAcc', 'id_field' => 'id'],
        'ngo_admins' => ['table' => 'system_admin_ngoadminAcc', 'id_field' => 'id'],
        'hospital_admins' => ['table' => 'system_admin_hospitaladminAcc', 'id_field' => 'id']
    ];

    if (!isset($actor_tables[$actor_type])) {
        echo json_encode(['success' => false, 'message' => 'Invalid actor type']);
        exit;
    }

    $table = $actor_tables[$actor_type]['table'];
    $id_field = $actor_tables[$actor_type]['id_field'];

    // Delete account
    $stmt = $db->prepare("DELETE FROM $table WHERE $id_field = ?");
    $stmt->execute([$account_id]);

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    error_log('Delete account error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>