<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: /project/index/login.php');
    exit;
}

// Include header
include 'header.php';
?>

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
                        <div class="w-12 h-12 rounded-full bg-brand-red p-[2px]">
                            <div class="w-full h-full rounded-full bg-white overflow-hidden">
                                <img src="/project/assets/img/person.jpg" alt="User Profile" class="w-full h-full object-cover">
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
                        <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-brand-red/20 text-brand-red uppercase tracking-wide">HOSPITAL ADMIN</span>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-2 sm:p-3 space-y-1 overflow-y-auto scrollbar-thin scrollbar-thumb-white/10 hover:scrollbar-thumb-white/20">
                <!-- Dashboard -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/hospitaladmin/index.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                            <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                            <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                            <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Dashboard</span>
                    </a>
                </div>

                <!-- Personnel Management -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/hospitaladmin/personnel_management.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Personnel Management</span>
                    </a>
                </div>

                <!-- Program Management -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold" href="/project/views/hospitaladmin/program.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-heart w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
                            <path d="M8 2v4"></path>
                            <path d="M16 2v4"></path>
                            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                            <path d="M3 10h18"></path>
                            <path d="M12 18a4 4 0 0 0 4-4c0-1.5-.84-2.8-2-3.5-1.16-.7-2.52-1-4-1s-2.84.3-4 1c-1.16.7-2 1.9-2 3.5a4 4 0 0 0 4 4Z"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Program Management</span>
                    </a>
                </div>

                <!-- Inventory Management -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/hospitaladmin/inventory.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="m7.5 4.27 9 5.15"></path>
                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path>
                            <path d="m3.3 7 8.7 5 8.7-5"></path>
                            <path d="M12 22V12"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Inventory Management</span>
                    </a>
                </div>

                <!-- Order Tracking -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/hospitaladmin/order_tracking.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flask-conical w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M10 14.5 14 9.5"></path>
                            <path d="M14 9.5 18 14.5"></path>
                            <path d="M14 9.5 14 14.5"></path>
                            <path d="M10 14.5 10 9.5"></path>
                            <path d="M12 14.5 12 19.5"></path>
                            <path d="M10 19.5 14 19.5"></path>
                            <path d="M17 3.5 7 3.5"></path>
                            <path d="M17 3.5 14 9.5"></path>
                            <path d="M7 3.5 10 9.5"></path>
                            <path d="M17 3.5 19 5.5"></path>
                            <path d="M7 3.5 5 5.5"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Order Tracking</span>
                    </a>
                </div>

                <!-- Reports & Analytics -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/hospitaladmin/reports.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bar-chart-2 w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M18 20V10"></path>
                            <path d="M12 20V4"></path>
                            <path d="M6 20v-6"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Reports & Analytics</span>
                    </a>
                </div>

                <!-- Feedback -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/hospitaladmin/feedback.php">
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
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="lucide lucide-help-circle w-5 h-5">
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
    <main class="flex-1 lg:ml-72 min-h-screen">
        <div class="hidden sm:block fixed top-16 right-0 left-0 lg:left-72 z-20 bg-white border-b border-gray-200">
            <div class="px-6 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-1 h-8 rounded-full bg-gradient-to-b from-brand-red to-brand-red-light"></div>
                    <div><h1 class="text-2xl font-bold text-brand-red">Program Management</h1><p class="text-sm text-gray-500">View program activities and services for affiliated personnel</p></div>
                </div>
                <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-brand-red/10 text-brand-red border border-brand-red/20">HOSPITAL ADMIN Dashboard</span>
            </div>
        </div>

        <div class="p-4 md:p-8" style="margin-top:100px">

            <!-- STATISTICS ROW -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 mb-6">
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path></svg>
                        <span class="text-xs font-medium opacity-80">Doc Appointments</span>
                    </div>
                    <p id="statDoctorAppointmentsCount" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">For Affiliated Doctors</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="M20 7h-9"></path><path d="M14 17H5"></path><path d="M15 13a3 3 0 0 0-3-3"></path><path d="M17 13a5 5 0 0 0-5-5"></path><circle cx="18" cy="11" r="1"></circle><path d="M18 11v3a2 2 0 0 1-2 2"></path></svg>
                        <span class="text-xs font-medium opacity-80">Counselling Sessions</span>
                    </div>
                    <p id="statCounsellingSessionsCount" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">For Affiliated Counsellors</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="M14.5 2v4a2 2 0 0 0 2 2v7a2 2 0 0 0 2 2v4"></path><path d="M14.5 2H21"></path><path d="M21 6H3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h18"></path><path d="M3 10h18"></path><path d="M12 14v4"></path><path d="M8 18h8"></path></svg>
                        <span class="text-xs font-medium opacity-80">Lab Tests</span>
                    </div>
                    <p id="statLabTestsCount" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">For Affiliated Patients</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="M12 2l3 3 3-3v11a2 2 0 0 0 2 2H4a2 2 0 0 0 2-2z"></path><path d="M8 22h8"></path><path d="M12 18v4"></path></svg>
                        <span class="text-xs font-medium opacity-80">Total Programs</span>
                    </div>
                    <p id="statTotalPrograms" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">All Affiliated Activities</p>
                </div>
            </div>

            <!-- BUTTONS ROW -->
            <div class="flex gap-2 mb-6">
                <button onclick="showDoctorAppointmentsTable()" id="btnDoctorAppointments" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path></svg>
                    Doc Appointments
                </button>
                <button onclick="showCounsellingSessionsTable()" id="btnCounsellingSessions" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="M20 7h-9"></path><path d="M14 17H5"></path><path d="M15 13a3 3 0 0 0-3-3"></path><path d="M17 13a5 5 0 0 0-5-5"></path><circle cx="18" cy="11" r="1"></circle><path d="M18 11v3a2 2 0 0 1-2 2"></path></svg>
                    Counselling Sessions
                </button>
                <button onclick="showLabTestsTable()" id="btnLabTests" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="M14.5 2v4a2 2 0 0 0 2 2v7a2 2 0 0 0 2 2v4"></path><path d="M14.5 2H21"></path><path d="M21 6H3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h18"></path><path d="M3 10h18"></path><path d="M12 14v4"></path><path d="M8 18h8"></path></svg>
                    Lab Tests
                </button>
            </div>

            <!-- DOCTOR APPOINTMENTS TABLE -->
            <div id="doctorAppointmentsTableSection" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Doctor Appointments</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Scheduled appointments with affiliated doctors</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-brand-red text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Patient Code</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Doctor Name</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Time</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Mode</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody id="doctorAppointmentsBody" class="bg-white divide-y divide-gray-100">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- COUNSELLING SESSIONS TABLE -->
            <div id="counsellingSessionsTableSection" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden" style="display: none;">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Counselling Sessions</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Scheduled sessions with affiliated counsellors</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-brand-red text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Patient Code</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Counsellor Name</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Time</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Mode</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody id="counsellingSessionsBody" class="bg-white divide-y divide-gray-100">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- LAB TESTS TABLE -->
            <div id="labTestsTableSection" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden" style="display: none;">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Lab Tests</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Lab test bookings for patients of affiliated personnel</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-brand-red text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Patient Code</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Test Name</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Hospital</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">District</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Time</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody id="labTestsBody" class="bg-white divide-y divide-gray-100">
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<script>
    let currentTab = 'doctor_appointments';

    // Load initial data
    document.addEventListener('DOMContentLoaded', function() {
        loadStats();
        loadDoctorAppointments();
    });

    function loadStats() {
        fetch('/project/controllers/hospitaladmin/program.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_stats'
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('statDoctorAppointmentsCount').textContent = data.doctorAppointmentsCount || 0;
            document.getElementById('statCounsellingSessionsCount').textContent = data.counsellingSessionsCount || 0;
            document.getElementById('statLabTestsCount').textContent = data.labTestsCount || 0;
            document.getElementById('statTotalPrograms').textContent = data.totalPrograms || 0;
        })
        .catch(error => console.error('Error loading stats:', error));
    }

    function showDoctorAppointmentsTable() {
        document.getElementById('doctorAppointmentsTableSection').style.display = 'block';
        document.getElementById('counsellingSessionsTableSection').style.display = 'none';
        document.getElementById('labTestsTableSection').style.display = 'none';
        document.getElementById('btnDoctorAppointments').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md';
        document.getElementById('btnCounsellingSessions').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        document.getElementById('btnLabTests').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        loadDoctorAppointments();
        currentTab = 'doctor_appointments';
    }

    function showCounsellingSessionsTable() {
        document.getElementById('doctorAppointmentsTableSection').style.display = 'none';
        document.getElementById('counsellingSessionsTableSection').style.display = 'block';
        document.getElementById('labTestsTableSection').style.display = 'none';
        document.getElementById('btnDoctorAppointments').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        document.getElementById('btnCounsellingSessions').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md';
        document.getElementById('btnLabTests').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        loadCounsellingSessions();
        currentTab = 'counselling_sessions';
    }

    function showLabTestsTable() {
        document.getElementById('doctorAppointmentsTableSection').style.display = 'none';
        document.getElementById('counsellingSessionsTableSection').style.display = 'none';
        document.getElementById('labTestsTableSection').style.display = 'block';
        document.getElementById('btnDoctorAppointments').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        document.getElementById('btnCounsellingSessions').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        document.getElementById('btnLabTests').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md';
        loadLabTests();
        currentTab = 'lab_tests';
    }

    function loadDoctorAppointments() {
        fetch('/project/controllers/hospitaladmin/program.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_doctor_appointments'
        })
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('doctorAppointmentsBody');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">No doctor appointments found for affiliated personnel</td></tr>';
                return;
            }

            data.forEach(appointment => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${appointment.patient_code || 'N/A'}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${appointment.doctor_name}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${appointment.appointment_date}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${appointment.appointment_time}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${appointment.mode}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${appointment.status === 'completed' ? 'bg-green-100 text-green-800' : appointment.status === 'scheduled' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'}">
                            ${appointment.status}
                        </span>
                    </td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(error => console.error('Error loading doctor appointments:', error));
    }

    function loadCounsellingSessions() {
        fetch('/project/controllers/hospitaladmin/program.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_counselling_sessions'
        })
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('counsellingSessionsBody');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">No counselling sessions found for affiliated personnel</td></tr>';
                return;
            }

            data.forEach(session => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${session.patient_code || 'N/A'}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${session.counsellor_name}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${session.session_date}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${session.session_time}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${session.mode}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${session.status === 'completed' ? 'bg-green-100 text-green-800' : session.status === 'scheduled' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'}">
                            ${session.status}
                        </span>
                    </td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(error => console.error('Error loading counselling sessions:', error));
    }

    function loadLabTests() {
        fetch('/project/controllers/hospitaladmin/program.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_lab_tests'
        })
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('labTestsBody');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">No lab test bookings found for patients of affiliated personnel</td></tr>';
                return;
            }

            data.forEach(test => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${test.patient_code || 'N/A'}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${test.test_name}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${test.hospital}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${test.district}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${test.appointment_date}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${test.appointment_time}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${test.status === 'completed' ? 'bg-green-100 text-green-800' : test.status === 'booked' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'}">
                            ${test.status}
                        </span>
                    </td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(error => console.error('Error loading lab tests:', error));
    }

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
</script>

</body>
</html>