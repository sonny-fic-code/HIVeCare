<?php include '../../index/header.php'; ?>

<link rel="stylesheet" href="../../assets/css/auth.css">

<main class="auth-wrapper">
    <div class="auth-bg">
        <div class="auth-container">

            <!-- Header -->
            <div class="auth-header">
                <!-- Back to account type button -->
                <div class="back-button-container">
                    <a href="register.php" class="trusted-badge">

                        <span class="badge-text"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 8px;">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>Back to registration</span>
                    </a>
                </div>
                <div class="logo-box">
                    <img src="../../assets/img/logo2.jpg" alt="Logo" class="logo-img">
                </div>

                <h2 class="welcome-back" style="white-space: nowrap;">Create Hospital Admin Account</h2>
                <p class="signin-sub">Register to manage hospital operations</p>
            </div>

            <!-- Form -->
            <form class="auth-form doctor-form" method="POST" action="../../controllers/hospitaladmin/register.php" id="registrationForm">
                <!-- Contact Information Section -->
                <div class="form-section">
                    <h3 class="section-title">Contact Information</h3>

                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email"
                               class="auth-input"
                               name="email_address"
                               placeholder="Enter your email address"
                               required>
                    </div>

                    <!-- Contact Number -->
                    <div class="form-group">
                        <label class="form-label">Contact Number</label>
                        <input type="tel"
                               class="auth-input"
                               name="contact_number"
                               placeholder="Enter your contact number">
                    </div>

                    <!-- Hospital Address -->
                    <div class="form-group">
                        <label class="form-label">Hospital Address</label>
                        <input type="text"
                               class="auth-input"
                               name="hospital_address"
                               placeholder="Enter your hospital address">
                    </div>

                    <!-- Official Hospital Email -->
                    <div class="form-group">
                        <label class="form-label">Official Hospital Email</label>
                        <input type="email"
                               class="auth-input"
                               name="official_hospital_email"
                               placeholder="Enter official hospital email">
                    </div>
                </div>

                <!-- Account Credentials Section -->
                <div class="form-section">
                    <h3 class="section-title">Account Credentials</h3>

                    <!-- Username -->
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text"
                               class="auth-input"
                               name="username"
                               placeholder="Enter your username"
                               required>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label">Password</label>

                        <div class="password-wrapper">
                            <input type="password"
                                   id="password"
                                   class="auth-input password-input"
                                   name="password"
                                   placeholder="Enter your password"
                                   required>

                            <button type="button"
                                    class="password-toggle"
                                    id="eyeToggle">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                     class="h-5 w-5 text-gray-400" id="eyeIcon">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <line x1="2" y1="2" x2="22" y2="22" id="eyeSlash"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>

                        <div class="password-wrapper">
                            <input type="password"
                                   id="confirm_password"
                                   class="auth-input password-input"
                                   name="confirm_password"
                                   placeholder="Confirm your password"
                                   required>

                            <button type="button"
                                    class="password-toggle"
                                    id="eyeToggleConfirm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                     class="h-5 w-5 text-gray-400" id="eyeIconConfirm">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <line x1="2" y1="2" x2="22" y2="22" id="eyeSlashConfirm"></line>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Register Button -->
                <button type="submit" class="signin-btn">
                    Register as Hospital Admin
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
                    <path d="M2 12s3-7 10-7 10 7-10 7-3 7-10 7-10-7-10-7Z"></path>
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