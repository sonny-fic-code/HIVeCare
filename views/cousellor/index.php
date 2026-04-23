<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'counsellor') {
    header('Location: /project/index/login.php');
    exit;
}

// Include header
include 'header.php';
?>

<!-- Main Dashboard Content -->
<div class="flex min-h-screen pt-8">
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
                                <img src="/project/assets/img/doc.jpg" alt="User Profile" class="w-full h-full object-cover">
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
                        <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-brand-gold/20 text-brand-gold uppercase tracking-wide">COUNSELLOR</span>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-2 sm:p-3 space-y-1 overflow-y-auto scrollbar-thin scrollbar-thumb-white/10 hover:scrollbar-thumb-white/20">
                <!-- Dashboard -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold transform scale-[1.02]" href="/project/views/cousellor/index.php">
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

                <!-- My Appointments -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/sessions.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-check w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M8 2v4"></path>
                            <path d="M16 2v4"></path>
                            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                            <path d="M3 10h18"></path>
                            <path d="m9 16 2 2 4-4"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">My Appointments</span>
                    </a>
                </div>


                <!-- My Availability -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/availability.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">My Availability</span>
                    </a>
                </div>

                <!-- Consultation Notes -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/notes.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" x2="8" y1="13" y2="13"></line>
                            <line x1="16" x2="8" y1="17" y2="17"></line>
                            <line x1="10" x2="8" y1="9" y2="9"></line>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Consultation Notes</span>
                    </a>
                </div>

                <!-- Feedback -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/feedback.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Feedback</span>
                    </a>
                </div>
            </nav>

            <!-- Bottom Section -->
            <div class="border-t border-white/10 bg-black/20 p-2 sm:p-3 space-y-1">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all" href="/project/index/help.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-help-circle w-5 h-5">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                        <path d="M12 17h.01"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium whitespace-nowrap" style="max-width: 150px; opacity: 1; overflow: hidden; transition: 300ms;">Help & Support</span>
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
                        <div class="flex flex-col sm:flex-row justify-between gap-6">
                            <div class="flex gap-6 text-left">
                                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-white/20 backdrop-blur-sm flex items-center justify-center ring-4 ring-white/30">
                                    <img src="/project/assets/img/doc.jpg" alt="Counsellor Profile" class="w-full h-full object-cover">
                                </div>
                                <div class="flex flex-col justify-center">
                                    <h1 class="text-2xl sm:text-4xl font-bold mb-2">Welcome, <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Counsellor'; ?>! 👋</h1>
                                    <p class="text-lg opacity-90 mb-1">Counsellor Dashboard</p>
                                    <p class="text-sm opacity-75">Manage counselling sessions and monitor your activities</p>
                                </div>
                            </div>
                            <div class="text-right flex flex-col justify-center">
                                <div class="text-3xl font-bold"><?php echo date('M j, Y'); ?></div>
                                <div class="text-sm opacity-75"><?php echo date('l'); ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Key Metrics Cards -->
                    <div class="grid grid-cols-4 gap-4 sm:gap-6">
                        <!-- Total Appointments -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Total Sessions</p>
                                    <p class="text-2xl font-bold text-gray-900" id="totalAppointments">0</p>
                                    <p class="text-xs text-gray-500 mt-1">All time counselling sessions</p>
                                </div>
                                <div class="w-12 h-12 bg-brand-red/10 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red">
                                        <path d="M8 2v4"></path>
                                        <path d="M16 2v4"></path>
                                        <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                                        <path d="M3 10h18"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Today's Appointments -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Today's Sessions</p>
                                    <p class="text-2xl font-bold text-gray-900" id="todayAppointments">0</p>
                                    <p class="text-xs text-gray-500 mt-1">Scheduled for today</p>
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

                        <!-- Pending Consultations -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Scheduled Sessions</p>
                                    <p class="text-2xl font-bold text-gray-900" id="pendingConsultations">0</p>
                                    <p class="text-xs text-gray-500 mt-1">Upcoming sessions</p>
                                </div>
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-600">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Completed Consultations -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Completed Sessions</p>
                                    <p class="text-2xl font-bold text-gray-900" id="completedConsultations">0</p>
                                    <p class="text-xs text-gray-500 mt-1">Successfully finished</p>
                                </div>
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600">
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

                    <!-- Counsellor Information Card -->
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="m16 16 2 2 4-4"></path>
                                </svg>
                                Counsellor Information
                            </h3>
                            <span class="px-3 py-1 bg-brand-red/10 text-brand-red text-sm font-medium rounded-full">
                                Active
                            </span>
                        </div>

                        <div class="grid grid-cols-3 gap-6">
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
                                    <p class="text-sm font-medium text-gray-600">Employee ID</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['counsellor_id']) ? htmlspecialchars($_SESSION['counsellor_id']) : 'Not specified'; ?></p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Specialization</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['specialization']) ? htmlspecialchars($_SESSION['specialization']) : 'Not specified'; ?></p>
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
                                            <span class="text-sm text-gray-600">Total Clients:</span>
                                            <span class="text-sm font-semibold text-brand-red" id="totalPatients">—</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Active Cases:</span>
                                            <span class="text-sm font-semibold text-brand-red" id="activeCases">—</span>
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
                        <div class="grid grid-cols-4 gap-4">
                            <a href="/project/views/cousellor/sessions.php" class="flex flex-col items-center p-4 bg-white rounded-lg shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red mb-2">
                                    <path d="M8 2v4"></path>
                                    <path d="M16 2v4"></path>
                                    <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                                    <path d="M3 10h18"></path>
                                    <path d="m9 16 2 2 4-4"></path>
                                </svg>
                                <span class="text-sm font-medium text-gray-900">Sessions</span>
                            </a>

                            <a href="/project/views/cousellor/availability.php" class="flex flex-col items-center p-4 bg-white rounded-lg shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-gold-dark mb-2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                <span class="text-sm font-medium text-gray-900">Availability</span>
                            </a>

                            <a href="/project/views/cousellor/notes.php" class="flex flex-col items-center p-4 bg-white rounded-lg shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-600 mb-2">
                                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" x2="8" y1="13" y2="13"></line>
                                    <line x1="16" x2="8" y1="17" y2="17"></line>
                                    <line x1="10" x2="8" y1="9" y2="9"></line>
                                </svg>
                                <span class="text-sm font-medium text-gray-900">Notes</span>
                            </a>

                            <a href="/project/views/cousellor/feedback.php" class="flex flex-col items-center p-4 bg-white rounded-lg shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600 mb-2">
                                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg>
                                <span class="text-sm font-medium text-gray-900">Feedback</span>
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
        fetch('../../controllers/cousellor/dashboard_stats.php')
            .then(response => response.json())
            .then(data => {
                console.log('Dashboard stats received:', data); // Debug logging
                if (data.success) {
                    document.getElementById('totalAppointments').textContent = data.totalAppointments || '0';
                    document.getElementById('todayAppointments').textContent = data.todayAppointments || '0';
                    document.getElementById('pendingConsultations').textContent = data.pendingConsultations || '0';
                    document.getElementById('completedConsultations').textContent = data.completedConsultations || '0';
                    // For now, set some placeholder values for the quick stats
                    document.getElementById('totalPatients').textContent = '—';
                    document.getElementById('activeCases').textContent = '—';

                    console.log('Stat cards updated:', {
                        total: data.totalAppointments || '0',
                        today: data.todayAppointments || '0',
                        pending: data.pendingConsultations || '0',
                        completed: data.completedConsultations || '0'
                    });
                } else {
                    console.error('Dashboard stats error:', data.message);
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
                labels: ['Counselling Sessions', 'Notes Written', 'Feedback Provided', 'Other Activities'],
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
        fetch('/project/controllers/cousellor/chart_data.php')
            .then(response => response.json())
            .then(data => {
                console.log('Chart data received:', data); // Debug logging
                if (data.success) {
                    // Update activities chart
                    if (window.activitiesChart) {
                        window.activitiesChart.data.datasets[0].data = [
                            data.counsellingSessions || 0,
                            data.notes || 0,
                            data.feedback || 0,
                            data.other || 0
                        ];
                        window.activitiesChart.update();
                    }

                    console.log('Chart updated with data:', {
                        counsellingSessions: data.counsellingSessions || 0,
                        notes: data.notes || 0,
                        feedback: data.feedback || 0,
                        other: data.other || 0
                    });
                } else {
                    console.error('Chart data error:', data.message);
                }
            })
            .catch(error => console.error('Error loading chart data:', error));
    }
</script>