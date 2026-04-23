<?php
// Start session
session_start();

// Check if user is logged in
// if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'labtech') {
//     header('Location: /index/login.php');
//     exit;
// }

// Include header
include 'header.php';
?>

<!-- Main Dashboard Content -->
<div class="flex min-h-screen pt-16">
    <!-- Sidebar -->
    <div class="hidden lg:block">
        <aside class="fixed left-0 top-14 sm:top-16 bottom-0 z-20 w-72 bg-brand-red text-white border-r border-brand-red-dark shadow-xl flex flex-col transition-all duration-300 ease-in-out">
            <button class="absolute -right-3 top-6 w-7 h-7 bg-brand-red-dark border border-brand-red-light rounded-full shadow-lg flex items-center justify-center text-gray-300 hover:text-brand-gold hover:scale-110 transition-all duration-200 z-50" title="Collapse sidebar" onclick="toggleSidebar()">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left w-4 h-4" id="sidebar-toggle-icon">
                    <path d="m15 18-6-6 6-6"></path>
                </svg>
            </button>

            <!-- User Profile Section -->
            <div class="p-3 sm:p-4 border-b border-white/10">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5">
                    <div class="relative">
                         <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-brand-gold to-yellow-600 p-[2px]">
                             <div class="w-full h-full rounded-full bg-brand-red overflow-hidden">
                                 <img src="../../assets/img/person.jpg" alt="User Profile" class="w-full h-full object-cover">
                             </div>
                         </div>
                         <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 border-2 border-brand-red rounded-full"></div>
                     </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate">
                            <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?>
                        </p>
                        <p class="text-xs text-gray-400 truncate">
                            <?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'user@example.com'; ?>
                        </p>
                        <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-brand-gold/20 text-brand-gold uppercase tracking-wide">LAB TECHNICIAN</span>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-2 sm:p-3 space-y-1 overflow-y-auto scrollbar-thin scrollbar-thumb-white/10 hover:scrollbar-thumb-white/20">
                <!-- Dashboard -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold transform scale-[1.02]" href="index.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
                            <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                            <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                            <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                            <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Dashboard</span>
                    </a>
                </div>

                <!-- Test Samples -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="test_samples.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flask-conical w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M10 14.5 3 7.5"></path>
                            <path d="M14 14.5 21 7.5"></path>
                            <path d="M14 14.5 10 14.5"></path>
                            <path d="M12 14.5 12 21"></path>
                            <path d="M12 7.5 12 2.5"></path>
                            <path d="M17 7.5 17 2.5"></path>
                            <path d="M7 7.5 7 2.5"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Test Samples</span>
                    </a>
                </div>

                <!-- Test Results -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="test_results.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-list w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect>
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                            <line x1="8" x2="16" y1="10" y2="10"></line>
                            <line x1="8" x2="16" y1="14" y2="14"></line>
                            <line x1="8" x2="16" y1="18" y2="18"></line>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Test Results</span>
                    </a>
                </div>

                <!-- Feedback -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="feedback.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Feedback</span>
                    </a>
                </div>
            </nav>

            <!-- Bottom Section -->
            <div class="border-t border-white/10 bg-black/20 p-2 sm:p-3 space-y-1">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all" href="../../index/contact.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-help-circle w-5 h-5">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                        <path d="M12 17h.01"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium whitespace-nowrap" style="max-width: 150px; opacity: 1; overflow: hidden; transition: 300ms;">Contact Us</span>
                </a>
            </div>
        </aside>
    </div>

    <!-- Main Content -->
    <main class="flex-1 transition-all duration-300 ease-in-out min-h-[calc(100vh-4rem)] w-full lg:ml-72">
        <div class="max-w-7xl mx-auto">
            <div class="relative p-4 sm:p-6 lg:p-8 min-h-[calc(100vh-4rem)]">
                <div class="w-full space-y-6">

                    <!-- Welcome Section -->
                    <div class="bg-brand-red rounded-2xl p-6 sm:p-8 text-white shadow-xl">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-6">
                            <div class="flex items-center gap-6">
                                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-white/20 backdrop-blur-sm flex items-center justify-center ring-4 ring-white/30">
                                    <img src="../../assets/img/person.jpg" alt="Lab Technician Profile" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <h1 class="text-2xl sm:text-4xl font-bold mb-2">Welcome, <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Lab Technician'; ?>! 👋</h1>
                                    <p class="text-lg opacity-90 mb-1">Lab Technician Dashboard</p>
                                    <p class="text-sm opacity-75">Manage laboratory samples and process test results</p>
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
                        <!-- Total Test Samples -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Total Test Samples</p>
                                    <p class="text-2xl font-bold text-gray-900" id="totalTestSamples">—</p>
                                    <p class="text-xs text-gray-500 mt-1">All time samples</p>
                                </div>
                                <div class="w-12 h-12 bg-brand-red/10 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red">
                                        <path d="M10 14.5 3 7.5"></path>
                                        <path d="M14 14.5 21 7.5"></path>
                                        <path d="M14 14.5 10 14.5"></path>
                                        <path d="M12 14.5 12 21"></path>
                                        <path d="M12 7.5 12 2.5"></path>
                                        <path d="M17 7.5 17 2.5"></path>
                                        <path d="M7 7.5 7 2.5"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Today's Test Samples -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Today's Samples</p>
                                    <p class="text-2xl font-bold text-gray-900" id="todayTestSamples">—</p>
                                    <p class="text-xs text-gray-500 mt-1">Collected today</p>
                                </div>
                                <div class="w-12 h-12 bg-brand-gold/10 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-gold-dark">
                                        <path d="M8 2v4"></path>
                                        <path d="M16 2v4"></path>
                                        <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                                        <path d="M3 10h18"></path>
                                        <path d="m9 16 2 2 4-4"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Samples -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Pending Samples</p>
                                    <p class="text-2xl font-bold text-gray-900" id="pendingSamples">—</p>
                                    <p class="text-xs text-gray-500 mt-1">Awaiting processing</p>
                                </div>
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-600">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Completed Results -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Completed Results</p>
                                    <p class="text-2xl font-bold text-gray-900" id="completedResults">—</p>
                                    <p class="text-xs text-gray-500 mt-1">Successfully processed</p>
                                </div>
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Section -->
                    <div class="grid grid-cols-1 gap-6">

                        <!-- Health Activities Overview Chart -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-900">Health Activities Overview</h3>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 6v6l4 2"></path>
                                </svg>
                            </div>
                            <div class="h-64">
                                <canvas id="activitiesChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Lab Technician Information Card -->
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="m16 16 2 2 4-4"></path>
                                </svg>
                                Lab Technician Information
                            </h3>
                            <span class="px-3 py-1 bg-brand-red/10 text-brand-red text-sm font-medium rounded-full">
                                Active
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Full Name</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Not specified'; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Email</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'Not specified'; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Lab Tech ID</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['lab_tech_id']) ? htmlspecialchars($_SESSION['lab_tech_id']) : 'Not specified'; ?></p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Department</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['department']) ? htmlspecialchars($_SESSION['department']) : 'Not specified'; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Years of Experience</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['years_experience']) ? htmlspecialchars($_SESSION['years_experience']) . ' years' : 'Not specified'; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Workplace</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['workplace']) ? htmlspecialchars($_SESSION['workplace']) : 'Not specified'; ?></p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="bg-brand-red/5 border border-brand-red/10 rounded-lg p-4">
                                    <p class="text-sm font-medium text-gray-600 mb-2">Quick Stats</p>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">License #:</span>
                                            <span class="text-sm font-semibold text-brand-red"><?php echo isset($_SESSION['lab_license_number']) ? htmlspecialchars($_SESSION['lab_license_number']) : '—'; ?></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">License Auth:</span>
                                            <span class="text-sm font-semibold text-brand-red"><?php echo isset($_SESSION['license_authority']) ? htmlspecialchars($_SESSION['license_authority']) : '—'; ?></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Member Since:</span>
                                            <span class="text-sm font-semibold text-brand-red"><?php echo date('M Y'); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-gray-50 rounded-xl p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <a href="/views/labtech/test_samples.php" class="flex flex-col items-center p-4 bg-white rounded-lg shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red mb-2">
                                    <path d="M10 14.5 3 7.5"></path>
                                    <path d="M14 14.5 21 7.5"></path>
                                    <path d="M14 14.5 10 14.5"></path>
                                    <path d="M12 14.5 12 21"></path>
                                    <path d="M12 7.5 12 2.5"></path>
                                    <path d="M17 7.5 17 2.5"></path>
                                    <path d="M7 7.5 7 2.5"></path>
                                </svg>
                                <span class="text-sm font-medium text-gray-900">Test Samples</span>
                            </a>

                            <a href="/views/labtech/test_results.php" class="flex flex-col items-center p-4 bg-white rounded-lg shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-gold-dark mb-2">
                                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" x2="8" y1="13" y2="13"></line>
                                    <line x1="16" x2="8" y1="17" y2="17"></line>
                                    <line x1="10" x2="8" y1="9" y2="9"></line>
                                </svg>
                                <span class="text-sm font-medium text-gray-900">Test Results</span>
                            </a>

                            <a href="/views/labtech/feedback.php" class="flex flex-col items-center p-4 bg-white rounded-lg shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-600 mb-2">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                                <span class="text-sm font-medium text-gray-900">Feedback</span>
                            </a>

                            <a href="#" class="flex flex-col items-center p-4 bg-white rounded-lg shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600 mb-2">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M16 11.37A4 4 0 1 1 17.5 8 4 4 0 0 1 16 11.37z"></path>
                                </svg>
                                <span class="text-sm font-medium text-gray-900">Reports</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.querySelector('aside');
        const icon = document.getElementById('sidebar-toggle-icon');

        if (sidebar.classList.contains('sidebar-collapsed')) {
            sidebar.classList.remove('sidebar-collapsed');
            icon.innerHTML = '<path d="m15 18-6-6 6-6"></path>';
        } else {
            sidebar.classList.add('sidebar-collapsed');
            icon.innerHTML = '<path d="m9 18 6-6-6-6"></path>';
        }
    }

    // Dashboard Data Loading
    document.addEventListener('DOMContentLoaded', function() {
        loadDashboardData();
        initializeCharts();
    });

    function loadDashboardData() {
        // Fetch dashboard statistics
        fetch('/project/controllers/labtech/dashboard_stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('totalTestSamples').textContent = data.totalTestSamples || '0';
                    document.getElementById('todayTestSamples').textContent = data.todayTestSamples || '0';
                    document.getElementById('pendingSamples').textContent = data.pendingSamples || '0';
                    document.getElementById('completedResults').textContent = data.completedResults || '0';
                }
            })
            .catch(error => console.error('Error loading dashboard data:', error));
    }

    function initializeCharts() {
        // Health Activities Overview Chart
        const activitiesCtx = document.getElementById('activitiesChart').getContext('2d');
        window.activitiesChart = new Chart(activitiesCtx, {
            type: 'doughnut',
            data: {
                labels: ['Facility Test Samples', 'Self-Test Samples', 'Facility Test Results', 'Self-Test Results'],
                datasets: [{
                    label: 'Activities',
                    data: [0, 0, 0, 0], // Will be updated via AJAX
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(156, 163, 175, 0.8)'
                    ],
                    borderColor: [
                        'rgb(59, 130, 246)',
                        'rgb(34, 197, 94)',
                        'rgb(239, 68, 68)',
                        'rgb(156, 163, 175)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });

        // Load chart data
        loadChartData();
    }

    function loadChartData() {
        fetch('/project/controllers/labtech/chart_data.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update activities chart
                    if (window.activitiesChart) {
                        window.activitiesChart.data.datasets[0].data = [
                            data.facilitySamples || 0,
                            data.selfTestSamples || 0,
                            data.facilityResults || 0,
                            data.selfTestResults || 0
                        ];
                        window.activitiesChart.update();
                    }
                }
            })
            .catch(error => console.error('Error loading chart data:', error));
    }
</script>

</body>
</html>