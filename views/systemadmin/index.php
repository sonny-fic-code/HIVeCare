<?php
// Start session
session_start();

// TEMPORARY: Bypass authentication for testing
// Check if user is logged in and is system admin
// if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
//     header('Location: /index/login.php');
//     exit;
// }

// Mock session data for testing
if (!isset($_SESSION['username'])) {
    $_SESSION['username'] = 'admin';
    $_SESSION['user_type'] = 'systemadmin';
    $_SESSION['email'] = 'admin@healthsystem.com';
    $_SESSION['employee_id'] = 'SYS001';
    $_SESSION['designation_role'] = 'System Administrator';
    $_SESSION['years_experience'] = 5;
}

// Include header
include 'header.php';
?>

<!-- Main Dashboard Content -->
<div class="flex min-h-screen">
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <main class="main-content flex-1 transition-all duration-300 ease-in-out min-h-[calc(100vh-4rem)] w-full lg:ml-72">
        <div class="max-w-7xl mx-auto">
            <div class="relative p-4 sm:p-6 lg:p-8 min-h-[calc(100vh-4rem)]">
                <div class="w-full space-y-6">
                <div class="w-full space-y-6">

                    <!-- Welcome Section -->
                    <div class="bg-brand-red rounded-2xl p-6 sm:p-8 text-white shadow-xl">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-6">
                            <div class="flex items-center gap-6">
                                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-white/20 backdrop-blur-sm flex items-center justify-center ring-4 ring-white/30">
                                    <img src="/project/assets/img/person.jpg" alt="Admin Profile" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <h1 class="text-2xl sm:text-4xl font-bold mb-2">Welcome, <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Admin'; ?>! 👋</h1>
                                    <p class="text-lg opacity-90 mb-1">System Administrator Dashboard</p>
                                    <p class="text-sm opacity-75">Oversee all healthcare operations and system management</p>
                                </div>
                            </div>
                            <div class="text-center sm:text-right">
                                <div class="text-3xl font-bold"><?php echo date('M j, Y'); ?></div>
                                <div class="text-sm opacity-75"><?php echo date('l'); ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Key Metrics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                        <!-- Total Patients -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Total Patients</p>
                                    <p class="text-2xl font-bold text-gray-900 patients-count">0</p>
                                    <p class="text-xs text-gray-500 mt-1">Registered users</p>
                                </div>
                                <div class="w-12 h-12 bg-brand-red/10 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Healthcare Personnel -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Healthcare Personnel</p>
                                    <p class="text-2xl font-bold text-gray-900 healthcare-personnel-count">0</p>
                                    <p class="text-xs text-gray-500 mt-1">Doctors, Counsellors & Lab Techs</p>
                                </div>
                                <div class="w-12 h-12 bg-brand-gold/10 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-gold-dark">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- System Administrators -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Administrators</p>
                                    <p class="text-2xl font-bold text-gray-900 administrators-count">0</p>
                                    <p class="text-xs text-gray-500 mt-1">NGO, Hospital & System Admins</p>
                                </div>
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600">
                                        <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Active Activities -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Active Activities</p>
                                    <p class="text-2xl font-bold text-gray-900 active-activities-count">0</p>
                                    <p class="text-xs text-gray-500 mt-1">Test Results & Appointments</p>
                                </div>
                                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-yellow-600">
                                        <path d="M12 2v6"></path>
                                        <path d="M12 8v2"></path>
                                        <circle cx="12" cy="14" r="8"></circle>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Section -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                        <!-- User Distribution Chart -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-900">User Distribution</h3>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 6v6l4 2"></path>
                                </svg>
                            </div>
                            <div class="h-64">
                                <canvas id="userChart"></canvas>
                            </div>
                        </div>

                        <!-- Activity Overview Chart -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-900">System Activities</h3>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400">
                                    <path d="M3 3v18h18"></path>
                                    <path d="M18 9V3"></path>
                                    <path d="M13 9V3"></path>
                                    <path d="M8 9V3"></path>
                                </svg>
                            </div>
                            <div class="h-64">
                                <canvas id="activityChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- System Information Card -->
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red">
                                    <path d="M3 21h18"></path>
                                    <path d="M5 21V7l8-4v18"></path>
                                    <path d="M19 21V11l-6-4"></path>
                                    <circle cx="12" cy="9" r="2"></circle>
                                </svg>
                                System Information
                            </h3>
                            <span class="px-3 py-1 bg-brand-red/10 text-brand-red text-sm font-medium rounded-full">
                                Active
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Administrator</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Not specified'; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Email</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'Not specified'; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Employee ID</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['employee_id']) ? htmlspecialchars($_SESSION['employee_id']) : 'Not specified'; ?></p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Designation</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['designation_role']) ? htmlspecialchars($_SESSION['designation_role']) : 'System Administrator'; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Experience</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['years_experience']) ? htmlspecialchars($_SESSION['years_experience']) . ' years' : '5 years'; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">System Version</p>
                                    <p class="text-lg font-semibold text-gray-900">v2.1.0</p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="bg-brand-red/5 border border-brand-red/10 rounded-lg p-4">
                                    <p class="text-sm font-medium text-gray-600 mb-2">System Stats</p>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Total Users:</span>
                                            <span class="text-sm font-semibold text-brand-red total-users-count">0</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Active Events:</span>
                                            <span class="text-sm font-semibold text-brand-red active-events-count">0</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">System Uptime:</span>
                                            <span class="text-sm font-semibold text-brand-red">99.9%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Events Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Upcoming Events</h2>
                <a href="event_management.php" class="text-sm text-brand-red hover:text-red-700 font-medium">
                    View all &rarr;
                </a>
            </div>
            <div id="upcoming-events-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Events will be loaded dynamically via JavaScript -->
                <div class="col-span-full flex items-center justify-center p-8">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-brand-red"></div>
                    <span class="ml-2 text-gray-600">Loading events...</span>
                </div>
            </div>
        </div>

        <!-- Additional Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-4">
            <!-- Counsellors -->
            <div class="bg-white rounded-lg shadow-card p-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-indigo-600">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Counsellors</p>
                        <p class="text-2xl font-bold text-gray-900 counsellors-count">0</p>
                    </div>
                </div>
            </div>

            <!-- Hospital Admins -->
            <div class="bg-white rounded-lg shadow-card p-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-600">
                            <path d="M3 7V5c0-1.1.9-2 2-2h2l2 2h4l2-2h2c1.1 0 2 .9 2 2v2H3z"/>
                            <path d="M21 9v12c0 1.1-.9 2-2 2H5c-1.1 0-2-.9-2-2V9h18z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Hospital Admins</p>
                        <p class="text-2xl font-bold text-gray-900 hospital-admins-count">0</p>
                    </div>
                </div>
            </div>

            <!-- System Admins -->
            <div class="bg-white rounded-lg shadow-card p-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-yellow-600">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">System Admins</p>
                        <p class="text-2xl font-bold text-gray-900 system-admins-count">0</p>
                    </div>
                </div>
            </div>

            <!-- Confirmed Appointments -->
            <div class="bg-white rounded-lg shadow-card p-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-pink-600">
                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect>
                            <line x1="16" x2="16" y1="2" y2="6"></line>
                            <line x1="8" x2="8" y1="2" y2="6"></line>
                            <line x1="3" x2="21" y1="10" y2="10"></line>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Confirmed Appointments</p>
                        <p class="text-2xl font-bold text-gray-900 confirmed-appointments-count">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-card p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="account_management.php" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-brand-red hover:bg-red-50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span class="text-sm font-medium">Manage Accounts</span>
                </a>

                <a href="personnel_management.php" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-brand-red hover:bg-red-50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span class="text-sm font-medium">Manage Personnel</span>
                </a>

                <a href="event_management.php" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-brand-red hover:bg-red-50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect>
                        <line x1="16" x2="16" y1="2" y2="6"></line>
                        <line x1="8" x2="8" y1="2" y2="6"></line>
                        <line x1="3" x2="21" y1="10" y2="10"></line>
                    </svg>
                    <span class="text-sm font-medium">Manage Events</span>
                </a>

                <a href="content_management.php" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-brand-red hover:bg-red-50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                        <polyline points="14,2 14,8 20,8"></polyline>
                    </svg>
                    <span class="text-sm font-medium">Manage Content</span>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function number_format(num) {
return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}
    const userLabels = ['Patients', 'Doctors', 'Counsellors', 'Lab Technicians', 'NGO Admins', 'Hospital Admins', 'System Admins'];
    let userData = [25, 8, 5, 3, 2, 2, 1]; // Initial mock data
    const chartColors = [
        'rgba(220, 38, 38, 0.8)',   // Red
        'rgba(185, 28, 28, 0.8)',   // Darker red
        'rgba(153, 27, 27, 0.8)',   // Even darker
        'rgba(127, 29, 29, 0.8)',   // Dark red
        'rgba(239, 68, 68, 0.8)',   // Light red
        'rgba(248, 113, 113, 0.8)', // Lighter red
        'rgba(252, 165, 165, 0.8)'  // Lightest red
    ];
    const chartBorderColors = [
        'rgb(220, 38, 38)',
        'rgb(185, 28, 28)',
        'rgb(153, 27, 27)',
        'rgb(127, 29, 29)',
        'rgb(239, 68, 68)',
        'rgb(248, 113, 113)',
        'rgb(252, 165, 165)'
    ];
</script>

<script>
// Sidebar toggle functionality
function toggleSidebar() {
    const sidebar = document.querySelector('aside');
    const mainContent = document.querySelector('.main-content');
    const toggleIcon = document.getElementById('sidebar-toggle-icon');

    if (sidebar.classList.contains('w-72')) {
        sidebar.classList.remove('w-72');
        sidebar.classList.add('w-20');
        mainContent.classList.remove('ml-72');
        mainContent.classList.add('ml-20');
        toggleIcon.style.transform = 'rotate(180deg)';
    } else {
        sidebar.classList.remove('w-20');
        sidebar.classList.add('w-72');
        mainContent.classList.remove('ml-20');
        mainContent.classList.add('ml-72');
        toggleIcon.style.transform = 'rotate(0deg)';
    }
}

// Notification system
function showNotification(message, type = 'info') {
    const container = document.getElementById('notification-container');

    const notification = document.createElement('div');
    notification.className = `notification ${type} show`;
    notification.textContent = message;

    container.appendChild(notification);

    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            container.removeChild(notification);
        }, 300);
    }, 5000);
}

// Dropdown toggle functionality
function toggleDropdown() {
    const dropdown = document.getElementById('dropdown-menu');
    const arrow = document.getElementById('dropdown-arrow');

    if (dropdown.classList.contains('opacity-0')) {
        dropdown.classList.remove('opacity-0', 'invisible');
        dropdown.classList.add('opacity-100', 'visible');
        arrow.style.transform = 'rotate(180deg)';
    } else {
        dropdown.classList.remove('opacity-100', 'visible');
        dropdown.classList.add('opacity-0', 'invisible');
        arrow.style.transform = 'rotate(0deg)';
    }
}

// Notification dropdown toggle
function toggleNotificationDropdown() {
    const dropdown = document.getElementById('notification-dropdown');
    if (dropdown.classList.contains('opacity-0')) {
        dropdown.classList.remove('opacity-0', 'invisible');
        dropdown.classList.add('opacity-100', 'visible');
    } else {
        dropdown.classList.remove('opacity-100', 'visible');
        dropdown.classList.add('opacity-0', 'invisible');
    }
}

// Close notification dropdown when clicking outside
document.addEventListener('click', function(event) {
    const notifDropdown = document.getElementById('notification-dropdown');
    const notifButton = event.target.closest('button[onclick="toggleNotificationDropdown()"]');

    if (!notifButton && notifDropdown && !notifDropdown.contains(event.target)) {
        notifDropdown.classList.remove('opacity-100', 'visible');
        notifDropdown.classList.add('opacity-0', 'invisible');
    }
});

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('dropdown-menu');
    const button = event.target.closest('button');

    if (!button || !button.onclick || typeof button.onclick !== 'function' || button.onclick.toString().indexOf('toggleDropdown') === -1) {
        if (dropdown && !dropdown.contains(event.target)) {
            dropdown.classList.remove('opacity-100', 'visible');
            dropdown.classList.add('opacity-0', 'invisible');
            const arrow = document.getElementById('dropdown-arrow');
            if (arrow) arrow.style.transform = 'rotate(0deg)';
        }
    }
});

// Global chart variables
let userChart, activityChart;

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Add any initialization code here
    console.log('System Admin Dashboard loaded');

    // Initialize User Distribution Chart
    try {
        const userCtx = document.getElementById('userChart').getContext('2d');
        userChart = new Chart(userCtx, {
            type: 'pie',
            data: {
                labels: userLabels,
                datasets: [{
                    data: userData,
                    backgroundColor: chartColors,
                    borderColor: chartBorderColors,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { size: 12 }, padding: 10 }
                    },
                    tooltip: {
                        enabled: true,
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    } catch (e) {
        console.error('Failed to initialize user chart:', e);
    }

    // Initialize Activity Chart
    try {
        const activityCtx = document.getElementById('activityChart').getContext('2d');
        activityChart = new Chart(activityCtx, {
            type: 'bar',
            data: {
                labels: ['Test Results', 'Appointments'],
                datasets: [{
                    label: 'Count',
                    data: [45, 12], // Initial mock data
                    backgroundColor: ['rgba(220, 38, 38, 0.8)', 'rgba(239, 68, 68, 0.8)'],
                    borderColor: ['rgb(220, 38, 38)', 'rgb(239, 68, 68)'],
                    borderWidth: 2,
                    borderRadius: 4,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        enabled: true,
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff'
                    }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { font: { size: 12 } } },
                    x: { ticks: { font: { size: 12 } } }
                }
            }
        });
    } catch (e) {
        console.error('Failed to initialize activity chart:', e);
    }

    // Load dashboard data
    loadDashboardData();
});

// Function to load dashboard data via AJAX
function loadDashboardData() {
    fetch('/project/controllers/systemadmin/dashboard.php?action=get_dashboard_data', {
        method: 'GET',
        credentials: 'same-origin'  // Include session cookies
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateDashboard(data.data);
            } else {
                console.error('Failed to load dashboard data:', data.message);
                showNotification('Failed to load dashboard data: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error loading dashboard data:', error);
            showNotification('Error loading dashboard data', 'error');
        });
}

// Function to update dashboard with fetched data
function updateDashboard(data) {
    // Update user counts
    document.querySelector('.patients-count').textContent = number_format(data.userCounts.patients);
    document.querySelector('.healthcare-personnel-count').textContent = number_format(
        data.userCounts.doctors + data.userCounts.counsellors + data.userCounts.lab_technicians
    );
    document.querySelector('.administrators-count').textContent = number_format(
        data.userCounts.ngo_admins + data.userCounts.hospital_admins + data.userCounts.system_admins
    );
    document.querySelector('.active-activities-count').textContent = number_format(
        data.testResultsCount + data.appointmentsCount
    );

    // Update additional stats
    document.querySelector('.counsellors-count').textContent = number_format(data.userCounts.counsellors);
    document.querySelector('.hospital-admins-count').textContent = number_format(data.userCounts.hospital_admins);
    document.querySelector('.system-admins-count').textContent = number_format(data.userCounts.system_admins);
    document.querySelector('.confirmed-appointments-count').textContent = number_format(data.appointmentsCount);
    document.querySelector('.total-users-count').textContent = number_format(
        Object.values(data.userCounts).reduce((a, b) => a + b, 0)
    );
    document.querySelector('.active-events-count').textContent = number_format(data.upcomingEvents.length);

    // Update charts
    if (userChart) {
        userChart.data.datasets[0].data = [
            data.userCounts.patients,
            data.userCounts.doctors,
            data.userCounts.counsellors,
            data.userCounts.lab_technicians,
            data.userCounts.ngo_admins,
            data.userCounts.hospital_admins,
            data.userCounts.system_admins
        ];
        userChart.update();
    }

    if (activityChart) {
        activityChart.data.datasets[0].data = [data.testResultsCount, data.appointmentsCount];
        activityChart.update();
    }

    // Update upcoming events
    updateUpcomingEvents(data.upcomingEvents);
}

// Function to update upcoming events section
function updateUpcomingEvents(events) {
    const eventsContainer = document.getElementById('upcoming-events-container');

    if (!events || events.length === 0) {
        const noEventsHtml = `
            <div class="col-span-full bg-white rounded-lg shadow-card p-8 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-gray-500">No upcoming events scheduled.</p>
                <a href="event_management.php" class="inline-block mt-2 text-sm text-brand-red hover:underline">Create your first event</a>
            </div>
        `;
        eventsContainer.innerHTML = noEventsHtml;
        return;
    }

    let eventsHtml = '';
    events.forEach(event => {
        eventsHtml += `
            <div class="bg-white rounded-lg shadow-card overflow-hidden card-hover transition-all duration-300">
                <!-- Event Image -->
                <div class="h-40 bg-gray-100 relative overflow-hidden">
                    ${event.event_image ? `
                        <img src="${event.event_image}" alt="${event.event_name}"
                             class="w-full h-full object-cover">
                    ` : `
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-brand-red/10 to-brand-red-light/10">
                            <svg class="w-16 h-16 text-brand-red/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    `}
                    <div class="absolute top-2 right-2">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full ${event.event_type === 'Physical' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800'}">
                            ${event.event_type}
                        </span>
                    </div>
                </div>

                <!-- Event Details -->
                <div class="p-4">
                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-1">
                        ${event.event_name}
                    </h3>

                    <div class="space-y-2 text-sm text-gray-600">
                        <!-- Description -->
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 mt-0.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                            <p class="line-clamp-2">${event.description}</p>
                        </div>

                        <!-- Date -->
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>${new Date(event.event_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</span>
                        </div>

                        <!-- Time -->
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>${new Date('1970-01-01T' + event.event_time).toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true })}</span>
                        </div>

                        <!-- Venue -->
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 mt-0.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="line-clamp-1">${event.venue}</span>
                        </div>

                        <!-- Registration Link (if exists) -->
                        ${event.registration_link ? `
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <a href="${event.registration_link}" target="_blank"
                                   class="text-brand-red hover:underline truncate">
                                    Register Here
                                </a>
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
    });

    eventsContainer.innerHTML = eventsHtml;
}
</script>

<!-- Notification Container -->
<div id="notification-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

</body>
</html>