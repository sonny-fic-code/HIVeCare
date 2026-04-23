<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: /project/index/login.php');
    exit;
}
include 'header.php';
?>

<!-- Main Dashboard Content -->
<div class="flex min-h-screen pt-16">
    <!-- Sidebar -->
    <div class="hidden lg:block">
        <aside class="fixed left-0 top-14 sm:top-16 bottom-0 z-20 w-72 bg-brand-red text-white border-r border-brand-red-dark shadow-xl flex flex-col transition-all duration-300 ease-in-out">
            <button class="absolute -right-3 top-6 w-7 h-7 bg-brand-red-dark border border-brand-red-light rounded-full shadow-lg flex items-center justify-center text-gray-300 hover:text-brand-gold hover:scale-110 transition-all duration-200 z-50" title="Collapse sidebar" onclick="toggleSidebar()">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left w-4 h-4" id="sidebar-toggle-icon"><path d="m15 18-6-6 6-6"></path></svg>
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
                        <p class="text-sm font-bold text-white truncate"><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?></p>
                        <p class="text-xs text-gray-400 truncate"><?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'user@example.com'; ?></p>
                        <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-brand-gold/20 text-brand-gold uppercase tracking-wide">PATIENT</span>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-2 sm:p-3 space-y-1 overflow-y-auto scrollbar-thin scrollbar-thumb-white/10 hover:scrollbar-thumb-white/20">
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-brand-gold" href="/project/views/patient/index.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width:180px;opacity:1;overflow:hidden;">Dashboard</span>
                    </a>
                </div>
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-brand-gold" href="/project/views/patient/doc_appointments.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width:180px;opacity:1;overflow:hidden;">Doc Appointments</span>
                    </a>
                </div>
                <!-- Counselling (Active) -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold" href="/project/views/patient/counselling.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width:180px;opacity:1;overflow:hidden;">Counselling</span>
                    </a>
                </div>
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-brand-gold" href="/project/views/patient/request_test_kits.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-syringe w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold"><path d="m18 2 4 4"></path><path d="m17 7 3-3"></path><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"></path><path d="m9 11 4 4"></path><path d="m5 19-3 3"></path><path d="m14 4 6 6"></path></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width:180px;opacity:1;overflow:hidden;">Testings</span>
                    </a>
                </div>
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-brand-gold" href="/project/views/patient/preventive_medication.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-pill w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold"><g><path d="M4 12a4 4 0 0 1 4-4h4v8H8a4 4 0 0 1-4-4Z" fill="currentColor"/><path d="M20 12a4 4 0 0 0-4-4h-4v8h4a4 4 0 0 0 4-4Z" fill="none" stroke="currentColor" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="16" stroke="currentColor"/></g></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width:180px;opacity:1;overflow:hidden;">Preventive Medication</span>
                    </a>
                </div>
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-brand-gold" href="/project/views/patient/records.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" x2="8" y1="13" y2="13" stroke="currentColor"></line><line x1="16" x2="8" y1="17" y2="17" stroke="currentColor"></line><line x1="10" x2="8" y1="9" y2="9" stroke="currentColor"></line></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap text-brand-gold" style="max-width:180px;opacity:1;overflow:hidden;">Prescriptions</span>
                    </a>
                </div>
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-brand-gold" href="/project/views/patient/results.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-list w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><line x1="8" x2="16" y1="10" y2="10" stroke="currentColor"></line><line x1="8" x2="16" y1="14" y2="14" stroke="currentColor"></line><line x1="8" x2="16" y1="18" y2="18" stroke="currentColor"></line></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap text-brand-gold" style="max-width:180px;opacity:1;overflow:hidden;">Test Results</span>
                    </a>
                </div>
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-brand-gold" href="/project/views/patient/feedback.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap text-brand-gold" style="max-width:180px;opacity:1;overflow:hidden;">Feedback</span>
                    </a>
                </div>
            </nav>

            <!-- Bottom -->
            <div class="border-t border-white/10 bg-black/20 p-2 sm:p-3 space-y-1">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all" href="/project/index/help.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-help-circle w-5 h-5"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><path d="M12 17h.01"></path></svg>
                    <span class="ml-3 text-sm font-medium whitespace-nowrap" style="max-width:150px;opacity:1;overflow:hidden;transition:300ms;">Help &amp; Support</span>
                </a>
            </div>
        </aside>
    </div>

    <!-- Main Content -->
    <main class="flex-1 transition-all duration-300 ease-in-out min-h-[calc(100vh-4rem)] w-full lg:ml-72">
        <div class="max-w-10xl mx-auto">
            <!-- Fixed Header Bar -->
            <div class="hidden sm:block fixed top-16 right-0 z-20 bg-white border-b border-gray-200 left-0 lg:left-72" style="transition:left 300ms cubic-bezier(0.4,0,0.2,1);">
                <div class="px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-1 h-8 rounded-full bg-gradient-to-b from-brand-red to-brand-red-light"></div>
                            <div>
                                <h1 class="text-xl sm:text-2xl font-bold text-brand-red">My Counselling Sessions</h1>
                                <p class="text-sm text-gray-500">Manage your counselling sessions</p>
                            </div>
                        </div>
                        <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-brand-red/10 text-brand-red border border-brand-red/20">PATIENT Dashboard</span>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="relative p-3 sm:p-4 md:p-6 lg:p-8 min-h-[calc(100vh-4rem)]" style="margin-top:100px;">
                <div class="w-full" style="opacity:1;">
                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <div class="bg-brand-red text-white rounded-lg p-4 shadow-sm">
                            <div class="text-2xl font-bold" id="upcomingSessions">0</div>
                            <div class="text-sm opacity-90">Upcoming Sessions</div>
                        </div>
                        <div class="bg-brand-red text-white rounded-lg p-4 shadow-sm">
                            <div class="text-2xl font-bold" id="completedSessions">0</div>
                            <div class="text-sm opacity-90">Completed Sessions</div>
                        </div>
                        <div class="bg-brand-red text-white rounded-lg p-4 shadow-sm">
                            <div class="text-2xl font-bold" id="cancelledSessions">0</div>
                            <div class="text-sm opacity-90">Cancelled Sessions</div>
                        </div>
                        <div class="bg-brand-red text-white rounded-lg p-4 shadow-sm">
                            <div class="text-2xl font-bold" id="noShowSessions">0</div>
                            <div class="text-sm opacity-90">No-Show Count</div>
                        </div>
                    </div>

                    <!-- Sessions Table -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-brand-red">Counselling Sessions</h3>
                            <button class="bg-brand-red text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-brand-red-dark transition-colors" onclick="openNewSessionModal()">
                                + New Session
                            </button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-brand-red text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Counsellor Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Time</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Mode</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="sessionsTableBody" class="bg-white divide-y divide-gray-200">
                                    <!-- rows loaded via JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- ── New Session Modal (4-step wizard) ──────────────────────────────── -->
<div id="newSessionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl shadow-xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto flex flex-col">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-100">
            <div>
                <h3 class="text-xl font-bold text-gray-900">Book Counselling Session</h3>
                <p class="text-sm text-gray-500 mt-1">Step <span id="csCurrentStepNum">1</span> of 4</p>
            </div>
            <button onclick="closeNewSessionModal()" class="text-gray-400 hover:text-gray-600 transition-colors p-2 hover:bg-gray-100 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <!-- Progress bar -->
        <div class="w-full bg-gray-100 h-1.5">
            <div id="csProgressBar" class="bg-brand-red h-1.5 transition-all duration-300" style="width:25%"></div>
        </div>

        <form id="newSessionForm" class="flex-1 flex flex-col overflow-hidden">
            <div class="p-6 overflow-y-auto flex-1">

                <!-- Step 1: Problem Area -->
                <div id="csStep1" class="cs-step">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Select Problem Area</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        <button type="button" class="cs-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-area="hiv">
                            <div class="flex-1"><span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">HIV/AIDS Counselling</span></div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 flex items-center justify-center"><div class="cs-dot w-2 h-2 rounded-full bg-brand-red opacity-0 transition-opacity"></div></div>
                        </button>
                        <button type="button" class="cs-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-area="mental">
                            <div class="flex-1"><span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Mental Health Counselling</span></div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 flex items-center justify-center"><div class="cs-dot w-2 h-2 rounded-full bg-brand-red opacity-0 transition-opacity"></div></div>
                        </button>
                        <button type="button" class="cs-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-area="emotional">
                            <div class="flex-1"><span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Emotional Support</span></div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 flex items-center justify-center"><div class="cs-dot w-2 h-2 rounded-full bg-brand-red opacity-0 transition-opacity"></div></div>
                        </button>
                        <button type="button" class="cs-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-area="psychological">
                            <div class="flex-1"><span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Psychological Therapy</span></div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 flex items-center justify-center"><div class="cs-dot w-2 h-2 rounded-full bg-brand-red opacity-0 transition-opacity"></div></div>
                        </button>
                        <button type="button" class="cs-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-area="crisis">
                            <div class="flex-1"><span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Crisis Intervention</span></div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 flex items-center justify-center"><div class="cs-dot w-2 h-2 rounded-full bg-brand-red opacity-0 transition-opacity"></div></div>
                        </button>
                        <button type="button" class="cs-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-area="family">
                            <div class="flex-1"><span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Family Counselling</span></div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 flex items-center justify-center"><div class="cs-dot w-2 h-2 rounded-full bg-brand-red opacity-0 transition-opacity"></div></div>
                        </button>
                        <button type="button" class="cs-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-area="other">
                            <div class="flex-1"><span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Other</span></div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 flex items-center justify-center"><div class="cs-dot w-2 h-2 rounded-full bg-brand-red opacity-0 transition-opacity"></div></div>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Counsellor Selection -->
                <div id="csStep2" class="cs-step hidden">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Select Your Counsellor</h4>
                    <div id="csCounsellorsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
                    <div id="csNoCounsellors" class="hidden text-center py-8 text-gray-500 bg-gray-50 rounded-lg"><p>No counsellors found for this area.</p></div>
                </div>

                <!-- Step 3: Date & Time -->
                <div id="csStep3" class="cs-step hidden">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Select Date &amp; Time</h4>
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Date</label>
                            <input type="date" id="csSessionDate" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent transition-all">
                            <p class="text-xs text-gray-500 mt-2">Select a future date to see available slots.</p>
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Available Time Slots</label>
                            <div id="csTimeSlots" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3"></div>
                            <div id="csNoSlots" class="hidden mt-4 text-center py-6 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                                <p class="text-gray-500 text-sm">Select a date to view available slots.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Mode -->
                <div id="csStep4" class="cs-step hidden">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Consultation Mode</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <button type="button" class="cs-mode-card group p-6 bg-white border-2 border-gray-100 rounded-xl hover:border-brand-red hover:shadow-lg transition-all duration-200 text-center" data-mode="online">
                            <div class="w-16 h-16 mx-auto bg-blue-50 rounded-full flex items-center justify-center mb-4 group-hover:bg-brand-red/10 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600 group-hover:text-brand-red transition-colors"><path d="M15.9 11.15 21 15"/><path d="M15.9 12.85 21 9"/><rect width="18" height="18" x="3" y="21" rx="2" transform="rotate(-90 3 21)"/></svg>
                            </div>
                            <h5 class="font-bold text-gray-900 text-lg mb-1">Video Call</h5>
                            <p class="text-sm text-gray-500">Connect via secure video link</p>
                        </button>
                        <button type="button" class="cs-mode-card group p-6 bg-white border-2 border-gray-100 rounded-xl hover:border-brand-red hover:shadow-lg transition-all duration-200 text-center" data-mode="in-person">
                            <div class="w-16 h-16 mx-auto bg-green-50 rounded-full flex items-center justify-center mb-4 group-hover:bg-brand-red/10 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600 group-hover:text-brand-red transition-colors"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <h5 class="font-bold text-gray-900 text-lg mb-1">Call Back</h5>
                            <p class="text-sm text-gray-500">Request a phone call back</p>
                        </button>
                    </div>
                    <div id="csVideoField" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Video Call Link <span class="text-red-500">*</span></label>
                        <input type="url" id="csVideoLink" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent" placeholder="https://meet.google.com/...">
                        <p class="text-xs text-gray-500 mt-2">Paste your meeting link.</p>
                    </div>
                    <div id="csCallbackField" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Your Phone Number <span class="text-red-500">*</span></label>
                        <input type="tel" id="csCallbackNumber" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent" placeholder="+1234567890">
                        <p class="text-xs text-gray-500 mt-2">We will call you at this number.</p>
                    </div>
                </div>

                <!-- Hidden inputs -->
                <input type="hidden" id="csSelectedArea" name="area">
                <input type="hidden" id="csSelectedCounsellorId" name="counsellor_id">
                <input type="hidden" id="csSelectedTime" name="session_time">
                <input type="hidden" id="csSelectedMode" name="mode">
            </div>

            <!-- Footer -->
            <div class="p-6 border-t border-gray-100 flex justify-between items-center bg-gray-50 rounded-b-xl">
                <button type="button" id="csPrevBtn" class="hidden px-6 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-medium hover:bg-gray-100 transition-colors" onclick="csPrevStep()">Previous</button>
                <div class="flex-1"></div>
                <button type="button" id="csNextBtn" class="px-8 py-2.5 rounded-xl bg-brand-red text-white font-bold hover:bg-brand-red/90 transition-all shadow-lg disabled:opacity-50 disabled:cursor-not-allowed" onclick="csNextStep()" disabled>Proceed</button>
                <button type="submit" id="csSubmitBtn" class="hidden px-8 py-2.5 rounded-xl bg-brand-red text-white font-bold hover:bg-brand-red/90 transition-all shadow-lg">Book Session</button>
            </div>
        </form>
    </div>
</div>

<!-- ── Delete Confirm Modal ──────────────────────────────────────────── -->
<div id="deleteSessionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full mx-4 overflow-hidden">
        <div class="flex flex-col items-center pt-8 pb-4 px-6">
            <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 text-center">Cancel Session?</h3>
            <p class="text-sm text-gray-500 text-center mt-2 leading-relaxed">
                Are you sure you want to cancel this counselling session?<br>
                <span class="font-semibold text-brand-red">This action cannot be undone.</span>
            </p>
        </div>
        <div class="flex items-center gap-3 px-6 pb-6 pt-2">
            <button id="deleteSessionNo"  class="flex-1 px-5 py-3 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition-colors">No, Keep It</button>
            <button id="deleteSessionYes" class="flex-1 px-5 py-3 rounded-xl bg-brand-red text-white text-sm font-bold hover:bg-brand-red/90 transition-all shadow-lg hover:shadow-brand-red/30 disabled:opacity-50 disabled:cursor-not-allowed">Yes, Cancel It</button>
        </div>
    </div>
</div>

<!-- ── Edit Session Modal ────────────────────────────────────────────── -->
<div id="editSessionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold">Edit Session</h3>
                <p class="text-sm opacity-80 mt-0.5">Only scheduled sessions can be edited</p>
            </div>
            <button onclick="closeEditSessionModal()" class="text-white/70 hover:text-white hover:bg-white/20 transition-colors p-2 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <form id="editSessionForm" class="p-6 space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Session Date</label>
                <input type="date" id="editSessionDate" name="session_date"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent transition-all" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Session Time</label>
                <input type="time" id="editSessionTime" name="session_time"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent transition-all" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Consultation Mode</label>
                <select id="editSessionMode" name="mode"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent transition-all">
                    <option value="online">Video Call</option>
                    <option value="in-person">Call Back</option>
                </select>
            </div>
            <div id="editVideoField">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Video Call Link <span class="text-red-500">*</span></label>
                <input type="url" id="editVideoLink" name="video_link"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent transition-all"
                    placeholder="https://meet.google.com/...">
            </div>
            <div id="editCallbackField" class="hidden">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Your Phone Number <span class="text-red-500">*</span></label>
                <input type="tel" id="editCallbackNumber" name="callback_number"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent transition-all"
                    placeholder="+1234567890">
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100">
                <button type="button" onclick="closeEditSessionModal()"
                    class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Cancel</button>
                <button type="submit" id="editSessionSaveBtn"
                    class="px-7 py-2.5 rounded-xl bg-brand-red text-white text-sm font-bold hover:bg-brand-red/90 transition-all shadow-lg hover:shadow-brand-red/30 disabled:opacity-50 disabled:cursor-not-allowed">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// ── Sidebar toggle ──────────────────────────────────────────────────────
function toggleSidebar() {
    const sidebar = document.querySelector('aside');
    const icon    = document.getElementById('sidebar-toggle-icon');
    if (sidebar.classList.contains('sidebar-collapsed')) {
        sidebar.classList.remove('sidebar-collapsed');
        icon.innerHTML = '<path d="m15 18-6-6 6-6"></path>';
    } else {
        sidebar.classList.add('sidebar-collapsed');
        icon.innerHTML = '<path d="m9 18 6-6-6-6"></path>';
    }
}

// ── Toast ───────────────────────────────────────────────────────────────
function showToast(message, type = 'success') {
    const existing = document.getElementById('csToast');
    if (existing) existing.remove();
    const colors = type === 'success' ? 'bg-green-600 text-white' : 'bg-red-600 text-white';
    const icon   = type === 'success'
        ? '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>'
        : '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';
    const toast = document.createElement('div');
    toast.id = 'csToast';
    toast.className = `fixed bottom-6 right-6 z-[9999] flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-2xl ${colors} text-sm font-semibold transition-all duration-300 opacity-0 translate-y-4`;
    toast.innerHTML = `${icon}<span>${message}</span>`;
    document.body.appendChild(toast);
    requestAnimationFrame(() => { toast.style.opacity = '1'; toast.style.transform = 'translateY(0)'; });
    setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateY(1rem)'; setTimeout(() => toast.remove(), 300); }, 3500);
}

// ── Helpers ─────────────────────────────────────────────────────────────
function getStatusClass(status) {
    switch (status) {
        case 'scheduled': return 'bg-green-100 text-green-800';
        case 'completed': return 'bg-blue-100 text-blue-800';
        case 'cancelled': return 'bg-red-100 text-red-800';
        default:          return 'bg-gray-100 text-gray-800';
    }
}
function formatMode(mode) {
    if (mode === 'online')    return 'Video Call';
    if (mode === 'in-person') return 'Call Back';
    return mode;
}

// ── Load sessions ────────────────────────────────────────────────────────
async function loadSessions() {
    try {
        const res    = await fetch('/project/controllers/patient/counselling.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'get_sessions' })
        });
        const result = await res.json();
        if (result.success) {
            updateStats(result.statistics);
            renderTable(result.sessions);
        } else {
            document.getElementById('sessionsTableBody').innerHTML =
                '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Failed to load sessions.</td></tr>';
        }
    } catch (e) {
        console.error(e);
        document.getElementById('sessionsTableBody').innerHTML =
            '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Network error.</td></tr>';
    }
}

function updateStats(stats) {
    if (!stats) return;
    document.getElementById('upcomingSessions').textContent  = stats.upcoming  || 0;
    document.getElementById('completedSessions').textContent = stats.completed || 0;
    document.getElementById('cancelledSessions').textContent = stats.cancelled || 0;
    document.getElementById('noShowSessions').textContent    = stats.no_show   || 0;
}

function renderTable(sessions) {
    const tbody = document.getElementById('sessionsTableBody');
    if (!sessions || sessions.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No sessions found</td></tr>';
        return;
    }
    const esc = v => String(v || '').replace(/&/g,'&amp;').replace(/"/g,'&quot;');
    tbody.innerHTML = sessions.map(s => {
        const isScheduled = s.status === 'scheduled';
        const rawTime = s.session_time_raw || s.session_time;
        const actionBtns = isScheduled ? `
            <div class="flex gap-2">
                <button class="edit-session-btn inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors"
                    data-session-id="${s.session_id}"
                    data-date="${esc(s.session_date)}"
                    data-time="${esc(rawTime)}"
                    data-mode="${esc(s.mode)}"
                    data-video="${esc(s.video_link)}"
                    data-callback="${esc(s.callback_number)}"
                    title="Edit session">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit
                </button>
                <button onclick="deleteSession(${s.session_id})"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-brand-red border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors"
                    title="Delete session">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                    Delete
                </button>
            </div>` : `<span class="text-xs text-gray-400 italic">—</span>`;

        return `
        <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">${s.counsellor_name}</td>
            <td class="px-6 py-4 text-sm text-gray-500">${new Date(s.session_date + 'T00:00:00').toLocaleDateString()}</td>
            <td class="px-6 py-4 text-sm text-gray-500">${s.session_time}</td>
            <td class="px-6 py-4 text-sm text-gray-500">${formatMode(s.mode)}</td>
            <td class="px-6 py-4"><span class="px-2 py-1 text-xs font-semibold rounded-full ${getStatusClass(s.status)}">${s.status}</span></td>
            <td class="px-6 py-4">${actionBtns}</td>
        </tr>`;
    }).join('');
}

// ── Edit session via event delegation ──────────────────────────────────
document.getElementById('sessionsTableBody').addEventListener('click', function(e) {
    const btn = e.target.closest('.edit-session-btn');
    if (!btn) return;
    openEditSessionModal(
        btn.dataset.sessionId,
        btn.dataset.date,
        btn.dataset.time,
        btn.dataset.mode,
        btn.dataset.video    || '',
        btn.dataset.callback || ''
    );
});

// ── 4-Step Wizard State ─────────────────────────────────────────────────
let csCurrentStep = 1;
const CS_TOTAL = 4;

function csUpdateVisibility() {
    for (let i = 1; i <= CS_TOTAL; i++) {
        document.getElementById('csStep' + i).classList.toggle('hidden', i !== csCurrentStep);
    }
    document.getElementById('csCurrentStepNum').textContent = csCurrentStep;
    document.getElementById('csProgressBar').style.width = ((csCurrentStep / CS_TOTAL) * 100) + '%';
    document.getElementById('csPrevBtn').classList.toggle('hidden', csCurrentStep === 1);
    const isLast = csCurrentStep === CS_TOTAL;
    document.getElementById('csNextBtn').classList.toggle('hidden', isLast);
    document.getElementById('csSubmitBtn').classList.toggle('hidden', !isLast);
    csValidateStep();
}

function csNextStep() { if (csCurrentStep < CS_TOTAL) { csCurrentStep++; csUpdateVisibility(); } }
function csPrevStep() { if (csCurrentStep > 1) { csCurrentStep--; csUpdateVisibility(); } }

function csValidateStep() {
    let ok = false;
    switch (csCurrentStep) {
        case 1: ok = !!document.getElementById('csSelectedArea').value; break;
        case 2: ok = !!document.getElementById('csSelectedCounsellorId').value; break;
        case 3: ok = !!document.getElementById('csSelectedTime').value && !!document.getElementById('csSessionDate').value; break;
        case 4:
            const m = document.getElementById('csSelectedMode').value;
            if (!m) { ok = false; break; }
            ok = m === 'online' ? !!document.getElementById('csVideoLink').value
                               : !!document.getElementById('csCallbackNumber').value;
            break;
    }
    document.getElementById('csNextBtn').disabled = !ok;
}

function openNewSessionModal() {
    // Reset state
    csCurrentStep = 1;
    document.getElementById('csSelectedArea').value = '';
    document.getElementById('csSelectedCounsellorId').value = '';
    document.getElementById('csSelectedTime').value = '';
    document.getElementById('csSelectedMode').value = '';
    document.getElementById('csSessionDate').value = '';
    document.getElementById('csTimeSlots').innerHTML = '';
    document.getElementById('csNoSlots').classList.remove('hidden');
    document.getElementById('csVideoLink').value = '';
    document.getElementById('csCallbackNumber').value = '';
    document.getElementById('csVideoField').classList.add('hidden');
    document.getElementById('csCallbackField').classList.add('hidden');
    document.querySelectorAll('.cs-area-btn').forEach(b => {
        b.classList.remove('border-brand-red', 'bg-white', 'shadow-md');
        b.classList.add('border-transparent');
        b.querySelector('.cs-dot').classList.remove('opacity-100');
        b.querySelector('.cs-dot').classList.add('opacity-0');
    });
    document.querySelectorAll('.cs-mode-card').forEach(c => {
        c.classList.remove('border-brand-red', 'bg-brand-red/5', 'shadow-md');
        c.classList.add('border-gray-100');
    });
    document.getElementById('csCounsellorsGrid').innerHTML = '';
    csUpdateVisibility();
    document.getElementById('newSessionModal').classList.remove('hidden');
}

function closeNewSessionModal() {
    document.getElementById('newSessionModal').classList.add('hidden');
}

// ── Step 1: Problem Area Cards ──────────────────────────────────────────
document.querySelectorAll('.cs-area-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.cs-area-btn').forEach(b => {
            b.classList.remove('border-brand-red', 'bg-white', 'shadow-md');
            b.classList.add('border-transparent');
            b.querySelector('.cs-dot').classList.remove('opacity-100');
            b.querySelector('.cs-dot').classList.add('opacity-0');
        });
        this.classList.add('border-brand-red', 'bg-white', 'shadow-md');
        this.classList.remove('border-transparent');
        this.querySelector('.cs-dot').classList.add('opacity-100');
        this.querySelector('.cs-dot').classList.remove('opacity-0');
        const area = this.dataset.area;
        document.getElementById('csSelectedArea').value = area;
        loadCounsellorsByArea(area);
        csValidateStep();
    });
});

// ── Step 2: Load Counsellors by Area ────────────────────────────────────
async function loadCounsellorsByArea(area) {
    const grid = document.getElementById('csCounsellorsGrid');
    grid.innerHTML = '<div class="col-span-full py-8 text-center"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-brand-red mx-auto"></div></div>';
    document.getElementById('csNoCounsellors').classList.add('hidden');
    try {
        const res = await fetch('/project/controllers/patient/counselling.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'get_counsellors_by_area', area })
        });
        const data = await res.json();
        grid.innerHTML = '';
        if (data.success && data.counsellors.length > 0) {
            data.counsellors.forEach(c => {
                const card = document.createElement('div');
                card.className = 'cs-counsellor-card bg-white border-2 border-transparent rounded-2xl p-4 cursor-pointer hover:shadow-xl transition-all duration-300 hover:border-brand-red/50';
                const initials = (c.full_name || '?').split(' ').map(w => w[0]).slice(0,2).join('');
                card.innerHTML = `
                    <div class="text-center">
                        <h4 class="font-bold text-gray-900 text-base mb-1">${c.full_name}</h4>
                        <p class="text-sm text-brand-red font-medium mb-2">${c.specialization || 'Counsellor'}</p>
                        <div class="bg-gray-50 rounded-lg p-2">
                            <p class="text-xs text-gray-600 font-medium">Workplace</p>
                            <p class="text-sm text-gray-800 truncate">${c.workplace || 'Not specified'}</p>
                        </div>
                    </div>`;
                card.addEventListener('click', () => csSelectCounsellor(card, c.counsellor_id));
                grid.appendChild(card);
            });
        } else {
            document.getElementById('csNoCounsellors').classList.remove('hidden');
        }
    } catch(e) {
        grid.innerHTML = '<p class="col-span-full text-center text-red-500">Error loading counsellors</p>';
    }
}

function csSelectCounsellor(card, id) {
    document.querySelectorAll('.cs-counsellor-card').forEach(c => {
        c.classList.remove('ring-2', 'ring-brand-red', 'ring-offset-2', 'bg-brand-red/5', 'border-brand-red');
        c.classList.add('border-transparent');
    });
    card.classList.remove('border-transparent');
    card.classList.add('ring-2', 'ring-brand-red', 'ring-offset-2', 'bg-brand-red/5', 'border-brand-red');
    document.getElementById('csSelectedCounsellorId').value = id;
    csValidateStep();
}

// ── Step 3: Date & Time ───────────────────────────────────────────────
document.getElementById('csSessionDate').addEventListener('change', function() {
    const cid = document.getElementById('csSelectedCounsellorId').value;
    if (cid && this.value) csLoadTimeSlots(cid, this.value);
    csValidateStep();
});

async function csLoadTimeSlots(counsellorId, date) {
    const container = document.getElementById('csTimeSlots');
    container.innerHTML = '<div class="col-span-full text-center py-4 text-gray-400">Loading availability...</div>';
    document.getElementById('csNoSlots').classList.add('hidden');
    try {
        const res = await fetch('/project/controllers/patient/counselling.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'get_available_time_slots', counsellor_id: counsellorId, session_date: date })
        });
        const data = await res.json();
        container.innerHTML = '';
        if (data.success && data.time_slots.length > 0) {
            data.time_slots.forEach(t => {
                const disp = new Date('2000-01-01T' + t).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'cs-time-slot-btn px-4 py-2 rounded-lg border border-gray-200 text-sm font-medium hover:border-brand-red hover:text-brand-red transition-all';
                btn.textContent = disp;
                btn.onclick = () => csSelectTime(btn, t);
                container.appendChild(btn);
            });
        } else {
            container.innerHTML = '<p class="col-span-full text-center text-gray-500 py-4">No slots available for this date.</p>';
        }
    } catch(e) {
        container.innerHTML = '<p class="col-span-full text-center text-red-500">Error loading slots</p>';
    }
}

function csSelectTime(btn, time) {
    document.querySelectorAll('.cs-time-slot-btn').forEach(b => {
        b.classList.remove('bg-brand-red', 'text-white', 'border-brand-red');
        b.classList.add('border-gray-200', 'text-gray-700');
    });
    btn.classList.remove('border-gray-200', 'text-gray-700');
    btn.classList.add('bg-brand-red', 'text-white', 'border-brand-red');
    document.getElementById('csSelectedTime').value = time;
    csValidateStep();
}

// ── Step 4: Mode Cards ──────────────────────────────────────────────────
document.querySelectorAll('.cs-mode-card').forEach(card => {
    card.addEventListener('click', function() {
        document.querySelectorAll('.cs-mode-card').forEach(c => {
            c.classList.remove('border-brand-red', 'bg-brand-red/5', 'shadow-md');
            c.classList.add('border-gray-100');
        });
        this.classList.remove('border-gray-100');
        this.classList.add('border-brand-red', 'bg-brand-red/5', 'shadow-md');
        const mode = this.dataset.mode;
        document.getElementById('csSelectedMode').value = mode;
        document.getElementById('csVideoField').classList.toggle('hidden', mode !== 'online');
        document.getElementById('csCallbackField').classList.toggle('hidden', mode === 'online');
        csValidateStep();
    });
});
document.getElementById('csVideoLink').addEventListener('input', csValidateStep);
document.getElementById('csCallbackNumber').addEventListener('input', csValidateStep);

// ── Submit ──────────────────────────────────────────────────────────────
document.getElementById('newSessionForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('csSubmitBtn');
    btn.disabled = true; btn.textContent = 'Booking...';
    const time = document.getElementById('csSelectedTime').value;
    const data = {
        action: 'create_session',
        counsellor_id:   document.getElementById('csSelectedCounsellorId').value,
        session_date:    document.getElementById('csSessionDate').value,
        session_time:    time.length === 5 ? time + ':00' : time,
        mode:            document.getElementById('csSelectedMode').value,
        video_link:      document.getElementById('csVideoLink').value,
        callback_number: document.getElementById('csCallbackNumber').value
    };
    try {
        const res    = await fetch('/project/controllers/patient/counselling.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data)
        });
        const result = await res.json();
        if (result.success) {
            closeNewSessionModal();
            await loadSessions();
            showToast('Session booked successfully!');
        } else {
            showToast(result.message || 'Failed to book session', 'error');
        }
    } catch(err) { showToast('Network error', 'error'); }
    finally { btn.disabled = false; btn.textContent = 'Book Session'; }
});

// Overlay click closes modal
document.getElementById('newSessionModal').addEventListener('click', e => { if (e.target === e.currentTarget) closeNewSessionModal(); });

// ── Edit Session Modal ─────────────────────────────────────────────────
let editSessionId = null;

function openEditSessionModal(sessionId, date, time, mode, videoLink, callbackNumber) {
    editSessionId = sessionId;
    // Convert H:i:s → H:i for <input type="time">
    document.getElementById('editSessionDate').value        = date;
    document.getElementById('editSessionTime').value        = time.substring(0,5);
    document.getElementById('editSessionMode').value        = mode;
    document.getElementById('editVideoLink').value          = videoLink  || '';
    document.getElementById('editCallbackNumber').value     = callbackNumber || '';
    toggleEditModeFields(mode);
    document.getElementById('editSessionModal').classList.remove('hidden');
}

function closeEditSessionModal() {
    document.getElementById('editSessionModal').classList.add('hidden');
    editSessionId = null;
}

function toggleEditModeFields(mode) {
    document.getElementById('editVideoField').classList.toggle('hidden', mode !== 'online');
    document.getElementById('editCallbackField').classList.toggle('hidden', mode === 'online');
}
document.getElementById('editSessionMode').addEventListener('change', function() { toggleEditModeFields(this.value); });

document.getElementById('editSessionForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    if (!editSessionId) return;
    const saveBtn = document.getElementById('editSessionSaveBtn');
    saveBtn.disabled = true; saveBtn.textContent = 'Saving...';
    const data = {
        action:          'update_session',
        session_id:      editSessionId,
        session_date:    document.getElementById('editSessionDate').value,
        session_time:    document.getElementById('editSessionTime').value + ':00',
        mode:            document.getElementById('editSessionMode').value,
        video_link:      document.getElementById('editVideoLink').value,
        callback_number: document.getElementById('editCallbackNumber').value
    };
    try {
        const res    = await fetch('/project/controllers/patient/counselling.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data)
        });
        const result = await res.json();
        if (result.success) {
            closeEditSessionModal();
            await loadSessions();
            showToast('Session updated successfully!');
        } else {
            showToast(result.message || 'Failed to update session', 'error');
        }
    } catch(err) { showToast('Network error', 'error'); }
    finally { saveBtn.disabled = false; saveBtn.textContent = 'Save Changes'; }
});

// ── Delete Session ─────────────────────────────────────────────────────
let pendingDeleteSessionId = null;

function deleteSession(sessionId) {
    pendingDeleteSessionId = sessionId;
    document.getElementById('deleteSessionModal').classList.remove('hidden');
}

function closeDeleteSessionModal() {
    pendingDeleteSessionId = null;
    document.getElementById('deleteSessionModal').classList.add('hidden');
}

document.getElementById('deleteSessionYes').addEventListener('click', async function() {
    if (!pendingDeleteSessionId) return;
    const sid = pendingDeleteSessionId;
    closeDeleteSessionModal();
    this.disabled = true;
    try {
        const res    = await fetch('/project/controllers/patient/counselling.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete_session', session_id: sid })
        });
        const result = await res.json();
        if (result.success) {
            await loadSessions();
            showToast('Session cancelled successfully.');
        } else {
            showToast(result.message || 'Failed to cancel session', 'error');
        }
    } catch(err) { showToast('Network error', 'error'); }
    finally { this.disabled = false; }
});
document.getElementById('deleteSessionNo').addEventListener('click', closeDeleteSessionModal);

// Overlay-click closes
document.getElementById('editSessionModal').addEventListener('click',   e => { if (e.target === e.currentTarget) closeEditSessionModal(); });
document.getElementById('deleteSessionModal').addEventListener('click', e => { if (e.target === e.currentTarget) closeDeleteSessionModal(); });

// ── Init ────────────────────────────────────────────────────────────────
(function() {
    const tbody = document.getElementById('sessionsTableBody');
    tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center">
        <div class="flex flex-col items-center gap-3">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-brand-red"></div>
            <p class="text-sm text-gray-400">Loading sessions...</p>
        </div></td></tr>`;
    loadSessions();
})();
</script>

</body>
</html>