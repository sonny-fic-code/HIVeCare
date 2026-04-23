<?php include '../../index/header.php'; ?>

<link rel="stylesheet" href="../../assets/css/auth.css">

<main class="auth-wrapper">
    <div class="auth-bg">
        <div class="auth-container" style="max-width: none;">
            <!-- Header -->
            <div class="auth-header" style="max-width: none;">
                <!-- Back to account type button -->
                <div class="back-button-container">
                    <a href="/project/index/register.php" class="trusted-badge">

                        <span class="badge-text"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 8px;">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>Back to account type</span>
                    </a>
                </div>
                <div class="logo-box">
                    <img src="../../assets/img/logo2.jpg" alt="Logo" class="logo-img">
                </div>

                <h2 class="welcome-back" style="white-space: nowrap;">Create Counsellor Account</h2>
                <p class="signin-sub">Register to provide counselling services</p>
            </div>

            <!-- Form -->
            <form class="auth-form doctor-form" method="POST" action="../../controllers/cousellor/register.php" id="registrationForm" style="max-width: 420px; margin-left: auto; margin-right: auto;">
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

                    <!-- Counsellor Registration Number -->
                    <div class="form-group">
                        <label class="form-label">Counsellor Registration Number</label>
                        <input type="text"
                               class="auth-input"
                               name="counsellor_registration_number"
                               placeholder="Enter your counsellor registration number"
                               required>
                    </div>

                    <!-- Registration / Certification Authority -->
                    <div class="form-group">
                        <label class="form-label">Registration / Certification Authority</label>
                        <input type="text"
                               class="auth-input"
                               name="certification_authority"
                               placeholder="Enter the certification authority"
                               required>
                    </div>

                    <!-- Area of Specialization -->
                    <div class="form-group">
                        <label class="form-label">Area of Specialization</label>
                        <select class="auth-input"
                                name="specialization"
                                required>
                            <option value="">Select your specialization</option>
                            <option value="HIV/AIDS Counselling">HIV/AIDS Counselling</option>
                            <option value="Mental Health Counselling">Mental Health Counselling</option>
                            <option value="Emotional Support">Emotional Support</option>
                            <option value="Psychological Therapy">Psychological Therapy</option>
                            <option value="Crisis Intervention">Crisis Intervention</option>
                            <option value="Family Counselling">Family Counselling</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <!-- Years of Counselling Experience -->
                    <div class="form-group">
                        <label class="form-label">Years of Counselling Experience</label>
                        <input type="number"
                               class="auth-input"
                               name="years_experience"
                               placeholder="Enter years of experience"
                               min="0"
                               max="60">
                    </div>

                    <!-- Current Workplace / Affiliated Organization -->
                    <div class="form-group">
                        <label class="form-label">Current Workplace / Affiliated Organization</label>
                        <select class="auth-input"
                                name="workplace"
                                required>
                            <option value="">Select your current workplace</option>
                            <option value="National Hospital of Sri Lanka (STD Clinic)">National Hospital of Sri Lanka (STD Clinic)</option>
                            <option value="Colombo South Teaching Hospital (Kalubowila STD Clinic)">Colombo South Teaching Hospital (Kalubowila STD Clinic)</option>
                            <option value="Infectious Disease Hospital (IDH)">Infectious Disease Hospital (IDH)</option>
                            <option value="Teaching Hospital Ragama (STD Clinic)">Teaching Hospital Ragama (STD Clinic)</option>
                            <option value="District General Hospital Negombo (STD Clinic)">District General Hospital Negombo (STD Clinic)</option>
                            <option value="Teaching Hospital Kandy (STD Clinic)">Teaching Hospital Kandy (STD Clinic)</option>
                            <option value="Teaching Hospital Karapitiya (STD Clinic)">Teaching Hospital Karapitiya (STD Clinic)</option>
                            <option value="Teaching Hospital Jaffna (STD Clinic)">Teaching Hospital Jaffna (STD Clinic)</option>
                            <option value="General Hospital Anuradhapura (STD Clinic)">General Hospital Anuradhapura (STD Clinic)</option>
                            <option value="General Hospital Kurunegala (STD Clinic)">General Hospital Kurunegala (STD Clinic)</option>
                            <option value="Teaching Hospital Batticaloa (STD Clinic)">Teaching Hospital Batticaloa (STD Clinic)</option>
                            <option value="Teaching Hospital Ratnapura (STD Clinic)">Teaching Hospital Ratnapura (STD Clinic)</option>
                            <option value="General Hospital Badulla (STD Clinic)">General Hospital Badulla (STD Clinic)</option>
                            <option value="General Hospital Polonnaruwa (STD Clinic)">General Hospital Polonnaruwa (STD Clinic)</option>
                            <option value="Base Hospital Hambantota (STD Clinic)">Base Hospital Hambantota (STD Clinic)</option>
                            <option value="National STD/AIDS Control Programme">National STD/AIDS Control Programme</option>
                        </select>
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
                        <a href="/project/index/login.php" class="register-link"><b>Sign in here</b></a>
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