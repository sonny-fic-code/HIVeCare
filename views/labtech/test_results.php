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
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/labtech/test_samples.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flask-conical w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"/><path d="m9 11 4 4"/><path d="m5 19-3 3"/><path d="m14 4 6 6"/>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Test Samples</span>
                    </a>
                </div>

                <!-- Test Results -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold transform scale-[1.02]" href="/project/views/labtech/test_results.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-list w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
                            <rect width="8" height="4" x="8" y="2" rx="1"></rect>
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                            <line x1="8" x2="16" y1="10" y2="10"></line>
                            <line x1="8" x2="16" y1="14" y2="14"></line>
                            <line x1="8" x2="16" y1="18" y2="18"></line>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Test Results</span>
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
                    <div><h1 class="text-2xl font-bold text-brand-red">Lab Tech Tests</h1><p class="text-sm text-gray-500">Current lab tech appointments and tests</p></div>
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
                    <p class="text-[10px] opacity-60">Total Results</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span class="text-xs font-medium opacity-80">Pending</span>
                    </div>
                    <p id="statSelfPending" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Awaiting Results</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span class="text-xs font-medium opacity-80">Facility</span>
                    </div>
                    <p id="statFacilityTotal" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Total Results</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span class="text-xs font-medium opacity-80">Completed</span>
                    </div>
                    <p id="statFacilityCompleted" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Results Sent</p>
                </div>
            </div>

            <!-- ════ BUTTONS ROW ════ -->
            <div class="flex gap-2 mb-6">
                <button onclick="showSelfTable()" id="btnSelfTable" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"/></svg>
                    Self Test Results
                </button>
                <button onclick="showFacilityTable()" id="btnFacilityTable" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Facility Based Test Results
                </button>
            </div>

            <!-- ════ SELF TESTING RESULTS TABLE ════ -->
            <div id="selfTableSection" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Self Test Results</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Manage self-test results</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-brand-red text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Patient Code</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Order ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Sample Type</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Sample Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Results</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="selfResultsBody" class="bg-white divide-y divide-gray-100">
                            <tr><td colspan="6" class="px-6 py-8 text-center"><div class="flex flex-col items-center gap-2"><div class="animate-spin rounded-full h-7 w-7 border-b-2 border-brand-red"></div><span class="text-xs text-gray-400">Loading…</span></div></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ════ FACILITY TESTING RESULTS TABLE ════ -->
            <div id="facilityTableSection" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden" style="display: none;">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Facility Based Test Results</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Manage facility test results</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-brand-red text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Patient Code</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Booking ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Sample Type</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Sample Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Results</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="facilityResultsBody" class="bg-white divide-y divide-gray-100">
                            <tr><td colspan="6" class="px-6 py-8 text-center"><div class="flex flex-col items-center gap-2"><div class="animate-spin rounded-full h-7 w-7 border-b-2 border-brand-red"></div><span class="text-xs text-gray-400">Loading…</span></div></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center">
        <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-red-600"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-2">Delete Test Result?</h3>
        <p class="text-sm text-gray-500 mb-6">This test result will be permanently deleted. This cannot be undone.</p>
        <div class="flex gap-3">
            <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Cancel</button>
            <button id="confirmDeleteBtn" class="flex-1 px-4 py-2.5 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 transition-colors">Delete</button>
        </div>
    </div>
</div>

<!-- Send Confirmation Modal -->
<div id="sendModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center">
        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600"><path d="M22 2 11 13"/><path d="m22 2-7 20-4-9-9-4 20-7z"/></svg>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-2">Send Result to Patient?</h3>
        <p class="text-sm text-gray-500 mb-6">This will send the test result to the patient and they will be able to view it in their dashboard.</p>
        <div class="flex gap-3">
            <button onclick="closeSendModal()" class="flex-1 px-4 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Cancel</button>
            <button id="confirmSendBtn" class="flex-1 px-4 py-2.5 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-700 transition-colors">Send</button>
        </div>
    </div>
</div>

<!-- File Upload Modal -->
<div id="uploadModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Upload Test Result</h3>
            <form id="uploadForm" enctype="multipart/form-data">
                <input type="hidden" name="result_id" id="uploadResultId">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select File</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-brand-red transition-colors">
                            <input type="file" name="result_file" id="resultFile" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="hidden" required>
                            <div onclick="document.getElementById('resultFile').click()" class="cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" class="mx-auto mb-2 text-gray-400">
                                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                                    <polyline points="14,2 14,8 20,8"/>
                                </svg>
                                <p class="text-sm text-gray-600">Click to select or drag file here</p>
                                <p class="text-xs text-gray-400 mt-1">PDF, JPG, PNG, DOC, DOCX (Max 10MB)</p>
                            </div>
                        </div>
                        <p id="fileName" class="text-sm text-gray-700 mt-2 hidden"></p>
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeUploadModal()" class="flex-1 py-2 px-4 border border-gray-300 rounded-lg text-gray-700">Cancel</button>
                    <button type="submit" class="flex-1 py-2 px-4 bg-brand-red text-white rounded-lg">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentView = 'self';

// Load initial data
document.addEventListener('DOMContentLoaded', function() {
    loadSelfResults();
    loadSelfStats();
    loadFacilityStats();
});

function showSelfTable() {
    document.getElementById('selfTableSection').style.display = 'block';
    document.getElementById('facilityTableSection').style.display = 'none';
    document.getElementById('btnSelfTable').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md';
    document.getElementById('btnFacilityTable').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
    currentView = 'self';
    loadSelfResults();
}

function showFacilityTable() {
    document.getElementById('selfTableSection').style.display = 'none';
    document.getElementById('facilityTableSection').style.display = 'block';
    document.getElementById('btnSelfTable').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
    document.getElementById('btnFacilityTable').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md';
    currentView = 'facility';
    loadFacilityResults();
}

function loadSelfStats() {
    fetch('../../controllers/labtech/test_results.php?action=get_self_stats', { credentials: 'include' })
        .then(response => response.json())
        .then(data => {
            document.getElementById('statSelfTotal').textContent = data.total || 0;
            document.getElementById('statSelfPending').textContent = data.pending || 0;
        });
}

function loadFacilityStats() {
    fetch('../../controllers/labtech/test_results.php?action=get_facility_stats', { credentials: 'include' })
        .then(response => response.json())
        .then(data => {
            document.getElementById('statFacilityTotal').textContent = data.total || 0;
            document.getElementById('statFacilityCompleted').textContent = data.sent || 0;
        });
}

function loadSelfResults() {
    fetch('../../controllers/labtech/test_results.php?action=get_self_results', { credentials: 'include' })
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('selfResultsBody');
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No results found</td></tr>';
            } else {
                tbody.innerHTML = data.map(result => `
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${result.patient_code}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${result.order_id}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${result.sample_type}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${result.sample_date}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${result.result_file ? `<a href="/project/uploads/results/${result.result_file}" target="_blank" class="text-blue-600 hover:text-blue-900">View File</a>` : `<button onclick="openUploadModal(${result.id})" class="text-brand-red hover:text-red-700 font-medium">Upload</button>`}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex gap-2">
                                <button onclick="sendToPatient(${result.id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-green-50 text-green-700 border border-green-200 text-xs font-semibold hover:bg-green-100 transition-colors">Send</button>
                                <button onclick="openUploadModal(${result.id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors">Edit</button>
                                <button onclick="deleteResult(${result.id}, 'self')" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors">Delete</button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }
        });
}

function loadFacilityResults() {
    fetch('../../controllers/labtech/test_results.php?action=get_facility_results', { credentials: 'include' })
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('facilityResultsBody');
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No results found</td></tr>';
            } else {
                tbody.innerHTML = data.map(result => `
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${result.patient_code}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${result.booking_id}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${result.sample_type}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${result.sample_date}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${result.result_file ? `<a href="/project/uploads/results/${result.result_file}" target="_blank" class="text-blue-600 hover:text-blue-900">View File</a>` : `<button onclick="openUploadModal(${result.id})" class="text-brand-red hover:text-red-700 font-medium">Upload</button>`}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex gap-2">
                                <button onclick="sendToPatient(${result.id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-green-50 text-green-700 border border-green-200 text-xs font-semibold hover:bg-green-100 transition-colors">Send</button>
                                <button onclick="openUploadModal(${result.id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors">Edit</button>
                                <button onclick="deleteResult(${result.id}, 'facility')" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors">Delete</button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }
        });
}

function openUploadModal(resultId) {
    document.getElementById('uploadResultId').value = resultId;
    document.getElementById('uploadForm').reset();
    document.getElementById('fileName').classList.add('hidden');
    document.getElementById('uploadModal').classList.remove('hidden');
}

function closeUploadModal() {
    document.getElementById('uploadModal').classList.add('hidden');
}

function sendToPatient(id) {
    resultToSend = id;
    document.getElementById('sendModal').classList.remove('hidden');
}

function closeSendModal() {
    document.getElementById('sendModal').classList.add('hidden');
    resultToSend = null;
}

let resultToDelete = null;
let resultToSend = null;

function deleteResult(id, type) {
    resultToDelete = { id, type };
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    resultToDelete = null;
}

// Handle actual deletion when confirmed
document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (!resultToDelete) return;

    const { id, type } = resultToDelete;
    closeDeleteModal();

    fetch(`../../controllers/labtech/test_results.php?action=delete_${type}_result&id=${id}`, {
        method: 'POST',
        credentials: 'include'
    }).then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Test result deleted successfully', 'success');
            if (type === 'self') {
                loadSelfResults();
                loadSelfStats();
            } else {
                loadFacilityResults();
                loadFacilityStats();
            }
        } else {
            showToast('Failed to delete test result', 'error');
        }
    }).catch(error => {
        showToast('Error deleting test result', 'error');
    });
});

// Handle actual sending when confirmed
document.getElementById('confirmSendBtn').addEventListener('click', function() {
    if (!resultToSend) return;

    const id = resultToSend;
    closeSendModal();

    fetch(`../../controllers/labtech/test_results.php?action=send_to_patient&id=${id}`, {
        method: 'POST',
        credentials: 'include'
    }).then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message || 'Test result sent to patient successfully', 'success');
            if (currentView === 'self') {
                loadSelfResults();
                loadSelfStats();
            } else {
                loadFacilityResults();
                loadFacilityStats();
            }
        } else {
            showToast(data.message || 'Failed to send test result', 'error');
        }
    }).catch(error => {
        showToast('Error sending test result', 'error');
    });
});

// File upload handling
document.getElementById('resultFile').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        document.getElementById('fileName').textContent = `Selected: ${file.name}`;
        document.getElementById('fileName').classList.remove('hidden');
    }
});

document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const resultId = formData.get('result_id');
    
    fetch('../../controllers/labtech/test_results.php?action=upload_result', {
        method: 'POST',
        credentials: 'include',
        body: formData
    }).then(response => response.json())
    .then(data => {
        if (data.success) {
            closeUploadModal();
            if (currentView === 'self') {
                loadSelfResults();
                loadSelfStats();
            } else {
                loadFacilityResults();
                loadFacilityStats();
            }
            showToast('Report uploaded successfully', 'success');
        } else {
            showToast('Upload failed: ' + (data.message || 'Unknown error'), 'error');
        }
    }).catch(error => {
        showToast('Upload failed: ' + error.message, 'error');
    });
});

// Toast notification function
function showToast(message, type = 'success') {
    // Create toast element if it doesn't exist
    let toast = document.getElementById('toast-notification');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'toast-notification';
        toast.className = 'fixed bottom-6 right-6 z-[9999] flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-2xl text-sm font-semibold transition-all opacity-0 translate-y-4';
        document.body.appendChild(toast);
    }

    const colors = type === 'success'
        ? 'bg-green-600 text-white'
        : type === 'error'
        ? 'bg-red-600 text-white'
        : 'bg-blue-600 text-white';

    toast.className = `fixed bottom-6 right-6 z-[9999] flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-2xl text-sm font-semibold ${colors} transition-all opacity-0 translate-y-4`;
    toast.textContent = message;

    requestAnimationFrame(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
    });

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(1rem)';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }, 3500);
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    loadSelfStats();
    loadFacilityStats();
    loadSelfResults();
});
</script>
