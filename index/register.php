<?php include 'header.php'; ?>

<link rel="stylesheet" href="assets/css/auth.css">

<main class="auth-wrapper">
    <div class="auth-bg">
        <div class="auth-container-register">

            <!-- Header -->
            <div class="auth-header">
                <div class="logo-box">
                    <img src="../assets/img/logo2.jpg" alt="Logo" class="logo-img">
                </div>

                <h2 class="welcome-back">Create Account</h2>
                <p class="signin-sub">Choose your role to register</p>
            </div>

            <!-- Cards Grid -->
            <div class="cards-grid">
                <div class="cards-row">
                    <!-- Patient Card -->
                    <a href="/project/views/patient/register.php" class="auth-card">
                        <div class="flex">
                            <div class="w-12 bg-gradient-to-br rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3>Patient</h3>
                                <p>Access medical services and health information</p>
                            </div>
                            <div class="arrow-container">
                                <svg class="arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    <!-- Doctor Card -->
                    <a href="/project/views/doctor/register.php" class="auth-card">
                        <div class="flex">
                            <div class="w-12 bg-gradient-to-br rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3>Doctor</h3>
                                <p>Provide medical consultations and treatment</p>
                            </div>
                            <div class="arrow-container">
                                <svg class="arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="cards-row">
                    <!-- Counsellor Card -->
                    <a href="/project/views/cousellor/register.php" class="auth-card">
                        <div class="flex">
                            <div class="w-12 bg-gradient-to-br rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3>Counsellor</h3>
                                <p>Provide psychological support and guidance</p>
                            </div>
                            <div class="arrow-container">
                                <svg class="arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    <!-- Lab Technician Card -->
                    <a href="/project/views/labtech/register.php" class="auth-card">
                        <div class="flex">
                            <div class="w-12 bg-gradient-to-br rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3>Lab Technician</h3>
                                <p>Conduct medical tests and analysis</p>
                            </div>
                            <div class="arrow-container">
                                <svg class="arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="cards-row">
                    <!-- NGO Admin Card -->
                    <a href="/project/views/ngoadmin/register.php" class="auth-card">
                        <div class="flex">
                            <div class="w-12 bg-gradient-to-br rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3>NGO Admin</h3>
                                <p>Manage NGO operations and resources</p>
                            </div>
                            <div class="arrow-container">
                                <svg class="arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    <!-- Hospital Admin Card -->
                    <a href="/project/views/hospitaladmin/register.php" class="auth-card">
                        <div class="flex">
                            <div class="w-12 bg-gradient-to-br rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3>Hospital Admin</h3>
                                <p>Manage hospital systems and staff</p>
                            </div>
                            <div class="arrow-container">
                                <svg class="arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Sign in link section -->
                <div class="signin-link-section">
                    <p>Already have an account? <a href="/login">Sign in here</a></p>
                </div>
            </div>

        </div>
    </div>
</main>

<!-- Connect main.js -->
<script src="../assets/js/main.js"></script>

<?php include 'footer.php'; ?>
