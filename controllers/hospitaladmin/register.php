<?php
// Include database configuration
require_once '../../config/database.php';

// Include Hospital admin model
require_once '../../models/hospitaladmin/HospitalAdmin.php';

// Start session with proper configuration
session_start([
    'cookie_lifetime' => 86400,
    'cookie_path' => '/',
    'cookie_secure' => false,
    'cookie_httponly' => true
]);

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /project/views/hospitaladmin/register.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| Determine which step is being submitted based on POST data
|--------------------------------------------------------------------------
*/
$isStep1 = isset($_POST['full_name'], $_POST['employee_id'], $_POST['designation_role'], $_POST['affiliated_hospital'])
          && !isset($_POST['email_address'], $_POST['username'], $_POST['password']);

$isStep2 = isset($_POST['email_address'], $_POST['username'], $_POST['password'])
          && !isset($_POST['terms_understood'], $_POST['access_code_acknowledged']);

$isStep3 = isset($_POST['terms_understood'], $_POST['access_code_acknowledged']);

/*
|--------------------------------------------------------------------------
| STEP 1: Initial registration form submission (Personal & Professional Info)
|--------------------------------------------------------------------------
*/
if ($isStep1) {
    $full_name = $_POST['full_name'] ?? '';
    $employee_id = $_POST['employee_id'] ?? '';
    $designation_role = $_POST['designation_role'] ?? '';
    $years_experience = ($_POST['years_experience'] !== '') ? $_POST['years_experience'] : null;
    $affiliated_hospital = $_POST['affiliated_hospital'] ?? '';

    $errors = [];

    if (empty($full_name)) $errors[] = 'Full name is required';
    if (empty($employee_id)) $errors[] = 'Employee ID is required';
    if (empty($designation_role)) $errors[] = 'Designation/Role is required';
    if (empty($affiliated_hospital)) $errors[] = 'Affiliated hospital is required';

    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        header('Location: /project/views/hospitaladmin/register.php');
        exit;
    }

    // Store Step 1 data temporarily
    $_SESSION['hospital_admin_registration_data'] = [
        'full_name' => $full_name,
        'employee_id' => $employee_id,
        'designation_role' => $designation_role,
        'years_experience' => $years_experience,
        'affiliated_hospital' => $affiliated_hospital
    ];

    // Debug: Log session data after storing
    error_log('Step 1 data stored in session: ' . print_r($_SESSION['hospital_admin_registration_data'], true));

    // Go to Step 2
    header('Location: /project/views/hospitaladmin/register_step2.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| STEP 2: Contact Information & Account Credentials submission
|--------------------------------------------------------------------------
*/
if ($isStep2) {
    $email_address = $_POST['email_address'] ?? '';
    $contact_number = $_POST['contact_number'] ?? '';
    $hospital_address = $_POST['hospital_address'] ?? '';
    $official_hospital_email = $_POST['official_hospital_email'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errors = [];

    if (empty($email_address) || !filter_var($email_address, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    if (empty($username)) $errors[] = 'Username is required';
    if (empty($password) || strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters';
    }
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
    }

    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        header('Location: /project/views/hospitaladmin/register_step2.php');
        exit;
    }

    // Merge Step 2 data with existing Step 1 data
    if (empty($_SESSION['hospital_admin_registration_data'])) {
        $_SESSION['registration_errors'] = ['Session expired. Please start registration again.'];
        header('Location: /project/views/hospitaladmin/register.php');
        exit;
    }

    $_SESSION['hospital_admin_registration_data']['email_address'] = $email_address;
    $_SESSION['hospital_admin_registration_data']['contact_number'] = $contact_number;
    $_SESSION['hospital_admin_registration_data']['hospital_address'] = $hospital_address;
    $_SESSION['hospital_admin_registration_data']['official_hospital_email'] = $official_hospital_email;
    $_SESSION['hospital_admin_registration_data']['username'] = $username;
    $_SESSION['hospital_admin_registration_data']['password'] = $password;
    $_SESSION['hospital_admin_registration_data']['confirm_password'] = $confirm_password;

    // Debug: Log complete session data
    error_log('Complete registration data stored in session: ' . print_r($_SESSION['hospital_admin_registration_data'], true));

    // Debug: Also store in a file for easier debugging
    file_put_contents('debug_session.txt', 'Session data after Step 2: ' . print_r($_SESSION['hospital_admin_registration_data'], true) . "\n", FILE_APPEND);

    // Go to terms page
    header('Location: /project/views/hospitaladmin/terms_conditions.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| STEP 3: Submission from Terms & Conditions page
|--------------------------------------------------------------------------
| This submission MUST contain the consent checkboxes
*/
error_log('Controller received POST request. POST data: ' . print_r($_POST, true));
error_log('Session data at start: ' . print_r($_SESSION, true));

if (
    isset($_POST['terms_understood']) &&
    isset($_POST['access_code_acknowledged']) &&
    $_POST['terms_understood'] == '1' &&
    $_POST['access_code_acknowledged'] == '1'
) {
    error_log('Terms condition matched - proceeding with registration');
    // Debug: Check session data
    error_log('Terms submission received. Session data: ' . print_r($_SESSION, true));
    error_log('POST data: ' . print_r($_POST, true));

    // Ensure session data exists
    if (empty($_SESSION['hospital_admin_registration_data'])) {
        error_log('Session data is empty: ' . print_r($_SESSION, true));
        $_SESSION['registration_errors'] = ['Session expired. Please register again.'];
        header('Location: /project/views/hospitaladmin/register.php');
        exit;
    } else {
        error_log('Session data found: ' . print_r($_SESSION['hospital_admin_registration_data'], true));
    }

    // Retrieve stored registration data
    $registrationData = $_SESSION['hospital_admin_registration_data'];
    $full_name = $registrationData['full_name'];
    $employee_id = $registrationData['employee_id'];
    $designation_role = $registrationData['designation_role'];
    $years_experience = $registrationData['years_experience'];
    $affiliated_hospital = $registrationData['affiliated_hospital'];
    $email_address = $registrationData['email_address'];
    $contact_number = $registrationData['contact_number'];
    $hospital_address = $registrationData['hospital_address'];
    $official_hospital_email = $registrationData['official_hospital_email'];
    $username = $registrationData['username'];
    $password = $registrationData['password'];
    $confirm_password = $registrationData['confirm_password'];

    // Database connection
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        $_SESSION['registration_errors'] = ['Database connection failed'];
        header('Location: /project/views/hospitaladmin/register.php');
        exit;
    }

    $hospitalAdminModel = new HospitalAdmin($db);

    // Uniqueness checks
    if ($hospitalAdminModel->usernameExists($username)) {
        $_SESSION['registration_errors'] = ['Username already exists'];
        header('Location: /project/views/hospitaladmin/register.php');
        exit;
    }

    if ($hospitalAdminModel->emailExists($email_address)) {
        $_SESSION['registration_errors'] = ['Email already exists'];
        header('Location: /project/views/hospitaladmin/register.php');
        exit;
    }

    if ($hospitalAdminModel->employeeIdExists($employee_id)) {
        $_SESSION['registration_errors'] = ['Employee ID already exists'];
        header('Location: /project/views/hospitaladmin/register.php');
        exit;
    }

    if (!empty($official_hospital_email) && $hospitalAdminModel->officialEmailExists($official_hospital_email)) {
        $_SESSION['registration_errors'] = ['Official hospital email already exists'];
        header('Location: /project/views/hospitaladmin/register.php');
        exit;
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Prepare Hospital admin data for admin review
    $adminData = [
        'full_name' => $full_name,
        'employee_id' => $employee_id,
        'designation_role' => $designation_role,
        'years_experience' => $years_experience,
        'affiliated_hospital' => $affiliated_hospital,
        'email_address' => $email_address,
        'contact_number' => $contact_number,
        'hospital_address' => $hospital_address,
        'official_hospital_email' => $official_hospital_email,
        'username' => $username,
        'password_hash' => $password_hash,
        'account_status' => 'pending' // Default status as per requirements
    ];

    // INSERT into admin review table
    try {
        $query = "INSERT INTO system_admin_hospitaladminAcc
                  (full_name, employee_id, designation_role, years_experience,
                   affiliated_hospital, email_address, contact_number,
                   hospital_address, official_hospital_email, username, password_hash, account_status)
                  VALUES
                  (:full_name, :employee_id, :designation_role, :years_experience,
                   :affiliated_hospital, :email_address, :contact_number,
                   :hospital_address, :official_hospital_email, :username, :password_hash, :account_status)";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':full_name', $adminData['full_name'], PDO::PARAM_STR);
        $stmt->bindValue(':employee_id', $adminData['employee_id'], PDO::PARAM_STR);
        $stmt->bindValue(':designation_role', $adminData['designation_role'], PDO::PARAM_STR);
        $stmt->bindValue(':years_experience', $adminData['years_experience'], $adminData['years_experience'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $stmt->bindValue(':affiliated_hospital', $adminData['affiliated_hospital'], PDO::PARAM_STR);
        $stmt->bindValue(':email_address', $adminData['email_address'], PDO::PARAM_STR);
        $stmt->bindValue(':contact_number', $adminData['contact_number'], $adminData['contact_number'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':hospital_address', $adminData['hospital_address'], $adminData['hospital_address'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':official_hospital_email', $adminData['official_hospital_email'], $adminData['official_hospital_email'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':username', $adminData['username'], PDO::PARAM_STR);
        $stmt->bindValue(':password_hash', $adminData['password_hash'], PDO::PARAM_STR);
        $stmt->bindValue(':account_status', $adminData['account_status'], PDO::PARAM_STR);

        $registrationSuccess = $stmt->execute();
        if (!$registrationSuccess) {
            $_SESSION['registration_errors'] = ['Registration failed. Please try again.'];
            header('Location: /project/views/hospitaladmin/register.php');
            exit;
        }
    } catch (Exception $e) {
        error_log('Hospital Admin registration error: ' . $e->getMessage());
        $_SESSION['registration_errors'] = ['Registration failed: ' . $e->getMessage()];
        header('Location: /project/views/hospitaladmin/register.php');
        exit;
    }

    // Cleanup registration data
    unset($_SESSION['hospital_admin_registration_data']);

    // Redirect back to terms page with success parameter to show popup
    header('Location: /project/views/hospitaladmin/terms_conditions.php?registration_success=1');
    exit;
}

// Stop execution if this was a terms submission attempt
if (isset($_POST['terms_understood']) || isset($_POST['access_code_acknowledged'])) {
    $_SESSION['registration_errors'] = ['Please accept all terms to proceed.'];
    header('Location: /project/views/hospitaladmin/terms_conditions.php');
    exit;
}

// If we get here, it means the form submission didn't match any pattern
// This could happen if someone tries to access the controller directly or with invalid data
error_log('Invalid form submission. POST data: ' . print_r($_POST, true));
$_SESSION['registration_errors'] = ['Invalid form submission. Please start registration again.'];
header('Location: /project/views/hospitaladmin/register.php');
exit;