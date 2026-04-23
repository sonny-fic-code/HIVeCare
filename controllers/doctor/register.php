<?php
// Include database configuration
require_once '../../config/database.php';

// Include doctor model
require_once '../../models/doctor/Doctor.php';

// Start session with proper configuration
session_start([
    'cookie_lifetime' => 86400,
    'cookie_path' => '/',
    'cookie_secure' => false,
    'cookie_httponly' => true
]);

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /project/views/doctor/register.php');
    exit;
}

/* |-------------------------------------------------------------------------- | Determine which step is being submitted based on POST data |-------------------------------------------------------------------------- */
$isStep1 = isset($_POST['full_name'], $_POST['medical_license_number'], $_POST['license_authority'], $_POST['specialty'])
    && !isset($_POST['email'], $_POST['username'], $_POST['password']);

$isStep2 = isset($_POST['email'], $_POST['username'], $_POST['password'])
    && !isset($_POST['terms_understood'], $_POST['access_code_acknowledged']);

$isStep3 = isset($_POST['terms_understood'], $_POST['access_code_acknowledged']);

/* |-------------------------------------------------------------------------- | STEP 1: Initial registration form submission (Personal & Professional Info) |-------------------------------------------------------------------------- */
if ($isStep1) {
    $full_name = $_POST['full_name'] ?? '';
    $medical_license_number = $_POST['medical_license_number'] ?? '';
    $license_authority = $_POST['license_authority'] ?? '';
    $specialty = $_POST['specialty'] ?? '';
    $years_experience = ($_POST['years_experience'] !== '') ? $_POST['years_experience'] : null;
    $workplace = $_POST['workplace'] ?? '';

    $errors = [];

    if (empty($full_name))
        $errors[] = 'Full name is required';
    if (empty($medical_license_number))
        $errors[] = 'Medical license number is required';
    if (empty($license_authority))
        $errors[] = 'License issuing authority is required';
    if (empty($specialty))
        $errors[] = 'Specialty is required';

    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        header('Location: /project/views/doctor/register.php');
        exit;
    }

    // Store Step 1 data temporarily
    $_SESSION['doctor_registration_data'] = [
        'full_name' => $full_name,
        'medical_license_number' => $medical_license_number,
        'license_authority' => $license_authority,
        'specialty' => $specialty,
        'years_experience' => $years_experience,
        'workplace' => $workplace
    ];

    // Debug: Log session data after storing
    error_log('Step 1 data stored in session: ' . print_r($_SESSION['doctor_registration_data'], true));

    // Go to Step 2
    header('Location: /project/views/doctor/register_step2.php');
    exit;
}

/* |-------------------------------------------------------------------------- | STEP 2: Contact Information & Account Credentials submission |-------------------------------------------------------------------------- */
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
    if (empty($username))
        $errors[] = 'Username is required';
    if (empty($password) || strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters';
    }
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
    }

    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        header('Location: /project/views/doctor/register_step2.php');
        exit;
    }

    // Merge Step 2 data with existing Step 1 data
    if (empty($_SESSION['doctor_registration_data'])) {
        $_SESSION['registration_errors'] = ['Session expired. Please start registration again.'];
        header('Location: /project/views/doctor/register.php');
        exit;
    }

    $_SESSION['doctor_registration_data']['email'] = $email;
    $_SESSION['doctor_registration_data']['contact_number'] = $contact_number;
    $_SESSION['doctor_registration_data']['username'] = $username;
    $_SESSION['doctor_registration_data']['password'] = $password;
    $_SESSION['doctor_registration_data']['confirm_password'] = $confirm_password;

    // Debug: Log complete session data
    error_log('Complete registration data stored in session: ' . print_r($_SESSION['doctor_registration_data'], true));

    // Debug: Also store in a file for easier debugging
    file_put_contents('debug_session.txt', 'Session data after Step 2: ' . print_r($_SESSION['doctor_registration_data'], true) . "\n", FILE_APPEND);

    // Go to terms page
    header('Location: /project/views/doctor/terms_conditions.php');
    exit;
}

/* |-------------------------------------------------------------------------- | STEP 3: Submission from Terms & Conditions page |-------------------------------------------------------------------------- | This submission MUST contain the consent checkboxes */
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
    if (empty($_SESSION['doctor_registration_data'])) {
        error_log('Session data is empty: ' . print_r($_SESSION, true));
        $_SESSION['registration_errors'] = ['Session expired. Please register again.'];
        header('Location: /project/views/doctor/register.php');
        exit;
    }
    else {
        error_log('Session data found: ' . print_r($_SESSION['doctor_registration_data'], true));
    }

    // Retrieve stored registration data
    $registrationData = $_SESSION['doctor_registration_data'];
    $full_name = $registrationData['full_name'];
    $medical_license_number = $registrationData['medical_license_number'];
    $license_authority = $registrationData['license_authority'];
    $specialty = $registrationData['specialty'];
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
        header('Location: /project/views/doctor/register.php');
        exit;
    }

    $doctorModel = new Doctor($db);

    // Uniqueness checks
    if ($doctorModel->usernameExists($username)) {
        $_SESSION['registration_errors'] = ['Username already exists'];
        header('Location: /project/views/doctor/register.php');
        exit;
    }

    if ($doctorModel->emailExists($email)) {
        $_SESSION['registration_errors'] = ['Email already exists'];
        header('Location: /project/views/doctor/register.php');
        exit;
    }

    if ($doctorModel->medicalLicenseExists($medical_license_number)) {
        $_SESSION['registration_errors'] = ['Medical license number already exists'];
        header('Location: /project/views/doctor/register.php');
        exit;
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Prepare doctor data for admin review
    $doctorData = [
        'full_name' => $full_name,
        'medical_license_number' => $medical_license_number,
        'license_authority' => $license_authority,
        'specialty' => $specialty,
        'years_experience' => $years_experience,
        'workplace' => $workplace,
        'email' => $email,
        'contact_number' => $contact_number,
        'username' => $username,
        'password_hash' => $password_hash,
        'status' => 'pending' // Default status as per requirements
    ];
    $registrationSuccess = $doctorModel->registerDoctor($doctorData);
    if (!$registrationSuccess) {
        $_SESSION['registration_errors'] = ['Registration failed. Please try again.'];
        header('Location: /project/views/doctor/register.php');
        exit;
    }

    // Cleanup registration data
    unset($_SESSION['doctor_registration_data']);

    // Redirect back to terms page with success parameter to show popup
    header('Location: /project/views/doctor/terms_conditions.php?registration_success=1');
    exit;
}

// Stop execution if this was a terms submission attempt
if (isset($_POST['terms_understood']) || isset($_POST['access_code_acknowledged'])) {
    $_SESSION['registration_errors'] = ['Please accept all terms to proceed.'];
    header('Location: /project/views/doctor/terms_conditions.php');
    exit;
}

// If we get here, it means the form submission didn't match any pattern
// This could happen if someone tries to access the controller directly or with invalid data
error_log('Invalid form submission. POST data: ' . print_r($_POST, true));
$_SESSION['registration_errors'] = ['Invalid form submission. Please start registration again.'];
header('Location: /project/views/doctor/register.php');
exit;