<?php
// Test script to verify the complete registration flow including auto-login
require_once 'config/database.php';
require_once 'models/doctor/Doctor.php';

// Start session
session_start([
    'cookie_lifetime' => 86400,
    'cookie_path' => '/',
    'cookie_secure' => false,
    'cookie_httponly' => true
]);

echo "Testing Complete Registration Flow with Auto-Login...<br><br>";

// Clear any existing session data
unset($_SESSION['doctor_registration_data']);
unset($_SESSION['registration_errors']);
unset($_SESSION['registration_success']);

// Test database connection
try {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        die("Database connection failed.");
    }

    echo "✅ Database connection successful.<br><br>";

} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

// Simulate the complete registration process
echo "=== Simulating Complete Registration Process ===<br><br>";

// Step 1: Simulate session data that would be stored after Steps 1 and 2
$_SESSION['doctor_registration_data'] = [
    'full_name' => 'Dr. Auto Login Test',
    'medical_license_number' => 'AUTO' . time(),
    'license_authority' => 'Medical Board',
    'specialty' => 'Cardiology',
    'years_experience' => 12,
    'workplace' => 'General Hospital',
    'email' => 'auto' . time() . '@test.com',
    'contact_number' => '5559876543',
    'username' => 'autologin' . time(),
    'password' => 'SecurePassword123!',
    'confirm_password' => 'SecurePassword123!'
];

echo "Session data set up for registration:<br><pre>";
print_r($_SESSION['doctor_registration_data']);
echo "</pre><br>";

// Step 2: Simulate Step 3 (Terms submission) - this should trigger registration and auto-login
$_POST = [
    'terms_understood' => '1',
    'access_code_acknowledged' => '1'
];
$_SERVER['REQUEST_METHOD'] = 'POST';

echo "Simulating terms submission (Step 3)...<br>";

// Include the controller to process the registration
ob_start();
include 'controllers/doctor/register.php';
$output = ob_get_clean();

echo "Registration processed.<br><br>";

// Check if registration was successful and auto-login worked
echo "=== Checking Results ===<br><br>";

if (isset($_SESSION['registration_success'])) {
    echo "✅ SUCCESS: " . $_SESSION['registration_success'] . "<br><br>";
} else {
    echo "❌ Registration failed.<br><br>";
    if (isset($_SESSION['registration_errors'])) {
        echo "Errors: " . implode(', ', $_SESSION['registration_errors']) . "<br><br>";
    }
    exit;
}

// Check if auto-login worked
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    echo "✅ Auto-login successful! Doctor is now logged in.<br><br>";

    echo "Session data after auto-login:<br><pre>";
    echo "Username: " . ($_SESSION['username'] ?? 'Not set') . "<br>";
    echo "Email: " . ($_SESSION['email'] ?? 'Not set') . "<br>";
    echo "Full Name: " . ($_SESSION['full_name'] ?? 'Not set') . "<br>";
    echo "Specialty: " . ($_SESSION['specialty'] ?? 'Not set') . "<br>";
    echo "Years of Experience: " . ($_SESSION['years_experience'] ?? 'Not set') . "<br>";
    echo "Workplace: " . ($_SESSION['workplace'] ?? 'Not set') . "<br>";
    echo "</pre><br>";

    // Verify the doctor was actually created in the database
    try {
        $doctorModel = new Doctor($db);
        $doctor = $doctorModel->getDoctorByUsername($_SESSION['username']);

        if ($doctor) {
            echo "✅ Doctor record verified in database:<br><pre>";
            echo "Doctor ID: " . $doctor['doctor_id'] . "<br>";
            echo "Username: " . $doctor['username'] . "<br>";
            echo "Email: " . $doctor['email'] . "<br>";
            echo "Status: " . $doctor['status'] . "<br>";
            echo "</pre><br>";
