<?php include 'header.php'; ?>

<link rel="stylesheet" href="assets/css/auth.css">

<main class="auth-wrapper">
    <div class="auth-bg">
        <div class="auth-container">

            <!-- Header -->
            <div class="auth-header">
                <div class="logo-box">
                    <img src="../assets/img/logo2.jpg" alt="Logo" class="logo-img">
                </div>

                <h2 class="welcome-back">Welcome Back</h2>
                <p class="signin-sub">Sign in to your account</p>
            </div>

            <!-- Form -->
            <form class="auth-form" method="POST" action="#" id="loginForm">

                <!-- User Type Dropdown -->
                <div class="form-group">
                    <label class="form-label">User Type</label>
                    <select class="auth-input" id="userType" name="user_type" required>
                        <option value="">Select your user type</option>
                        <option value="patient">Patient</option>
                        <option value="doctor">Doctor</option>
                        <option value="counsellor">Counsellor</option>
                        <option value="labtech">Lab Technician</option>
                        <option value="ngoadmin">NGO Admin</option>
                        <option value="hospitaladmin">Hospital Admin</option>
                        <option value="systemadmin">System Admin</option>
                    </select>
                </div>

                <!-- Username -->
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text"
                           class="auth-input"
                           name="username"
                           id="username"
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

                    <div class="forgot-wrapper">
                        <a href="/forgot-password" class="forgot-link">Forgot password?</a>
                    </div>
                </div>

                <!-- Sign in -->
                <button type="submit" class="signin-btn">Sign in</button>

                <!-- Register -->
                <div class="register-wrapper">
                    <p>
                        Don't have an account?
                        <a href="/register" class="register-link"><b>Register here</b></a>
                    </p>
                </div>

            </form>
        </div>
    </div>
</main>

<!-- Connect main.js -->
<script src="../assets/js/main.js"></script>

<!-- Password Toggle and Login Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        const eyeToggle = document.getElementById('eyeToggle');
        const loginForm = document.getElementById('loginForm');
        const userTypeSelect = document.getElementById('userType');

        // Password toggle functionality
        if (passwordInput && eyeToggle) {
            // SVGs as strings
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

            // Initially show eye slash (password hidden)
            eyeToggle.innerHTML = eyeSlashSVG;

            eyeToggle.addEventListener('click', function() {
                const isPasswordHidden = passwordInput.type === 'password';

                if (isPasswordHidden) {
                    // Show password - open eye (no slash)
                    passwordInput.type = 'text';
                    eyeToggle.innerHTML = eyeOpenSVG;
                } else {
                    // Hide password - slashed eye
                    passwordInput.type = 'password';
                    eyeToggle.innerHTML = eyeSlashSVG;
                }
            });
        }

        // Dynamic form submission based on user type
        if (loginForm && userTypeSelect) {
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const userType = userTypeSelect.value;
                const username = document.getElementById('username').value;
                const password = document.getElementById('password').value;
                const submitBtn = loginForm.querySelector('.signin-btn');

                if (!userType) {
                    alert('Please select a user type');
                    return;
                }

                if (!username || !password) {
                    alert('Please enter username and password');
                    return;
                }

                // Disable button and show loading state
                submitBtn.disabled = true;
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'Signing in...';

                // Unified controller path for all user types
                const controllerPath = '../controllers/login.php';

                // Debug: Log form submission
                console.log('Submitting form for user type:', userType);
                console.log('Controller path:', controllerPath);
                console.log('Username:', username);

                // Create FormData
                const formData = new FormData();
                formData.append('user_type', userType);
                formData.append('username', username);
                formData.append('password', password);

                // Submit the form to the appropriate controller
                fetch(controllerPath, {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    console.log('Response headers:', response.headers);
                    
                    // Check if response is JSON
                    const contentType = response.headers.get('content-type');
                    if (contentType && contentType.includes('application/json')) {
                        return response.json();
                    } else {
                        // If not JSON, return text
                        return response.text().then(text => {
                            console.log('Response text:', text);
                            // Try to parse as JSON anyway
                            try {
                                return JSON.parse(text);
                            } catch (e) {
                                // If it contains redirect indicators, treat as success
                                if (text.includes('dashboard') || text.includes('Location:')) {
                                    return { success: true, redirect: 'auto-detect' };
                                }
                                throw new Error('Invalid response format');
                            }
                        });
                    }
                })
                .then(data => {
                    console.log('Parsed response:', data);
                    
                    // Re-enable button
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                    
                    if (data.success) {
                        // Handle redirect
                        if (data.redirect && data.redirect !== 'auto-detect') {
                            console.log('Redirecting to:', data.redirect);
                            window.location.href = data.redirect;
                        } else {
                            // Fallback: construct dashboard URL based on user type
                            const dashboardMap = {
                                'patient': '../views/patient/index.php',
                                'doctor': '../views/doctor/index.php',
                                'counsellor': '../views/cousellor/index.php',
                                'labtech': '../views/labtech/index.php',
                                'ngoadmin': '../views/ngoadmin/index.php',
                                'hospitaladmin': '../views/hospitaladmin/index.php',
                                'systemadmin': '../views/systemadmin/index.php'
                            };
                            
                            const dashboardUrl = dashboardMap[userType] || '../views/index.php';
                            console.log('Redirecting to fallback dashboard:', dashboardUrl);
                            window.location.href = dashboardUrl;
                        }
                    } else {
                        alert(data.message || 'Login failed. Please check your credentials.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    
                    // Re-enable button
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                    
                    alert('An error occurred during login. Please try again.\nError: ' + error.message);
                });
            });
        }
    });
</script>

<?php include 'footer.php'; ?>