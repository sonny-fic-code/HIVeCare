<?php
// Start session to access session data
session_start();
include '../../index/header.php';
?>

<link rel="stylesheet" href="/project/assets/css/auth.css">
<style>
    /* Patient Code Page Styles */
    .patient-code-container {
        width: 100%;
        max-width: 600px;
    }

    .code-header {
        text-align: center;
        margin-top: 32px;
        margin-bottom: 24px;
    }

    .code-title {
        font-family: 'Poppins', sans-serif;
        font-size: 36px;
        font-weight: 600;
        color: #d52424;
        margin-bottom: 24px;
    }

    .code-display-box {
        background: #d52424;
        color: white;
        padding: 24px;
        border-radius: 16px;
        margin-bottom: 24px;
        text-align: center;
        font-family: 'Poppins', sans-serif;
        font-size: 30px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .code-instructions {
        background: #fff5f5;
        border: 2px solid #d52424;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .code-instructions-title {
        font-family: 'Poppins', sans-serif;
        font-size: 18px;
        font-weight: 600;
        color: #d52424;
        margin-bottom: 16px;
    }

    .code-instructions-list {
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        color: #4b5563;
        line-height: 1.8;
    }

    .code-instructions-list ul {
        padding-left: 20px;
        margin-top: 12px;
    }

    .code-instructions-list li {
        color: #d52424;
        margin-bottom: 8px;
        position: relative;
        padding-left: 10px;
    }

    .code-instructions-list li::before {
        content: "•";
        color: #d52424;
        font-weight: bold;
        position: absolute;
        left: 0;
    }

    .dashboard-btn {
        width: 100%;
        padding: 16px;
        background: #d52424;
        color: #ffffff;
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        font-weight: 600;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-top: 16px;
    }

    .dashboard-btn:hover {
        background: #b91c1c;
        box-shadow: 0 12px 25px rgba(213, 36, 36, 0.35);
        transform: translateY(-2px);
    }

    .dashboard-btn-arrow {
        width: 24px;
        height: 24px;
        fill: currentColor;
    }
</style>

<main class="auth-wrapper">
    <div class="auth-bg">
        <div class="patient-code-container">
            <!-- Header -->
            <div class="auth-header">
                <div class="logo-box">
                    <img src="../../assets/img/logo2.jpg" alt="Logo" class="logo-img">
                </div>
                <h2 class="welcome-back">Your Patient Code</h2>
            </div>

            <!-- Patient Code Content -->
            <div class="auth-form">
                <!-- Code Display -->
                <div class="code-display-box">
                    <?php
                    // Check if patient is logged in and has a patient code in session
                    if (isset($_SESSION['patient_code'])) {
                        $patientCode = $_SESSION['patient_code'];
                    } else {
                        // If not in session, try to get from database using username
                        require_once '../../config/database.php';
                        require_once '../../models/patient/Patient.php';

                        $database = new Database();
                        $db = $database->getConnection();

                        if ($db && isset($_SESSION['username'])) {
                            $patientModel = new Patient($db);
                            $patient = $patientModel->getPatientByUsername($_SESSION['username']);

                            if ($patient && isset($patient['patient_code'])) {
                                $patientCode = $patient['patient_code'];
                                $_SESSION['patient_code'] = $patientCode; // Store for future use
                            } else {
                                // Fallback to generating a code if not found
                                $patientCode = 'HIV-PAT-' . strtoupper(bin2hex(random_bytes(3)));
                            }
                        } else {
                            // Fallback to generating a code if database connection fails
                            $patientCode = 'HIV-PAT-' . strtoupper(bin2hex(random_bytes(3)));
                        }
                    }

                    echo $patientCode;
                    ?>
                </div>

                <!-- Instructions -->
                <div class="code-instructions">
                    <h3 class="code-instructions-title">Important Information About Your Access Code</h3>
                    <div class="code-instructions-list">
                        <ul>
                            <li>This is your unique access code for this system.</li>
                            <li>Please write this code down and store it in a safe place before leaving this page.</li>
                            <li>This access code is required to log in to your account in the future.</li>
                            <li>The system uses this code to identify you without collecting personal information.</li>
                            <li>If you lose this code, your account cannot be recovered or restored.</li>
                            <li>For privacy and security reasons, the system does not store a copy of your access code.</li>
                            <li>Do not share this code with anyone.</li>
                        </ul>
                    </div>
                </div>

                <!-- Dashboard Button -->
                <button class="dashboard-btn" onclick="window.location.href='index.php'">
                    Go to My Dashboard
                    <svg class="dashboard-btn-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</main>

<?php include '../../index/footer.php'; ?>