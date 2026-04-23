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
                        <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-brand-red/20 text-brand-red uppercase tracking-wide">NGO ADMIN</span>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-2 sm:p-3 space-y-1 overflow-y-auto scrollbar-thin scrollbar-thumb-white/10 hover:scrollbar-thumb-white/20">
                <!-- Dashboard -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/ngoadmin/index.php">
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
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/ngoadmin/personnel_management.php">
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
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/ngoadmin/program.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-heart w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M8 2v4"></path>
                            <path d="M16 2v4"></path>
                            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                            <path d="M3 10h18"></path>
                            <path d="M12 18a4 4 0 0 0 4-4c0-1.5-.84-2.8-2-3.5-1.16-.7-2.52-1-4-1s-2.84.3-4 1c-1.16.7-2 1.9-2 3.5a4 4 0 0 0 4 4Z"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Program Management</span>
                    </a>
                </div>

                <!-- Inventory Management -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/ngoadmin/inventory.php">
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
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/ngoadmin/order_tracking.php">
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
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold" href="/project/views/ngoadmin/reports.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bar-chart-2 w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
                            <path d="M18 20V10"></path>
                            <path d="M12 20V4"></path>
                            <path d="M6 20v-6"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Reports & Analytics</span>
                    </a>
                </div>

                <!-- Feedback -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/ngoadmin/feedback.php">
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

    <!-- Header -->
    <div class="hidden sm:block fixed top-16 right-0 left-0 lg:left-72 z-20 bg-white border-b border-gray-200">
        <div class="px-6 lg:px-8 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-1 h-8 rounded-full bg-gradient-to-b from-brand-red to-brand-red-light"></div>
                <div><h1 class="text-2xl font-bold text-brand-red">Reports & Analytics</h1><p class="text-sm text-gray-500">Comprehensive insights and performance metrics</p></div>
            </div>
            <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-brand-red/10 text-brand-red border border-brand-red/20">NGO ADMIN Dashboard</span>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1 lg:ml-72 min-h-screen">
        <div class="p-4 md:p-8" style="margin-top:100px">
            <div class="max-w-7xl mx-auto space-y-8">

                <!-- Time Period Selector -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <div class="flex flex-wrap gap-3 mb-6">
                        <button onclick="setTimePeriod('daily')" id="btnDaily" class="px-6 py-3 rounded-xl font-medium transition-all bg-brand-red text-white shadow-md">
                            Daily Reports
                        </button>
                        <button onclick="setTimePeriod('weekly')" id="btnWeekly" class="px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                            Weekly Reports
                        </button>
                        <button onclick="setTimePeriod('monthly')" id="btnMonthly" class="px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                            Monthly Reports
                        </button>
                        <button onclick="setTimePeriod('yearly')" id="btnYearly" class="px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                            Yearly Reports
                        </button>
                    </div>

                    <!-- Download Section -->
                    <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                        <div class="text-sm text-gray-600">
                            <span id="reportPeriod">Daily Report</span> • Generated on <span id="currentDate"><?php echo date('M d, Y'); ?></span>
                        </div>
                        <button onclick="downloadReport()" class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7,10 12,15 17,10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            Download Report
                        </button>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Total Beneficiaries Served -->
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-600">Total Beneficiaries Served</p>
            <p id="statTotalUsers" class="text-3xl font-bold text-gray-900 mt-1">Loading...</p>
            <p class="text-xs text-green-600 mt-1 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-1">
                    <polyline points="23,4 23,10 17,10"/>
                    <path d="M20.49,9A9,9,0,1,1,5.64,5.64L23,10"/>
                </svg>
                <span id="userChange">+0%</span> from last period
            </p>
        </div>
        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-600">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </div>
    </div>
</div>

                    <!-- Healthcare Workers -->
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-600">Healthcare Workers</p>
            <p id="statPersonnel" class="text-3xl font-bold text-gray-900 mt-1">Loading...</p>
            <p class="text-xs text-green-600 mt-1 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-1">
                    <polyline points="23,4 23,10 17,10"/>
                    <path d="M20.49,9A9,9,0,1,1,5.64,5.64L23,10"/>
                </svg>
                <span id="personnelChange">+0%</span> from last period
            </p>
        </div>
        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600">
                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
            </svg>
        </div>
    </div>
</div>

                    <!-- Test Kits Distributed -->
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-600">Test Kits Distributed</p>
            <p id="statTestResults" class="text-3xl font-bold text-gray-900 mt-1">Loading...</p>
            <p class="text-xs text-green-600 mt-1 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-1">
                    <polyline points="23,4 23,10 17,10"/>
                    <path d="M20.49,9A9,9,0,1,1,5.64,5.64L23,10"/>
                </svg>
                <span id="testChange">+0%</span> from last period
            </p>
        </div>
        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-purple-600">
                <path d="M10 14.5 14 9.5"/>
                <path d="M14 9.5 18 14.5"/>
                <path d="M14 9.5 14 14.5"/>
                <path d="M10 14.5 10 9.5"/>
                <path d="M12 14.5 12 19.5"/>
                <path d="M10 19.5 14 19.5"/>
                <path d="M17 3.5 7 3.5"/>
                <path d="M17 3.5 14 9.5"/>
                <path d="M7 3.5 10 9.5"/>
                <path d="M17 3.5 19 5.5"/>
                <path d="M7 3.5 5 5.5"/>
            </svg>
        </div>
    </div>
</div>

                    <!-- Medical Appointments Facilitated -->
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-600">Medical Appointments Facilitated</p>
            <p id="statAppointments" class="text-3xl font-bold text-gray-900 mt-1">Loading...</p>
            <p class="text-xs text-green-600 mt-1 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-1">
                    <polyline points="23,4 23,10 17,10"/>
                    <path d="M20.49,9A9,9,0,1,1,5.64,5.64L23,10"/>
                </svg>
                <span id="appointmentChange">+0%</span> from last period
            </p>
        </div>
        <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-orange-600">
                <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
        </div>
    </div>
</div>
                </div>

            </div>
        </div>
    </main>
</div>

<script>
    let currentPeriod = 'daily';
    let currentDate = new Date();

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Test controller accessibility first
        testControllerAccess();
    });

    async function testControllerAccess() {
        try {
            console.log('Testing controller access...');
            const response = await fetch('/project/controllers/ngoadmin/reports.php?action=get_stats&period=daily');
            console.log('Controller response status:', response.status);

            if (response.ok) {
                const data = await response.json();
                console.log('Controller response data:', data);

                if (data.success) {
                    console.log('Controller is working! Loading data...');
                    loadStatistics();
                } else {
                    console.error('Controller returned error:', data);
                    showFallbackData();
                }
            } else {
                console.error('Controller HTTP error:', response.status);
                showFallbackData();
            }
        } catch (error) {
            console.error('Controller access test failed:', error);
            showFallbackData();
        }
    }

    function setTimePeriod(period) {
        currentPeriod = period;

        // Update button styles
        document.getElementById('btnDaily').className = period === 'daily' ? 'px-6 py-3 rounded-xl font-medium transition-all bg-brand-red text-white shadow-md' : 'px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        document.getElementById('btnWeekly').className = period === 'weekly' ? 'px-6 py-3 rounded-xl font-medium transition-all bg-brand-red text-white shadow-md' : 'px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        document.getElementById('btnMonthly').className = period === 'monthly' ? 'px-6 py-3 rounded-xl font-medium transition-all bg-brand-red text-white shadow-md' : 'px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        document.getElementById('btnYearly').className = period === 'yearly' ? 'px-6 py-3 rounded-xl font-medium transition-all bg-brand-red text-white shadow-md' : 'px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';

        // Update period display
        const periodText = period.charAt(0).toUpperCase() + period.slice(1) + ' Report';
        document.getElementById('reportPeriod').textContent = periodText;

        // Reload data
        loadStatistics();
    }

    async function loadStatistics() {
        try {
            const response = await fetch(`/project/controllers/ngoadmin/reports.php?action=get_stats&period=${currentPeriod}`);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                const stats = data.stats;

                // Update the display values - map to system admin stat IDs
                document.getElementById('statTotalUsers').textContent = stats.total_users ? stats.total_users.toLocaleString() : '0';
                document.getElementById('statPersonnel').textContent = stats.healthcare_personnel ? stats.healthcare_personnel.toLocaleString() : '0';
                document.getElementById('statTestResults').textContent = stats.test_results ? stats.test_results.toLocaleString() : '0';
                document.getElementById('statAppointments').textContent = stats.appointments ? stats.appointments.toLocaleString() : '0';

                // Update percentage changes
                document.getElementById('userChange').textContent = `${stats.user_change >= 0 ? '+' : ''}${stats.user_change}%`;
                document.getElementById('personnelChange').textContent = `${stats.personnel_change >= 0 ? '+' : ''}${stats.personnel_change}%`;
                document.getElementById('testChange').textContent = `${stats.test_change >= 0 ? '+' : ''}${stats.test_change}%`;
                document.getElementById('appointmentChange').textContent = `${stats.appointment_change >= 0 ? '+' : ''}${stats.appointment_change}%`;

                // Update colors based on change direction
                updateChangeColor('userChange', stats.user_change);
                updateChangeColor('personnelChange', stats.personnel_change);
                updateChangeColor('testChange', stats.test_change);
                updateChangeColor('appointmentChange', stats.appointment_change);
            } else {
                console.error('Failed to load statistics:', data.error);
                showFallbackData();
            }
        } catch (error) {
            console.error('Error loading statistics:', error);
            showFallbackData();
        }
    }

    function updateChangeColor(elementId, change) {
        const element = document.getElementById(elementId).parentElement;
        element.className = `text-xs mt-1 flex items-center ${change >= 0 ? 'text-green-600' : 'text-red-600'}`;
    }

    function showFallbackData() {
        console.log('Showing fallback data...');
        // Show zeros if controller is not accessible
        document.getElementById('statTotalUsers').textContent = '0';
        document.getElementById('statPersonnel').textContent = '0';
        document.getElementById('statTestResults').textContent = '0';
        document.getElementById('statAppointments').textContent = '0';
    }

    function downloadReport() {
        // Open report in new window for printing/saving as PDF
        const reportUrl = `/project/controllers/ngoadmin/reports.php?action=download_pdf&period=${currentPeriod}`;
        const reportWindow = window.open(reportUrl, '_blank', 'width=1000,height=800,scrollbars=yes,resizable=yes');

        if (!reportWindow) {
            alert('Please allow popups for this site to view reports.');
        }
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