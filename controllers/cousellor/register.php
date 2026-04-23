<?php
// Include database configuration
require_once '../../config/database.php';

// Include cousellor model
require_once '../../models/cousellor/Cousellor.php';

// Start session with proper configuration
session_start([
    'cookie_lifetime' => 86400,
    'cookie_path' => '/',
    'cookie_secure' => false,
    'cookie_httponly' => true
]);

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /project/views/cousellor/register.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| Determine which step is being submitted based on POST data
|--------------------------------------------------------------------------
*/
$isStep1 = isset($_POST['full_name'], $_POST['counsellor_registration_number'], $_POST['certification_authority'], $_POST['specialization'])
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
    $counsellor_registration_number = $_POST['counsellor_registration_number'] ?? '';
    $certification_authority = $_POST['certification_authority'] ?? '';
    $specialization = $_POST['specialization'] ?? '';
    $years_experience = ($_POST['years_experience'] !== '') ? $_POST['years_experience'] : null;
    $workplace = $_POST['workplace'] ?? '';

    $errors = [];

    if (empty($full_name)) $errors[] = 'Full name is required';
    if (empty($counsellor_registration_number)) $errors[] = 'Counsellor registration number is required';
    if (empty($certification_authority)) $errors[] = 'Certification authority is required';
    if (empty($specialization)) $errors[] = 'Specialization is required';

    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        header('Location: /project/views/cousellor/register.php');
        exit;
    }

    // Store Step 1 data temporarily
    $_SESSION['cousellor_registration_data'] = [
        'full_name' => $full_name,
        'counsellor_registration_number' => $counsellor_registration_number,
        'certification_authority' => $certification_authority,
        'specialization' => $specialization,
        'years_experience' => $years_experience,
        'workplace' => $workplace
    ];

    // Debug: Log session data after storing
    error_log('Step 1 data stored in session: ' . print_r($_SESSION['cousellor_registration_data'], true));

    // Go to Step 2
    header('Location: /project/views/cousellor/register_step2.php');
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
        header('Location: /project/views/cousellor/register_step2.php');
        exit;
    }

    // Merge Step 2 data with existing Step 1 data
    if (empty($_SESSION['cousellor_registration_data'])) {
        $_SESSION['registration_errors'] = ['Session expired. Please start registration again.'];
        header('Location: /project/views/cousellor/register.php');
        exit;
    }

    $_SESSION['cousellor_registration_data']['email'] = $email;
    $_SESSION['cousellor_registration_data']['contact_number'] = $contact_number;
    $_SESSION['cousellor_registration_data']['username'] = $username;
    $_SESSION['cousellor_registration_data']['password'] = $password;
    $_SESSION['cousellor_registration_data']['confirm_password'] = $confirm_password;

    // Debug: Log complete session data
    error_log('Complete registration data stored in session: ' . print_r($_SESSION['cousellor_registration_data'], true));

    // Debug: Also store in a file for easier debugging
    file_put_contents('debug_session.txt', 'Session data after Step 2: ' . print_r($_SESSION['cousellor_registration_data'], true) . "\n", FILE_APPEND);

    // Go to terms page
    header('Location: /project/views/cousellor/terms_conditions.php');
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
    if (empty($_SESSION['cousellor_registration_data'])) {
        error_log('Session data is empty: ' . print_r($_SESSION, true));
        $_SESSION['registration_errors'] = ['Session expired. Please register again.'];
        header('Location: /project/views/cousellor/register.php');
        exit;
    } else {
        error_log('Session data found: ' . print_r($_SESSION['cousellor_registration_data'], true));
    }

    // Retrieve stored registration data
    $registrationData = $_SESSION['cousellor_registration_data'];
    $full_name = $registrationData['full_name'];
    $counsellor_registration_number = $registrationData['counsellor_registration_number'];
    $certification_authority = $registrationData['certification_authority'];
    $specialization = $registrationData['specialization'];
    $years_experience = $registrationData['years_experience'];
    $workplace = $registrationData['workplace'];
    $email = $registrationData['email'];
    $contact_number = $registrationData['contact_number'];
    $username = $registrationData['username'];
    $password = $registrationData['password'];
    $confirm_password = $registrationData['confirm_password'];

    // Database connection
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        $_SESSION['registration_errors'] = ['Database connection failed'];
        header('Location: /project/views/cousellor/register.php');
        exit;
    }

    $cousellorModel = new Cousellor($db);

    // Uniqueness checks
    if ($cousellorModel->usernameExists($username)) {
        $_SESSION['registration_errors'] = ['Username already exists'];
        header('Location: /project/views/cousellor/register.php');
        exit;
    }

    if ($cousellorModel->emailExists($email)) {
        $_SESSION['registration_errors'] = ['Email already exists'];
        header('Location: /project/views/cousellor/register.php');
        exit;
    }

    if ($cousellorModel->counsellorRegistrationExists($counsellor_registration_number)) {
        $_SESSION['registration_errors'] = ['Counsellor registration number already exists'];
        header('Location: /project/views/cousellor/register.php');
        exit;
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Prepare cousellor data for admin review
    $cousellorData = [
        'full_name' => $full_name,
        'counsellor_registration_number' => $counsellor_registration_number,
        'certification_authority' => $certification_authority,
        'specialization' => $specialization,
        'years_experience' => $years_experience,
        'workplace' => $workplace,
        'email' => $email,
        'contact_number' => $contact_number,
        'username' => $username,
        'password_hash' => $password_hash,
        'account_status' => 'pending' // Default status as per requirements
    ];

    // INSERT into admin review table
    try {
        $query = "INSERT INTO system_admin_counsellorAcc
                  (full_name, counsellor_registration_number, certification_authority, specialization,
                   years_experience, workplace, email, contact_number, username,
                   password_hash, account_status)
                  VALUES
                  (:full_name, :counsellor_registration_number, :certification_authority, :specialization,
                   :years_experience, :workplace, :email, :contact_number, :username,
                   :password_hash, :account_status)";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':full_name', $cousellorData['full_name'], PDO::PARAM_STR);
        $stmt->bindValue(':counsellor_registration_number', $cousellorData['counsellor_registration_number'], PDO::PARAM_STR);
        $stmt->bindValue(':certification_authority', $cousellorData['certification_authority'], PDO::PARAM_STR);
        $stmt->bindValue(':specialization', $cousellorData['specialization'], PDO::PARAM_STR);
        $stmt->bindValue(':years_experience', $cousellorData['years_experience'], $cousellorData['years_experience'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $stmt->bindValue(':workplace', $cousellorData['workplace'], $cousellorData['workplace'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':email', $cousellorData['email'], PDO::PARAM_STR);
        $stmt->bindValue(':contact_number', $cousellorData['contact_number'], $cousellorData['contact_number'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':username', $cousellorData['username'], PDO::PARAM_STR);
        $stmt->bindValue(':password_hash', $cousellorData['password_hash'], PDO::PARAM_STR);
        $stmt->bindValue(':account_status', $cousellorData['account_status'], PDO::PARAM_STR);

        $registrationSuccess = $stmt->execute();
        if (!$registrationSuccess) {
            $_SESSION['registration_errors'] = ['Registration failed. Please try again.'];
            header('Location: /project/views/cousellor/register.php');
            exit;
        }
    } catch (Exception $e) {
        error_log('Cousellor registration error: ' . $e->getMessage());
        $_SESSION['registration_errors'] = ['Registration failed: ' . $e->getMessage()];
        header('Location: /project/views/cousellor/register.php');
        exit;
    }

    // Cleanup registration data
    unset($_SESSION['cousellor_registration_data']);

    // Redirect back to terms page with success parameter to show popup
    header('Location: /project/views/cousellor/terms_conditions.php?registration_success=1');
    exit;
}

// Stop execution if this was a terms submission attempt
if (isset($_POST['terms_understood']) || isset($_POST['access_code_acknowledged'])) {
    $_SESSION['registration_errors'] = ['Please accept all terms to proceed.'];
    header('Location: /project/views/cousellor/terms_conditions.php');
    exit;
}

// If we get here, it means the form submission didn't match any pattern
// This could happen if someone tries to access the controller directly or with invalid data
error_log('Invalid form submission. POST data: ' . print_r($_POST, true));
$_SESSION['registration_errors'] = ['Invalid form submission. Please start registration again.'];
header('Location: /project/views/cousellor/register.php');
exit;