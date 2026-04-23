<?php
// Unified Login Controller
// Handles authentication for all user types and redirects to appropriate dashboards

// Set JSON response header at the very beginning
header('Content-Type: application/json');

// Disable output buffering to prevent any unwanted output
ob_clean();

// Error reporting configuration (log errors but don't display them)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Include database configuration
// Include database configuration
require_once '../config/database.php';

// Start session with proper configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 86400,
        'cookie_path' => '/',
        'cookie_secure' => false,
        'cookie_httponly' => true
    ]);
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

// Get form data
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$userType = isset($_POST['user_type']) ? trim($_POST['user_type']) : '';

// Validate input
$errors = [];

if (empty($username)) {
    $errors[] = 'Username is required';
}

if (empty($password)) {
    $errors[] = 'Password is required';
}

if (empty($userType)) {
    $errors[] = 'User type is required';
}

if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => implode(', ', $errors)
    ]);
    exit;
}

// Database connection
try {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        echo json_encode([
            'success' => false,
            'message' => 'Database connection failed'
        ]);
        exit;
    }

    // Initialize variables
    $user = null;
    $dashboardUrl = '';

    // Route to appropriate login handler based on user type
    switch ($userType) {
        case 'patient':
            $stmt = $db->prepare("SELECT * FROM patients WHERE username = :username");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $dashboardUrl = '../views/patient/index.php';
            break;

        case 'doctor':
            $stmt = $db->prepare("SELECT * FROM doctors WHERE username = :username");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $dashboardUrl = '../views/doctor/index.php';
            break;

        case 'counsellor':
            $stmt = $db->prepare("SELECT * FROM counsellors WHERE username = :username");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $dashboardUrl = '../views/cousellor/index.php';
            break;

        case 'labtech':
            $stmt = $db->prepare("SELECT * FROM lab_technicians WHERE username = :username");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $dashboardUrl = '../views/labtech/index.php';
            break;

        case 'ngoadmin':
            $stmt = $db->prepare("SELECT * FROM ngo_admins WHERE username = :username");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $dashboardUrl = '../views/ngoadmin/index.php';
            break;

        case 'hospitaladmin':
            $stmt = $db->prepare("SELECT * FROM hospital_admins WHERE username = :username");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $dashboardUrl = '../views/hospitaladmin/index.php';
            break;

        case 'systemadmin':
            $stmt = $db->prepare("SELECT * FROM system_admins WHERE username = :username");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $dashboardUrl = '../views/systemadmin/index.php';
            break;

        default:
            echo json_encode([
                'success' => false,
                'message' => 'Invalid user type selected'
            ]);
            exit;
    }

    // Check if user exists
    if (!$user || empty($user)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid username or password'
        ]);
        exit;
    }

    // Verify password (check both possible password field names)
    $passwordHash = isset($user['password_hash']) ? $user['password_hash'] :
        (isset($user['password']) ? $user['password'] : '');

    if (empty($passwordHash)) {
        echo json_encode([
            'success' => false,
            'message' => 'Account configuration error. Please contact support.'
        ]);
        exit;
    }

    if (!password_verify($password, $passwordHash)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid username or password'
        ]);
        exit;
    }

    // Check if account is active
    if (isset($user['status']) && strtolower($user['status']) !== 'active') {
        if (strtolower($user['status']) === 'pending') {
            echo json_encode([
                'success' => false,
                'message' => 'Your account is under review. Please try to login from 2-3 business days.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Your account has been deactivated'
            ]);
        }
        exit;
    }

    // Clear any existing session data
    session_unset();

    // Set up session based on user type
    $_SESSION['user_type'] = $userType;
    switch ($userType) {
        case 'patient':
            $_SESSION['patient_id'] = $user['patient_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['patient_code'] = isset($user['patient_code']) ? $user['patient_code'] : '';
            break;

        case 'doctor':
            $_SESSION['doctor_id'] = $user['doctor_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = isset($user['full_name']) ? $user['full_name'] : '';
            $_SESSION['specialty'] = isset($user['specialty']) ? $user['specialty'] : '';
            $_SESSION['years_experience'] = isset($user['years_experience']) ? $user['years_experience'] : '';
            $_SESSION['workplace'] = isset($user['workplace']) ? $user['workplace'] : '';
            $_SESSION['medical_license_number'] = isset($user['medical_license_number']) ? $user['medical_license_number'] : '';
            $_SESSION['license_authority'] = isset($user['license_authority']) ? $user['license_authority'] : '';
            $_SESSION['contact_number'] = isset($user['contact_number']) ? $user['contact_number'] : '';
            break;

        case 'counsellor':
            $_SESSION['counsellor_id'] = $user['counsellor_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = isset($user['full_name']) ? $user['full_name'] : '';
            $_SESSION['counsellor_registration_number'] = isset($user['counsellor_registration_number']) ? $user['counsellor_registration_number'] : '';
            $_SESSION['certification_authority'] = isset($user['certification_authority']) ? $user['certification_authority'] : '';
            $_SESSION['specialization'] = isset($user['specialization']) ? $user['specialization'] : '';
            $_SESSION['years_experience'] = isset($user['years_experience']) ? $user['years_experience'] : '';
            $_SESSION['workplace'] = isset($user['workplace']) ? $user['workplace'] : '';
            $_SESSION['contact_number'] = isset($user['contact_number']) ? $user['contact_number'] : '';
            break;

        case 'labtech':
            $_SESSION['lab_tech_id'] = $user['lab_tech_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = isset($user['full_name']) ? $user['full_name'] : '';
            $_SESSION['department'] = isset($user['department']) ? $user['department'] : '';
            $_SESSION['years_experience'] = isset($user['years_experience']) ? $user['years_experience'] : '';
            $_SESSION['workplace'] = isset($user['workplace']) ? $user['workplace'] : '';
            $_SESSION['lab_license_number'] = isset($user['lab_license_number']) ? $user['lab_license_number'] : '';
            $_SESSION['license_authority'] = isset($user['license_authority']) ? $user['license_authority'] : '';
            $_SESSION['contact_number'] = isset($user['contact_number']) ? $user['contact_number'] : '';
            break;

        case 'ngoadmin':
            $_SESSION['ngoadmin_id'] = $user['admin_id']; // Use correct DB column name
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = isset($user['full_name']) ? $user['full_name'] : '';
            $_SESSION['employee_id'] = isset($user['employee_id']) ? $user['employee_id'] : '';
            $_SESSION['designation_role'] = isset($user['designation']) ? $user['designation'] : '';
            $_SESSION['years_experience'] = isset($user['years_experience']) ? $user['years_experience'] : '';
            $_SESSION['affiliated_ngo'] = isset($user['ngo_name']) ? $user['ngo_name'] : '';
            $_SESSION['ngo_department'] = isset($user['ngo_department']) ? $user['ngo_department'] : '';
            break;

        case 'hospitaladmin':
            $_SESSION['admin_id'] = $user['admin_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email_address']; // DB: email_address
            $_SESSION['full_name'] = isset($user['full_name']) ? $user['full_name'] : '';
            $_SESSION['employee_id'] = isset($user['employee_id']) ? $user['employee_id'] : '';
            $_SESSION['designation_role'] = isset($user['designation_role']) ? $user['designation_role'] : '';
            $_SESSION['years_experience'] = isset($user['years_experience']) ? $user['years_experience'] : '';
            $_SESSION['affiliated_hospital'] = isset($user['affiliated_hospital']) ? $user['affiliated_hospital'] : '';
            break;

        case 'systemadmin':
            $_SESSION['systemadmin_id'] = $user['systemadmin_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = isset($user['full_name']) ? $user['full_name'] : '';
            $_SESSION['employee_id'] = isset($user['employee_id']) ? $user['employee_id'] : '';
            $_SESSION['designation_role'] = isset($user['designation_role']) ? $user['designation_role'] : '';
            $_SESSION['years_experience'] = isset($user['years_experience']) ? $user['years_experience'] : '';
            $_SESSION['organization'] = isset($user['organization']) ? $user['organization'] : '';
            break;
    }

    // Common session variables
    $_SESSION['user_type'] = $userType;
    $_SESSION['logged_in'] = true;
    $_SESSION['login_time'] = time();

    // Return success response with redirect URL
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'redirect' => $dashboardUrl,
        'user_type' => $userType
    ]);
    exit;

}
catch (Exception $e) {
    // Log the detailed error
    error_log('Login error: ' . $e->getMessage());
    error_log('Stack trace: ' . $e->getTraceAsString());

    // Return generic error to user
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred during login. Please try again.'
    ]);
    exit;
}