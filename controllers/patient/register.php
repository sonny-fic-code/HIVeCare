<?php
// Include database configuration
require_once '../../config/database.php';

// Include patient model
require_once '../../models/patient/Patient.php';

// Start session with proper configuration
session_start([
    'cookie_lifetime' => 86400,
    'cookie_path' => '/',
    'cookie_secure' => false,
    'cookie_httponly' => true
]);

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /project/views/patient/register.php');
    exit;
}

/* |-------------------------------------------------------------------------- | STEP 2: Submission from Terms & Conditions page |-------------------------------------------------------------------------- | This submission MUST contain the consent checkboxes */
error_log('Controller received POST request. POST data: ' . print_r($_POST, true));
error_log('Session data at start: ' . print_r($_SESSION, true));

if (
isset($_POST['terms_understood']) &&
isset($_POST['access_code_acknowledged']) &&
$_POST['terms_understood'] == '1' &&
$_POST['access_code_acknowledged'] == '1'
) 
{
    error_log('Terms condition matched - proceeding with registration');
    // Debug: Check session data
    error_log('Terms submission received. Session data: ' . print_r($_SESSION, true));
    error_log('POST data: ' . print_r($_POST, true));

    // Ensure session data exists
    if (empty($_SESSION['registration_data'])) {
        error_log('Session data is empty: ' . print_r($_SESSION, true));
        $_SESSION['registration_errors'] = ['Session expired. Please register again.'];
        header('Location: /project/views/patient/register.php');
        exit;
    }
    else {
        error_log('Session data found: ' . print_r($_SESSION['registration_data'], true));
    }

    // Retrieve stored registration data
    $username = $_SESSION['registration_data']['username'];
    $email = $_SESSION['registration_data']['email'];
    $password = $_SESSION['registration_data']['password'];
    $confirm = $_SESSION['registration_data']['confirm_password'];

    // Re-validate (defensive programming)
    $errors = [];

    if (empty($username))
        $errors[] = 'Username is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    if (empty($password) || strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match';
    }

    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        header('Location: /project/views/patient/register.php');
        exit;
    }

    // Database connection
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        $_SESSION['registration_errors'] = ['Database connection failed'];
        header('Location: /project/views/patient/register.php');
        exit;
    }

    $patientModel = new Patient($db);

    // Uniqueness checks
    if ($patientModel->usernameExists($username)) {
        $_SESSION['registration_errors'] = ['Username already exists'];
        header('Location: /project/views/patient/register.php');
        exit;
    }

    if ($patientModel->emailExists($email)) {
        $_SESSION['registration_errors'] = ['Email already exists'];
        header('Location: /project/views/patient/register.php');
        exit;
    }

    // Generate patient code
    $patient_code = 'HIV-PAT-' . strtoupper(bin2hex(random_bytes(3)));

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Prepare data
    $patientData = [
        'patient_code' => $patient_code,
        'username' => $username,
        'password_hash' => $password_hash,
        'email' => $email,
        'status' => 'active'
    ];

    // INSERT
    // Custom registration method usage or fetch back
    if ($patientModel->registerPatient($patientData)) {
        // Registration successful

        // Fetch the new patient to get the ID
        $newPatient = $patientModel->getPatientByUsername($username);

        if ($newPatient) {
            $_SESSION['patient_id'] = $newPatient['patient_id'];
            $_SESSION['patient_code'] = $newPatient['patient_code'];
            $_SESSION['username'] = $newPatient['username'];
            $_SESSION['email'] = $newPatient['email'];
            $_SESSION['user_type'] = 'patient';
            $_SESSION['logged_in'] = true;

            // Cleanup & success
            unset($_SESSION['registration_data']);

            header('Location: /project/views/patient/patient_code.php');
            exit;
        }
        else {
            $_SESSION['registration_errors'] = ['Registration successful but failed to retrieve account details. Please login.'];
            header('Location: /project/index/login.php');
            exit;
        }
    }
    else {
        $_SESSION['registration_errors'] = ['Registration failed. Please try again.'];
        header('Location: /project/views/patient/register.php');
        exit;
    }
}

/* |-------------------------------------------------------------------------- | STEP 1: Initial registration form submission |-------------------------------------------------------------------------- */
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

$errors = [];

if (empty($username))
    $errors[] = 'Username is required';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Valid email is required';
}
if (empty($password) || strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters';
}
if ($password !== $confirm) {
    $errors[] = 'Passwords do not match';
}

if (!empty($errors)) {
    $_SESSION['registration_errors'] = $errors;
    header('Location: /project/views/patient/register.php');
    exit;
}

// Store data temporarily
$_SESSION['registration_data'] = [
    'username' => $username,
    'email' => $email,
    'password' => $password,
    'confirm_password' => $confirm
];

// Debug: Log session data after storing
error_log('Registration data stored in session: ' . print_r($_SESSION['registration_data'], true));

// Go to terms page
header('Location: /project/views/patient/terms_conditions.php');
exit;

// If we get here, it means the form submission didn't match either pattern
// This could happen if someone tries to access the controller directly or with invalid data
error_log('Invalid form submission. POST data: ' . print_r($_POST, true));
$_SESSION['registration_errors'] = ['Invalid form submission. Please start registration again.'];
header('Location: /project/views/patient/register.php');
exit;
