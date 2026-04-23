<?php
// Include database configuration
require_once '../../config/database.php';

// Include NGO admin model
require_once '../../models/ngoadmin/NGOAdmin.php';

// Start session with proper configuration
session_start([
    'cookie_lifetime' => 86400,
    'cookie_path' => '/',
    'cookie_secure' => false,
    'cookie_httponly' => true
]);

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /project/views/ngoadmin/register.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| Determine which step is being submitted based on POST data
|--------------------------------------------------------------------------
*/
$isStep1 = isset($_POST['full_name'], $_POST['employee_id'], $_POST['designation'], $_POST['ngo_name'])
          && !isset($_POST['email'], $_POST['username'], $_POST['password']);

$isStep2 = isset($_POST['email'], $_POST['username'], $_POST['password'])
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
    $designation = $_POST['designation'] ?? '';
    $years_experience = ($_POST['years_experience'] !== '') ? $_POST['years_experience'] : null;
    $ngo_name = $_POST['ngo_name'] ?? '';

    $errors = [];

    if (empty($full_name)) $errors[] = 'Full name is required';
    if (empty($employee_id)) $errors[] = 'Employee ID is required';
    if (empty($designation)) $errors[] = 'Designation is required';
    if (empty($ngo_name)) $errors[] = 'NGO name is required';

    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        header('Location: /project/views/ngoadmin/register.php');
        exit;
    }

    // Store Step 1 data temporarily
    $_SESSION['ngo_admin_registration_data'] = [
        'full_name' => $full_name,
        'employee_id' => $employee_id,
        'designation' => $designation,
        'years_experience' => $years_experience,
        'ngo_name' => $ngo_name
    ];

    // Debug: Log session data after storing
    error_log('Step 1 data stored in session: ' . print_r($_SESSION['ngo_admin_registration_data'], true));

    // Go to Step 2
    header('Location: /project/views/ngoadmin/register_step2.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| STEP 2: Contact Information & Account Credentials submission
|--------------------------------------------------------------------------
*/
if ($isStep2) {
    $email = $_POST['email'] ?? '';
    $contact_number = $_POST['contact_number'] ?? '';
    $office_address = $_POST['office_address'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errors = [];

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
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
        header('Location: /project/views/ngoadmin/register_step2.php');
        exit;
    }

    // Merge Step 2 data with existing Step 1 data
    if (empty($_SESSION['ngo_admin_registration_data'])) {
        $_SESSION['registration_errors'] = ['Session expired. Please start registration again.'];
        header('Location: /project/views/ngoadmin/register.php');
        exit;
    }

    $_SESSION['ngo_admin_registration_data']['email'] = $email;
    $_SESSION['ngo_admin_registration_data']['contact_number'] = $contact_number;
    $_SESSION['ngo_admin_registration_data']['office_address'] = $office_address;
    $_SESSION['ngo_admin_registration_data']['username'] = $username;
    $_SESSION['ngo_admin_registration_data']['password'] = $password;
    $_SESSION['ngo_admin_registration_data']['confirm_password'] = $confirm_password;

    // Debug: Log complete session data
    error_log('Complete registration data stored in session: ' . print_r($_SESSION['ngo_admin_registration_data'], true));

    // Debug: Also store in a file for easier debugging
    file_put_contents('debug_session.txt', 'Session data after Step 2: ' . print_r($_SESSION['ngo_admin_registration_data'], true) . "\n", FILE_APPEND);

    // Go to terms page
    header('Location: /project/views/ngoadmin/terms_conditions.php');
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
    if (empty($_SESSION['ngo_admin_registration_data'])) {
        error_log('Session data is empty: ' . print_r($_SESSION, true));
        $_SESSION['registration_errors'] = ['Session expired. Please register again.'];
        header('Location: /project/views/ngoadmin/register.php');
        exit;
    } else {
        error_log('Session data found: ' . print_r($_SESSION['ngo_admin_registration_data'], true));
    }

    // Retrieve stored registration data
    $registrationData = $_SESSION['ngo_admin_registration_data'];
    $full_name = $registrationData['full_name'];
    $employee_id = $registrationData['employee_id'];
    $designation = $registrationData['designation'];
    $years_experience = $registrationData['years_experience'];
    $ngo_name = $registrationData['ngo_name'];
    $email = $registrationData['email'];
    $contact_number = $registrationData['contact_number'];
    $office_address = $registrationData['office_address'];
    $username = $registrationData['username'];
    $password = $registrationData['password'];
    $confirm_password = $registrationData['confirm_password'];

    // Database connection
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        $_SESSION['registration_errors'] = ['Database connection failed'];
        header('Location: /project/views/ngoadmin/register.php');
        exit;
    }

    $ngoAdminModel = new NGOAdmin($db);

    // Uniqueness checks
    if ($ngoAdminModel->usernameExists($username)) {
        $_SESSION['registration_errors'] = ['Username already exists'];
        header('Location: /project/views/ngoadmin/register.php');
        exit;
    }

    if ($ngoAdminModel->emailExists($email)) {
        $_SESSION['registration_errors'] = ['Email already exists'];
        header('Location: /project/views/ngoadmin/register.php');
        exit;
    }

    if ($ngoAdminModel->employeeIdExists($employee_id)) {
        $_SESSION['registration_errors'] = ['Employee ID already exists'];
        header('Location: /project/views/ngoadmin/register.php');
        exit;
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Prepare NGO admin data for admin review
    $adminData = [
        'full_name' => $full_name,
        'employee_id' => $employee_id,
        'designation' => $designation,
        'years_experience' => $years_experience,
        'ngo_name' => $ngo_name,
        'email' => $email,
        'contact_number' => $contact_number,
        'office_address' => $office_address,
        'username' => $username,
        'password_hash' => $password_hash,
        'account_status' => 'pending' // Default status as per requirements
    ];

    // INSERT into admin review table
    try {
        $query = "INSERT INTO system_admin_ngoadminAcc
                  (full_name, employee_id, designation, years_experience,
                   ngo_name, email, contact_number, office_address, username,
                   password_hash, account_status)
                  VALUES
                  (:full_name, :employee_id, :designation, :years_experience,
                   :ngo_name, :email, :contact_number, :office_address, :username,
                   :password_hash, :account_status)";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':full_name', $adminData['full_name'], PDO::PARAM_STR);
        $stmt->bindValue(':employee_id', $adminData['employee_id'], PDO::PARAM_STR);
        $stmt->bindValue(':designation', $adminData['designation'], PDO::PARAM_STR);
        $stmt->bindValue(':years_experience', $adminData['years_experience'], $adminData['years_experience'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $stmt->bindValue(':ngo_name', $adminData['ngo_name'], PDO::PARAM_STR);
        $stmt->bindValue(':email', $adminData['email'], PDO::PARAM_STR);
        $stmt->bindValue(':contact_number', $adminData['contact_number'], $adminData['contact_number'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':office_address', $adminData['office_address'], $adminData['office_address'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':username', $adminData['username'], PDO::PARAM_STR);
        $stmt->bindValue(':password_hash', $adminData['password_hash'], PDO::PARAM_STR);
        $stmt->bindValue(':account_status', $adminData['account_status'], PDO::PARAM_STR);

        $registrationSuccess = $stmt->execute();
        if (!$registrationSuccess) {
            $_SESSION['registration_errors'] = ['Registration failed. Please try again.'];
            header('Location: /project/views/ngoadmin/register.php');
            exit;
        }
    } catch (Exception $e) {
        error_log('NGO Admin registration error: ' . $e->getMessage());
        $_SESSION['registration_errors'] = ['Registration failed: ' . $e->getMessage()];
        header('Location: /project/views/ngoadmin/register.php');
        exit;
    }

    // Cleanup registration data
    unset($_SESSION['ngo_admin_registration_data']);

    // Redirect back to terms page with success parameter to show popup
    header('Location: /project/views/ngoadmin/terms_conditions.php?registration_success=1');
    exit;
}

// Stop execution if this was a terms submission attempt
if (isset($_POST['terms_understood']) || isset($_POST['access_code_acknowledged'])) {
    $_SESSION['registration_errors'] = ['Please accept all terms to proceed.'];
    header('Location: /project/views/ngoadmin/terms_conditions.php');
    exit;
}

// If we get here, it means the form submission didn't match any pattern
// This could happen if someone tries to access the controller directly or with invalid data
error_log('Invalid form submission. POST data: ' . print_r($_POST, true));
$_SESSION['registration_errors'] = ['Invalid form submission. Please start registration again.'];
header('Location: /project/views/ngoadmin/register.php');
exit;