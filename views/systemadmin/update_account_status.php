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
    $status = $_POST['status'] ?? '';
    $actor_type = $_POST['actor_type'] ?? '';

    // Validate input
    if (!$account_id || !in_array($status, ['pending', 'active', 'cancelled']) || !$actor_type) {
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

    // Get current account data
    $stmt = $db->prepare("SELECT * FROM $table WHERE $id_field = ?");
    $stmt->execute([$account_id]);
    $account = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$account) {
        echo json_encode(['success' => false, 'message' => 'Account not found']);
        exit;
    }

    // If activating an account, also insert into the main table (skip for doctors as they are already in main table)
    if ($status === 'active' && $actor_type !== 'doctors') {
        // Define main table names and field mappings
        $main_tables = [
            'doctors' => [
                'table' => 'doctors',
                'fields' => [
                    'full_name', 'medical_license_number', 'license_authority', 'specialty',
                    'years_experience', 'workplace', 'email', 'contact_number', 'username', 'password_hash'
                ]
            ],
            'counsellors' => [
                'table' => 'counsellors',
                'fields' => [
                    'full_name', 'counsellor_registration_number', 'certification_authority', 'specialization',
                    'years_experience', 'workplace', 'email', 'contact_number', 'username', 'password_hash'
                ]
            ],
            'lab_technicians' => [
                'table' => 'lab_technicians',
                'fields' => [
                    'full_name', 'lab_license_number', 'license_authority', 'department',
                    'years_experience', 'workplace', 'email', 'contact_number', 'username', 'password_hash'
                ]
            ],
            'ngo_admins' => [
                'table' => 'ngo_admins',
                'fields' => [
                    'full_name', 'employee_id', 'designation', 'years_experience',
                    'ngo_name', 'email', 'contact_number', 'office_address', 'username', 'password_hash'
                ]
            ],
            'hospital_admins' => [
                'table' => 'hospital_admins',
                'fields' => [
                    'full_name', 'employee_id', 'designation_role', 'years_experience',
                    'affiliated_hospital', 'email_address', 'contact_number',
                    'hospital_address', 'official_hospital_email', 'username', 'password_hash'
                ]
            ]
        ];

        $main_table_info = $main_tables[$actor_type];

        // Check if already exists in main table
        $email_column = ($actor_type === 'hospital_admins') ? 'email_address' : 'email';
        $check_stmt = $db->prepare("SELECT COUNT(*) FROM {$main_table_info['table']} WHERE username = ? OR $email_column = ?");
        $check_stmt->execute([$account['username'], $account[$email_column]]);
        if ($check_stmt->fetchColumn() > 0) {
            echo json_encode(['success' => false, 'message' => 'Account already exists in main system']);
            exit;
        }

        // Insert into main table
        $field_list = implode(', ', $main_table_info['fields']);
        $placeholders = str_repeat('?, ', count($main_table_info['fields']) - 1) . '?';
        $insert_stmt = $db->prepare("INSERT INTO {$main_table_info['table']} ($field_list, status) VALUES ($placeholders, 'active')");

        $values = [];
        foreach ($main_table_info['fields'] as $field) {
            if ($field === 'email_address') {
                $values[] = $account['email_address'];
            } elseif ($field === 'counsellor_registration_number') {
                $values[] = $account['counsellor_registration_number'];
            } elseif ($field === 'certification_authority') {
                $values[] = $account['certification_authority'];
            } elseif ($field === 'specialization') {
                $values[] = $account['specialization'];
            } elseif ($field === 'lab_license_number') {
                $values[] = $account['lab_license_number'];
            } else {
                $values[] = $account[$field] ?? null;
            }
        }

        $insert_stmt->execute($values);
    }

    // Update status
    $status_field = ($actor_type === 'doctors') ? 'status' : 'account_status';
    $update_sql = "UPDATE $table SET $status_field = ?";
    if ($actor_type !== 'doctors') {
        $update_sql .= ", updated_at = CURRENT_TIMESTAMP";
    }
    $update_sql .= " WHERE $id_field = ?";
    $stmt = $db->prepare($update_sql);
    $stmt->execute([$status, $account_id]);

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    error_log('Update status error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>