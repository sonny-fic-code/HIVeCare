<?php include '../../index/header.php'; ?>

<link rel="stylesheet" href="../../assets/css/auth.css">

<main class="auth-wrapper">
    <div class="auth-bg">
        <div class="auth-container" style="max-width: none;">

            <!-- Header -->
            <div class="auth-header" style="max-width: none;">
                <!-- Back to account type button -->
                <div class="back-button-container">
                    <a href="../../index/register.php" class="trusted-badge">

                        <span class="badge-text"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 8px;">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>Back to account type</span>
                    </a>
                </div>
                <div class="logo-box">
                    <img src="../../assets/img/logo2.jpg" alt="Logo" class="logo-img">
                </div>

                <h2 class="welcome-back" style="white-space: nowrap;">Create Hospital Admin Account</h2>
                <p class="signin-sub">Register to manage hospital operations</p>
            </div>

            <!-- Form -->
            <form class="auth-form doctor-form" method="POST" action="../../controllers/hospitaladmin/register.php" id="registrationForm" style="max-width: 420px; margin-left: auto; margin-right: auto;">
                <!-- Personal & Professional Information Section -->
                <div class="form-section">
                    <h3 class="section-title">Personal & Professional Information</h3>

                    <!-- Full Name -->
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text"
                               class="auth-input"
                               name="full_name"
                               placeholder="Enter your full name"
                               required>
                    </div>

                    <!-- Employee / Admin ID -->
                    <div class="form-group">
                        <label class="form-label">Employee / Admin ID</label>
                        <input type="text"
                               class="auth-input"
                               name="employee_id"
                               placeholder="Enter your employee/admin ID"
                               required>
                    </div>

                    <!-- Designation / Role -->
                    <div class="form-group">
                        <label class="form-label">Designation / Role</label>
                        <input type="text"
                               class="auth-input"
                               name="designation_role"
                               placeholder="Enter your designation/role"
                               required>
                    </div>

                    <!-- Years of Experience -->
                    <div class="form-group">
                        <label class="form-label">Years of Experience</label>
                        <input type="number"
                               class="auth-input"
                               name="years_experience"
                               placeholder="Enter years of experience"
                               min="0"
                               max="60">
                    </div>

                     <!-- Affiliated Hospital -->
                     <div class="form-group">
                         <label class="form-label">Affiliated Hospital</label>
                         <input type="text"
                                class="auth-input"
                                name="affiliated_hospital"
                                placeholder="Enter your affiliated hospital"
                                required>
                     </div>
                 </div>

                <!-- Proceed Button -->
                <button type="submit" class="signin-btn">
                    Proceed
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-left: 8px;">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>

                <!-- Already have an account link -->
                <div class="register-wrapper">
                    <p>
                        Already have an account?
                        <a href="../../index/login.php" class="register-link"><b>Sign in here</b></a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</main>

<!-- Password Toggle Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Password toggle for main password field
        const passwordInput = document.getElementById('password');
        const eyeToggle = document.getElementById('eyeToggle');

        if (passwordInput && eyeToggle) {
            const eyeOpenSVG = `
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="h-5 w-5 text-gray-400">
                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            `;

            const eyeSlashSVG = `
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="h-5 w-5 text-gray-400">
                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                    <line x1="2" y1="2" x2="22" y2="22"></line>
                </svg>
            `;

            eyeToggle.innerHTML = eyeSlashSVG;

            eyeToggle.addEventListener('click', function() {
                const isPasswordHidden = passwordInput.type === 'password';

                if (isPasswordHidden) {
                    passwordInput.type = 'text';
                    eyeToggle.innerHTML = eyeOpenSVG;
                } else {
                    passwordInput.type = 'password';
                    eyeToggle.innerHTML = eyeSlashSVG;
                }
            });
        }

        // Password toggle for confirm password field
        const confirmPasswordInput = document.getElementById('confirm_password');
        const eyeToggleConfirm = document.getElementById('eyeToggleConfirm');

        if (confirmPasswordInput && eyeToggleConfirm) {
            const eyeOpenSVG = `
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="h-5 w-5 text-gray-400">
                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            `;

            const eyeSlashSVG = `
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="h-5 w-5 text-gray-400">
                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                    <line x1="2" y1="2" x2="22" y2="22"></line>
                </svg>
            `;

            eyeToggleConfirm.innerHTML = eyeSlashSVG;

            eyeToggleConfirm.addEventListener('click', function() {
                const isPasswordHidden = confirmPasswordInput.type === 'password';

                if (isPasswordHidden) {
                    confirmPasswordInput.type = 'text';
                    eyeToggleConfirm.innerHTML = eyeOpenSVG;
                } else {
                    confirmPasswordInput.type = 'password';
                    eyeToggleConfirm.innerHTML = eyeSlashSVG;
                }
            });
        }
    });
</script>

<?php include '../../index/footer.php'; ?>