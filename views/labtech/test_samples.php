<?php
// Start session
session_start();

// Check if user is logged in and is a lab technician
if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'labtech') {
    header('Location: /index/login.php');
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
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-brand-gold to-yellow-600 p-[2px]">
                            <div class="w-full h-full rounded-full bg-brand-red overflow-hidden">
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
                        <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-brand-gold/20 text-brand-gold uppercase tracking-wide">LAB TECHNICIAN</span>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-2 sm:p-3 space-y-1 overflow-y-auto scrollbar-thin scrollbar-thumb-white/10 hover:scrollbar-thumb-white/20">
                <!-- Dashboard -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/labtech/index.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                            <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                            <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                            <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Dashboard</span>
                    </a>
                </div>

                <!-- Test Samples -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold transform scale-[1.02]" href="/project/views/labtech/test_samples.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flask-conical w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
                            <path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"/><path d="m9 11 4 4"/><path d="m5 19-3 3"/><path d="m14 4 6 6"/>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Test Samples</span>
                    </a>
                </div>

                <!-- Test Results -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/labtech/test_results.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-list w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <rect width="8" height="4" x="8" y="2" rx="1"></rect>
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
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/labtech/feedback.php">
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
    <main class="flex-1 lg:ml-72 min-h-screen">
        <div class="hidden sm:block fixed top-16 right-0 left-0 lg:left-72 z-20 bg-white border-b border-gray-200">
            <div class="px-6 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-1 h-8 rounded-full bg-gradient-to-b from-brand-red to-brand-red-light"></div>
                    <div><h1 class="text-2xl font-bold text-brand-red">Test Samples</h1><p class="text-sm text-gray-500">Manage laboratory test samples</p></div>
                </div>
                <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-brand-red/10 text-brand-red border border-brand-red/20">LAB TECHNICIAN Dashboard</span>
            </div>
        </div>

        <div class="p-4 md:p-8" style="margin-top:100px">

            <!-- ════ STATISTICS ROW ════ -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 mb-6">
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"/></svg>
                        <span class="text-xs font-medium opacity-80">Self Tests</span>
                    </div>
                    <p id="statSelfTotal" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Total Samples</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span class="text-xs font-medium opacity-80">Pending</span>
                    </div>
                    <p id="statSelfPending" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Awaiting Processing</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span class="text-xs font-medium opacity-80">Facility</span>
                    </div>
                    <p id="statFacilityTotal" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Total Samples</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span class="text-xs font-medium opacity-80">Completed</span>
                    </div>
                    <p id="statFacilityCompleted" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Tests Done</p>
                </div>
            </div>

            <!-- ════ BUTTONS ROW ════ -->
            <div class="flex gap-2 mb-6">
                <button onclick="showSelfTable()" id="btnSelfTable" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"/></svg>
                    Self Testing
                </button>
                <button onclick="showFacilityTable()" id="btnFacilityTable" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Facility Based Testing
                </button>
            </div>

            <!-- ════ SELF TESTING TABLE ════ -->
            <div id="selfTableSection" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Self Testing Samples</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Manage self-test samples collected</p>
                    </div>
                    <button onclick="openSelfAddModal()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-red text-white rounded-xl text-sm font-bold hover:bg-brand-red/90 transition-all shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Add Sample
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-brand-red text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Patient Code</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Order ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Test Type</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Sample Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="selfSamplesBody" class="bg-white divide-y divide-gray-100">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ════ FACILITY TESTING TABLE ════ -->
            <div id="facilityTableSection" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden" style="display: none;">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Facility Based Testing Samples</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Manage facility test samples collected</p>
                    </div>
                    <button onclick="openFacilityAddModal()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-red text-white rounded-xl text-sm font-bold hover:bg-brand-red/90 transition-all shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Add Sample
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-brand-red text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Patient Code</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Booking ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Test Type</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Sample Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="facilitySamplesBody" class="bg-white divide-y divide-gray-100">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modals for Add/Edit -->
<div id="selfAddModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Add Self Test Sample</h3>
            <form id="selfAddForm">
                <input type="hidden" name="id" id="selfEditId">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Patient Code</label>
                        <input type="text" name="patient_code" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="HIV-PAT-XXXXXX" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Order ID</label>
                        <input type="text" name="sample_code" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="1, 2, etc." required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Test Type</label>
                        <select name="test_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                            <option value="">Select Test Type</option>
                            <option value="Oral fluid based test">Oral fluid based test</option>
                            <option value="Finger Prick Blood Based self Test">Finger Prick Blood Based self Test</option>
                            <option value="Dried Blood Spot Test">Dried Blood Spot Test</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sample Date</label>
                        <input type="date" name="sample_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeSelfAddModal()" class="flex-1 py-2 px-4 border border-gray-300 rounded-lg text-gray-700">Cancel</button>
                    <button type="submit" class="flex-1 py-2 px-4 bg-brand-red text-white rounded-lg">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="facilityAddModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Add Facility Test Sample</h3>
            <form id="facilityAddForm">
                <input type="hidden" name="id" id="facilityEditId">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Patient Code</label>
                        <input type="text" name="patient_code" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="HIV-PAT-XXXXXX" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Booking ID</label>
                        <input type="text" name="booking_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="1, 2, etc." required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Test Type</label>
                        <select name="test_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                            <option value="">Select Test Type</option>
                            <option value="Viral Load Testing">Viral Load Testing</option>
                            <option value="STI Testing">STI Testing</option>
                            <option value="Hep C Testing">Hep C Testing</option>
                            <option value="Hep B Testing">Hep B Testing</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sample Date</label>
                        <input type="date" name="sample_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeFacilityAddModal()" class="flex-1 py-2 px-4 border border-gray-300 rounded-lg text-gray-700">Cancel</button>
                    <button type="submit" class="flex-1 py-2 px-4 bg-brand-red text-white rounded-lg">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentView = 'self';

function showSelfTable() {
    document.getElementById('selfTableSection').style.display = 'block';
    document.getElementById('facilityTableSection').style.display = 'none';
    document.getElementById('btnSelfTable').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md';
    document.getElementById('btnFacilityTable').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
    currentView = 'self';
    loadSelfSamples();
}

function showFacilityTable() {
    document.getElementById('selfTableSection').style.display = 'none';
    document.getElementById('facilityTableSection').style.display = 'block';
    document.getElementById('btnSelfTable').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
    document.getElementById('btnFacilityTable').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md';
    currentView = 'facility';
    loadFacilitySamples();
}

function loadSelfStats() {
    fetch('../../controllers/labtech/test_samples.php?action=get_self_stats', { credentials: 'include' })
        .then(response => response.json())
        .then(data => {
            if (data && data.success === false) {
                console.error('Error loading self stats:', data.message);
                document.getElementById('statSelfTotal').textContent = '0';
                document.getElementById('statSelfPending').textContent = '0';
            } else {
                document.getElementById('statSelfTotal').textContent = data.total || 0;
                document.getElementById('statSelfPending').textContent = data.pending || 0;
            }
        })
        .catch(error => {
            console.error('Error loading self stats:', error);
            document.getElementById('statSelfTotal').textContent = '0';
            document.getElementById('statSelfPending').textContent = '0';
        });
}

function loadFacilityStats() {
    fetch('../../controllers/labtech/test_samples.php?action=get_facility_stats', { credentials: 'include' })
        .then(response => response.json())
        .then(data => {
            if (data && data.success === false) {
                console.error('Error loading facility stats:', data.message);
                document.getElementById('statFacilityTotal').textContent = '0';
                document.getElementById('statFacilityCompleted').textContent = '0';
            } else {
                document.getElementById('statFacilityTotal').textContent = data.total || 0;
                document.getElementById('statFacilityCompleted').textContent = data.completed || 0;
            }
        })
        .catch(error => {
            console.error('Error loading facility stats:', error);
            document.getElementById('statFacilityTotal').textContent = '0';
            document.getElementById('statFacilityCompleted').textContent = '0';
        });
}

function loadSelfSamples() {
    console.log('Loading self samples...');
    fetch('../../controllers/labtech/test_samples.php?action=get_self_samples', { credentials: 'include' })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Received data:', data);
            const tbody = document.getElementById('selfSamplesBody');
            if (data && data.success === false) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">Error: ' + (data.message || 'Unknown error') + '</td></tr>';
            } else if (!data || !Array.isArray(data) || data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No samples found</td></tr>';
            } else {
                tbody.innerHTML = data.map(sample => `
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${sample.patient_code}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${sample.sample_code}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${sample.test_type}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${sample.sample_date}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="px-2 py-1 text-xs rounded-full ${getStatusClass(sample.status)}">${sample.status}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex gap-2">
                                <button onclick="editSelfSample(${sample.id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors">Edit</button>
                                <button onclick="deleteSelfSample(${sample.id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors">Delete</button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }
        })
        .catch(error => {
            console.error('Error loading self samples:', error);
            const tbody = document.getElementById('selfSamplesBody');
            tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">Error loading samples: ' + error.message + '</td></tr>';
        });
}

function loadFacilitySamples() {
    fetch('../../controllers/labtech/test_samples.php?action=get_facility_samples', { credentials: 'include' })
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('facilitySamplesBody');
            if (data && data.success === false) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">Error: ' + (data.message || 'Unknown error') + '</td></tr>';
            } else if (!data || !Array.isArray(data) || data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No samples found</td></tr>';
            } else {
                tbody.innerHTML = data.map(sample => `
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${sample.patient_code}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${sample.booking_id}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${sample.test_type}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${sample.sample_date}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="px-2 py-1 text-xs rounded-full ${getStatusClass(sample.status)}">${sample.status}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex gap-2">
                                <button onclick="editFacilitySample(${sample.id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors">Edit</button>
                                <button onclick="deleteFacilitySample(${sample.id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors">Delete</button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }
        })
        .catch(error => {
            console.error('Error loading facility samples:', error);
            const tbody = document.getElementById('facilitySamplesBody');
            tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">Error loading samples: ' + error.message + '</td></tr>';
        });
}

function getStatusClass(status) {
    switch(status) {
        case 'pending': return 'bg-yellow-100 text-yellow-800';
        case 'processing': return 'bg-blue-100 text-blue-800';
        case 'completed': return 'bg-green-100 text-green-800';
        case 'rejected': return 'bg-red-100 text-red-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

function openSelfAddModal() {
    document.getElementById('selfEditId').value = '';
    document.getElementById('selfAddForm').reset();
    document.getElementById('selfAddModal').classList.remove('hidden');
}

function closeSelfAddModal() {
    document.getElementById('selfAddModal').classList.add('hidden');
}

function openFacilityAddModal() {
    document.getElementById('facilityEditId').value = '';
    document.getElementById('facilityAddForm').reset();
    document.getElementById('facilityAddModal').classList.remove('hidden');
}

function closeFacilityAddModal() {
    document.getElementById('facilityAddModal').classList.add('hidden');
}

function editSelfSample(id) {
    fetch(`../../controllers/labtech/test_samples.php?action=get_self_samples`, { credentials: 'include' })
        .then(response => response.json())
        .then(data => {
            const sample = data.find(s => s.id == id);
            if (sample) {
                document.getElementById('selfEditId').value = sample.id;
                document.querySelector('#selfAddForm [name="patient_code"]').value = sample.patient_code;
                document.querySelector('#selfAddForm [name="sample_code"]').value = sample.sample_code;
                document.querySelector('#selfAddForm [name="test_type"]').value = sample.test_type;
                document.querySelector('#selfAddForm [name="sample_date"]').value = sample.sample_date;
                document.querySelector('#selfAddForm [name="status"]').value = sample.status;
                document.getElementById('selfAddModal').classList.remove('hidden');
            }
        });
}

function editFacilitySample(id) {
    fetch(`../../controllers/labtech/test_samples.php?action=get_facility_samples`, { credentials: 'include' })
        .then(response => response.json())
        .then(data => {
            const sample = data.find(s => s.id == id);
            if (sample) {
                document.getElementById('facilityEditId').value = sample.id;
                document.querySelector('#facilityAddForm [name="patient_code"]').value = sample.patient_code;
                document.querySelector('#facilityAddForm [name="booking_id"]').value = sample.booking_id;
                document.querySelector('#facilityAddForm [name="test_type"]').value = sample.test_type;
                document.querySelector('#facilityAddForm [name="sample_date"]').value = sample.sample_date;
                document.querySelector('#facilityAddForm [name="status"]').value = sample.status;
                document.getElementById('facilityAddModal').classList.remove('hidden');
            }
        });
}

function deleteSelfSample(id) {
    if (confirm('Are you sure you want to delete this sample?')) {
        const formData = new FormData();
        formData.append('id', id);
        fetch('../../controllers/labtech/test_samples.php?action=delete_self_sample', {
            method: 'POST',
            credentials: 'include',
            body: formData
        }).then(response => response.json()).then(data => {
            if (data.success) {
                loadSelfSamples();
                loadSelfStats();
            } else {
                alert('Error: ' + (data.message || 'Unknown error'));
            }
        });
    }
}

function deleteFacilitySample(id) {
    if (confirm('Are you sure you want to delete this sample?')) {
        const formData = new FormData();
        formData.append('id', id);
        fetch('../../controllers/labtech/test_samples.php?action=delete_facility_sample', {
            method: 'POST',
            credentials: 'include',
            body: formData
        }).then(response => response.json()).then(data => {
            if (data.success) {
                loadFacilitySamples();
                loadFacilityStats();
            } else {
                alert('Error: ' + (data.message || 'Unknown error'));
            }
        });
    }
}

// Event listeners
document.getElementById('selfAddForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const id = formData.get('id');
    const action = id ? 'update_self_sample' : 'add_self_sample';

    console.log('Submitting form with action:', action);
    console.log('Form data:', Object.fromEntries(formData));

    fetch(`../../controllers/labtech/test_samples.php?action=${action}`, {
        method: 'POST',
        credentials: 'include',
        body: formData
    }).then(response => {
        console.log('Response received:', response);
        return response.json();
    }).then(data => {
        console.log('Parsed response data:', data);
        if (data.success) {
            console.log('Success! Closing modal and refreshing table...');
            closeSelfAddModal();
            loadSelfSamples();
            loadSelfStats();
            alert('Sample added successfully! A corresponding test result entry has been created. Please check the Test Results page to upload the result file.');
        } else {
            console.log('Error response:', data);
            alert('Error: ' + (data.message || 'Unknown error'));
        }
    }).catch(error => {
        console.error('Network error:', error);
        alert('Network error: ' + error.message);
    });
});

document.getElementById('facilityAddForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const id = formData.get('id');
    const action = id ? 'update_facility_sample' : 'add_facility_sample';

    fetch(`../../controllers/labtech/test_samples.php?action=${action}`, {
        method: 'POST',
        credentials: 'include',
        body: formData
    }).then(response => response.json()).then(data => {
        if (data.success) {
            closeFacilityAddModal();
            loadFacilitySamples();
            loadFacilityStats();
            alert('Sample added successfully! A corresponding test result entry has been created. Please check the Test Results page to upload the result file.');
        } else {
            alert('Error: ' + (data.message || 'Unknown error'));
        }
    }).catch(error => {
        alert('Network error: ' + error.message);
    });
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    loadSelfStats();
    loadFacilityStats();
    loadSelfSamples();
});
</script>
