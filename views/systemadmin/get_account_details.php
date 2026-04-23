<?php
// Start session
session_start();

// Check if user is logged in and is system admin
if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
    http_response_code(403);
    echo 'Unauthorized';
    exit;
}

// Include database configuration
require_once '../../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    $account_id = $_GET['account_id'] ?? 0;
    $actor_type = $_GET['actor_type'] ?? '';

    // Define table names and id fields
    $actor_tables = [
        'doctors' => ['table' => 'doctors', 'id_field' => 'doctor_id'],
        'counsellors' => ['table' => 'system_admin_counsellorAcc', 'id_field' => 'id'],
        'lab_technicians' => ['table' => 'system_admin_labtechAcc', 'id_field' => 'id'],
        'ngo_admins' => ['table' => 'system_admin_ngoadminAcc', 'id_field' => 'id'],
        'hospital_admins' => ['table' => 'system_admin_hospitaladminAcc', 'id_field' => 'id']
    ];

    if (!isset($actor_tables[$actor_type])) {
        echo 'Invalid actor type';
        exit;
    }

    $table = $actor_tables[$actor_type]['table'];
    $id_field = $actor_tables[$actor_type]['id_field'];

    // Get account details
    $stmt = $db->prepare("SELECT * FROM $table WHERE $id_field = ?");
    $stmt->execute([$account_id]);
    $account = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$account) {
        echo 'Account not found';
        exit;
    }

    // Display account details as form fields
    echo '<div class="space-y-4">';

    // Helper function to create form field
    function createFormField($label, $value, $type = 'text') {
        $value = htmlspecialchars($value ?? '');
        echo '<div class="mb-4">';
        echo '<label class="block text-sm font-medium text-gray-700 mb-1">' . htmlspecialchars($label) . '</label>';
        if ($type === 'textarea') {
            echo '<textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent bg-gray-50" rows="3" readonly>' . $value . '</textarea>';
        } else {
            echo '<input type="' . $type . '" value="' . $value . '" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent bg-gray-50" readonly>';
        }
        echo '</div>';
    }

    // Common fields
    createFormField('Full Name', $account['full_name']);
    createFormField('Email', $account['email'], 'email');
    createFormField('Username', $account['username']);

    if (isset($account['contact_number']) && $account['contact_number']) {
        createFormField('Contact Number', $account['contact_number']);
    }

    // Actor-specific fields
    switch ($actor_type) {
        case 'doctors':
            createFormField('Medical License Number', $account['medical_license_number']);
            createFormField('License Authority', $account['license_authority']);
            createFormField('Specialty', $account['specialty']);
            if ($account['years_experience']) {
                createFormField('Years of Experience', $account['years_experience'], 'number');
            }
            if ($account['workplace']) {
                createFormField('Workplace', $account['workplace']);
            }
            break;

        case 'counsellors':
            createFormField('Counsellor Registration Number', $account['counsellor_registration_number']);
            createFormField('Certification Authority', $account['certification_authority']);
            createFormField('Specialization', $account['specialization']);
            if ($account['years_experience']) {
                createFormField('Years of Experience', $account['years_experience'], 'number');
            }
            if ($account['workplace']) {
                createFormField('Workplace', $account['workplace']);
            }
            break;

        case 'lab_technicians':
            createFormField('Lab License Number', $account['lab_license_number']);
            createFormField('License Authority', $account['license_authority']);
            createFormField('Department', $account['department']);
            if ($account['years_experience']) {
                createFormField('Years of Experience', $account['years_experience'], 'number');
            }
            if ($account['workplace']) {
                createFormField('Workplace', $account['workplace']);
            }
            break;

        case 'ngo_admins':
            createFormField('Employee ID', $account['employee_id']);
            createFormField('Designation', $account['designation']);
            createFormField('NGO Name', $account['ngo_name']);
            if ($account['years_experience']) {
                createFormField('Years of Experience', $account['years_experience'], 'number');
            }
            if ($account['office_address']) {
                createFormField('Office Address', $account['office_address'], 'textarea');
            }
            break;

        case 'hospital_admins':
            createFormField('Employee ID', $account['employee_id']);
            createFormField('Designation Role', $account['designation_role']);
            createFormField('Affiliated Hospital', $account['affiliated_hospital']);
            if ($account['years_experience']) {
                createFormField('Years of Experience', $account['years_experience'], 'number');
            }
            if ($account['hospital_address']) {
                createFormField('Hospital Address', $account['hospital_address'], 'textarea');
            }
            if ($account['official_hospital_email']) {
                createFormField('Official Hospital Email', $account['official_hospital_email'], 'email');
            }
            break;
    }

    // Status and creation info
    echo '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
    $status_field = ($actor_type === 'doctors') ? 'status' : 'account_status';
    createFormField('Account Status', ucfirst($account[$status_field]));
    createFormField('Created At', date('Y-m-d H:i:s', strtotime($account['created_at'])), 'datetime-local');
    echo '</div>';

    echo '</div>';

} catch (Exception $e) {
    error_log('Account details error: ' . $e->getMessage());
    echo 'Error loading account details';
}
?>