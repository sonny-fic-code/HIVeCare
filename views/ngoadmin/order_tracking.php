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
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold" href="/project/views/ngoadmin/order_tracking.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flask-conical w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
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
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Order Tracking</span>
                    </a>
                </div>

                <!-- Reports & Analytics -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/ngoadmin/reports.php">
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
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/ngoadmin/feedback.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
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
    <main class="flex-1 lg:ml-72 p-4 sm:p-6 bg-gray-50 min-h-screen">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 sm:gap-6 mb-6">
            <!-- Test Kits Stats -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Test Kit Orders</p>
                        <p class="text-2xl font-bold text-gray-900" id="testKitsTotal">0</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-600">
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
                    </div>
                </div>
            </div>

            <!-- Medication Orders Stats -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Medication Orders</p>
                        <p class="text-2xl font-bold text-gray-900" id="medsTotal">0</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600">
                            <path d="M10.5 20.5h.281c.469 0 .857-.34 1.045-.83a5 5 0 0 1 8.962-1.912c.311.37.7.62 1.145.62H21"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Pending Orders -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Pending Deliveries</p>
                        <p class="text-2xl font-bold text-gray-900" id="pendingTotal">0</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-yellow-600">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12,6 12,12 16,14"></polyline>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Delivered Orders -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Delivered Orders</p>
                        <p class="text-2xl font-bold text-gray-900" id="deliveredTotal">0</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600">
                            <polyline points="20,6 9,17 4,12"></polyline>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- BUTTONS ROW -->
        <div class="flex gap-2 mb-6">
            <button onclick="showTestKitsTable()" id="btnTestKits" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="M10 14.5 14 9.5"></path><path d="M14 9.5 18 14.5"></path><path d="M14 9.5 14 14.5"></path><path d="M10 14.5 10 9.5"></path><path d="M12 14.5 12 19.5"></path><path d="M10 19.5 14 19.5"></path><path d="M17 3.5 7 3.5"></path><path d="M17 3.5 14 9.5"></path><path d="M7 3.5 10 9.5"></path><path d="M17 3.5 19 5.5"></path><path d="M7 3.5 5 5.5"></path></svg>
                Test Kits
            </button>
            <button onclick="showMedsTable()" id="btnMeds" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="M10.5 20.5h.281c.469 0 .857-.34 1.045-.83a5 5 0 0 1 8.962-1.912c.311.37.7.62 1.145.62H21"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                Preventive Medication
            </button>
        </div>

        <!-- TEST KITS ORDERS TABLE -->
        <div id="testKitsTableSection" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Test Kit Orders</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Track and manage test kit deliveries</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-brand-red text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Patient Code</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Order ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Test Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Count</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Delivery Address</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Order Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Delivery Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="testKitsOrdersBody" class="bg-white divide-y divide-gray-100">
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MEDICATION ORDERS TABLE -->
        <div id="medsTableSection" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden" style="display: none;">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Preventive Medication Orders</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Track and manage medication deliveries</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-brand-red text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Patient Code</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Order ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Medication Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Count</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Delivery Address</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Order Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Delivery Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="medsOrdersBody" class="bg-white divide-y divide-gray-100">
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Edit Order Modal -->
<div id="editOrderModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl w-full max-w-md mx-4 overflow-hidden">
        <div class="bg-brand-red text-white px-6 py-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold">Update Delivery Status</h3>
                <button onclick="closeEditModal()" class="text-white hover:text-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Order ID</label>
                    <p id="modalOrderId" class="text-sm text-gray-900 bg-gray-50 p-2 rounded-lg"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Patient Code</label>
                    <p id="modalPatientCode" class="text-sm text-gray-900 bg-gray-50 p-2 rounded-lg"></p>
                </div>
                <div>
                    <label for="deliveryStatus" class="block text-sm font-medium text-gray-700 mb-2">Delivery Status</label>
                    <select id="deliveryStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-red focus:border-transparent">
                        <option value="pending">Pending</option>
                        <option value="started_delivery">Started Delivery</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div>
                    <label for="deliveryDate" class="block text-sm font-medium text-gray-700 mb-2">Delivery Date</label>
                    <input type="date" id="deliveryDate" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-red focus:border-transparent">
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button onclick="closeEditModal()" class="flex-1 px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Cancel</button>
                <button onclick="saveOrderUpdate()" class="flex-1 px-4 py-2 bg-brand-red text-white rounded-lg hover:bg-brand-red/90 transition-colors">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Print Order Modal -->
<div id="printOrderModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl w-full max-w-4xl mx-4 overflow-hidden max-h-[90vh] overflow-y-auto">
        <div class="bg-brand-red text-white px-6 py-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold">Order Details - <span id="modalOrderTitle"></span></h3>
                <button onclick="closePrintModal()" class="text-white hover:text-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
        </div>
        <div class="p-6">
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Order Information -->
                    <div class="bg-white p-4 rounded-lg border">
                        <h4 class="text-lg font-bold text-brand-red mb-4">Order Information</h4>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="font-medium">Order ID:</span>
                                <span id="modalOrderId"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium">Patient Code:</span>
                                <span id="modalPatientCode"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium" id="modalItemLabel">Test Type:</span>
                                <span id="modalItemType"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium">Quantity:</span>
                                <span id="modalQuantity"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Details -->
                    <div class="bg-white p-4 rounded-lg border">
                        <h4 class="text-lg font-bold text-brand-red mb-4">Delivery Details</h4>
                        <div class="space-y-3">
                            <div>
                                <span class="font-medium">Delivery Address:</span>
                                <div class="mt-1 text-sm" id="modalAddress"></div>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium">Order Date:</span>
                                <span id="modalOrderDate"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium">Delivery Date:</span>
                                <span id="modalDeliveryDate"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="font-medium">Status:</span>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" id="modalStatus"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button onclick="downloadAsPDF()" class="flex-1 px-4 py-2 bg-brand-red text-white rounded-lg hover:bg-brand-red/90 transition-colors font-medium">
                    Download as PDF
                </button>
                <button onclick="closePrintModal()" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentEditId = null;
    let currentEditType = null; // 'test_kit' or 'med'

    // Load initial data
    document.addEventListener('DOMContentLoaded', function() {
        loadStats();
        loadTestKitsOrders();
    });

    function loadStats() {
        let testKitStats = { total: 0, pending: 0, delivered: 0 };
        let medsStats = { total: 0, pending: 0, delivered: 0 };

        // Load test kit stats
        fetch('/project/controllers/ngoadmin/order_tracking.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_stats'
        })
        .then(response => response.json())
        .then(data => {
            testKitStats = data;
            document.getElementById('testKitsTotal').textContent = data.total || 0;
            updateCombinedStats(testKitStats, medsStats);
        })
        .catch(error => console.error('Error loading test kit stats:', error));

        // Load meds stats
        fetch('/project/controllers/ngoadmin/order_tracking.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_meds_stats'
        })
        .then(response => response.json())
        .then(data => {
            medsStats = data;
            document.getElementById('medsTotal').textContent = data.total || 0;
            updateCombinedStats(testKitStats, medsStats);
        })
        .catch(error => console.error('Error loading meds stats:', error));
    }

    function updateCombinedStats(testKitStats, medsStats) {
        const totalPending = (testKitStats.pending || 0) + (medsStats.pending || 0);
        const totalDelivered = (testKitStats.delivered || 0) + (medsStats.delivered || 0);

        document.getElementById('pendingTotal').textContent = totalPending;
        document.getElementById('deliveredTotal').textContent = totalDelivered;
    }

    function showTestKitsTable() {
        document.getElementById('testKitsTableSection').style.display = 'block';
        document.getElementById('medsTableSection').style.display = 'none';
        document.getElementById('btnTestKits').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md';
        document.getElementById('btnMeds').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        loadTestKitsOrders();
    }

    function showMedsTable() {
        document.getElementById('testKitsTableSection').style.display = 'none';
        document.getElementById('medsTableSection').style.display = 'block';
        document.getElementById('btnTestKits').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        document.getElementById('btnMeds').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md';
        loadMedsOrders();
    }

    function loadTestKitsOrders() {
        fetch('/project/controllers/ngoadmin/order_tracking.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_orders'
        })
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('testKitsOrdersBody');
            tbody.innerHTML = '';

            data.forEach(order => {
                const statusClass = getStatusClass(order.delivery_status);
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${order.patient_code}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${order.order_id}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${order.test_type}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${order.count}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 max-w-xs truncate" title="${order.delivery_address}">${order.delivery_address}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${order.order_date}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${order.delivery_date || '-'}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${statusClass}">${order.delivery_status.replace('_', ' ')}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="openEditModal(${order.id}, 'test_kit', '${order.order_id}', '${order.patient_code}', '${order.delivery_status}', '${order.delivery_date || ''}')" class="text-brand-red hover:text-brand-red/80 font-medium">Edit</button>
                        ${order.delivery_status === 'pending' ? `<button onclick="deleteOrder(${order.id}, 'test_kit')" class="ml-2 text-red-600 hover:text-red-800 font-medium">Delete</button>` : ''}
                        <button onclick="openPrintModal(${order.id}, 'test_kit', '${order.order_id}', '${order.patient_code}', '${order.test_type}', ${order.count}, '${order.delivery_address}', '${order.order_date}', '${order.delivery_date || ''}', '${order.delivery_status}')" class="ml-2 text-blue-600 hover:text-blue-800 font-medium">Print</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(error => console.error('Error loading test kit orders:', error));
    }

    function loadMedsOrders() {
        fetch('/project/controllers/ngoadmin/order_tracking.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_meds_orders'
        })
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('medsOrdersBody');
            tbody.innerHTML = '';

            data.forEach(order => {
                const statusClass = getStatusClass(order.delivery_status);
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${order.patient_code}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${order.order_id}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${order.medication_name}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${order.count}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 max-w-xs truncate" title="${order.delivery_address}">${order.delivery_address}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${order.order_date}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${order.delivery_date || '-'}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${statusClass}">${order.delivery_status.replace('_', ' ')}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="openEditModal(${order.id}, 'med', '${order.order_id}', '${order.patient_code}', '${order.delivery_status}', '${order.delivery_date || ''}')" class="text-brand-red hover:text-brand-red/80 font-medium">Edit</button>
                        ${order.delivery_status === 'pending' ? `<button onclick="deleteOrder(${order.id}, 'med')" class="ml-2 text-red-600 hover:text-red-800 font-medium">Delete</button>` : ''}
                        <button onclick="openPrintModal(${order.id}, 'med', '${order.order_id}', '${order.patient_code}', '${order.medication_name}', ${order.count}, '${order.delivery_address}', '${order.order_date}', '${order.delivery_date || ''}', '${order.delivery_status}')" class="ml-2 text-blue-600 hover:text-blue-800 font-medium">Print</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(error => console.error('Error loading medication orders:', error));
    }

    function getStatusClass(status) {
        switch(status) {
            case 'pending': return 'bg-yellow-100 text-yellow-800';
            case 'started_delivery': return 'bg-blue-100 text-blue-800';
            case 'delivered': return 'bg-green-100 text-green-800';
            case 'cancelled': return 'bg-red-100 text-red-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    }

    function openEditModal(id, type, orderId, patientCode, status, deliveryDate) {
        currentEditId = id;
        currentEditType = type;
        document.getElementById('modalOrderId').textContent = orderId;
        document.getElementById('modalPatientCode').textContent = patientCode;
        document.getElementById('deliveryStatus').value = status;
        document.getElementById('deliveryDate').value = deliveryDate;
        document.getElementById('editOrderModal').style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('editOrderModal').style.display = 'none';
        currentEditId = null;
        currentEditType = null;
    }

    function saveOrderUpdate() {
        const deliveryStatus = document.getElementById('deliveryStatus').value;
        const deliveryDate = document.getElementById('deliveryDate').value;

        const action = currentEditType === 'test_kit' ? 'update_order' : 'update_med_order';

        fetch('/project/controllers/ngoadmin/order_tracking.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=${action}&id=${currentEditId}&delivery_status=${deliveryStatus}&delivery_date=${deliveryDate}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeEditModal();
                loadStats();
                if (currentEditType === 'test_kit') {
                    loadTestKitsOrders();
                } else {
                    loadMedsOrders();
                }
            } else {
                alert('Failed to update order: ' + (data.error || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error updating order:', error);
            alert('Error updating order');
        });
    }

    function deleteOrder(id, type) {
        if (!confirm('Are you sure you want to cancel this order?')) return;

        const action = type === 'test_kit' ? 'delete_order' : 'delete_med_order';

        fetch('/project/controllers/ngoadmin/order_tracking.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=${action}&id=${id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadStats();
                if (type === 'test_kit') {
                    loadTestKitsOrders();
                } else {
                    loadMedsOrders();
                }
            } else {
                alert('Failed to delete order: ' + (data.error || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error deleting order:', error);
            alert('Error deleting order');
        });
    }

    function downloadPDF(id, type) {
        console.log('downloadPDF called with id:', id, 'type:', type);
        // Open the printable order details page in a new tab
        const url = '/project/views/ngoadmin/print_order.php?id=' + encodeURIComponent(id) + '&type=' + encodeURIComponent(type);
        console.log('Opening URL:', url);
        window.open(url, '_blank');
    }

    function openPrintModal(id, type, orderId, patientCode, itemType, quantity, address, orderDate, deliveryDate, status) {
        // Set modal title
        const title = type === 'test_kit' ? 'Test Kit Order' : 'Medication Order';
        document.getElementById('modalOrderTitle').textContent = title;

        // Fill modal data
        document.getElementById('modalOrderId').textContent = orderId;
        document.getElementById('modalPatientCode').textContent = patientCode;
        document.getElementById('modalItemLabel').textContent = type === 'test_kit' ? 'Test Type:' : 'Medication:';
        document.getElementById('modalItemType').textContent = itemType;
        document.getElementById('modalQuantity').textContent = quantity;
        document.getElementById('modalAddress').textContent = address;
        document.getElementById('modalOrderDate').textContent = orderDate;
        document.getElementById('modalDeliveryDate').textContent = deliveryDate || 'Not delivered';

        // Set status with appropriate styling
        const statusElement = document.getElementById('modalStatus');
        statusElement.textContent = status.replace('_', ' ');
        statusElement.className = 'inline-flex px-2 py-1 text-xs font-semibold rounded-full ' + getStatusClass(status);

        // Store order data for PDF download
        window.currentOrderData = {
            id: id,
            type: type,
            orderId: orderId,
            patientCode: patientCode,
            itemType: itemType,
            quantity: quantity,
            address: address,
            orderDate: orderDate,
            deliveryDate: deliveryDate || 'Not delivered',
            status: status
        };

        // Show modal
        document.getElementById('printOrderModal').style.display = 'flex';
    }

    function closePrintModal() {
        document.getElementById('printOrderModal').style.display = 'none';
        window.currentOrderData = null;
    }

    function downloadAsPDF() {
        if (!window.currentOrderData) return;

        // Open the printable order details page in a new tab for PDF download
        const url = '/project/views/ngoadmin/print_order.php?id=' + encodeURIComponent(window.currentOrderData.id) + '&type=' + encodeURIComponent(window.currentOrderData.type);
        window.open(url, '_blank');
    }

    function toggleSidebar() {
        // Implementation for sidebar toggle
    }
</script>

<?php
// Include footer if needed
?>