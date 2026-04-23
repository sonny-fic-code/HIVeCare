<?php
// Patient Sidebar Component
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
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
                    <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-brand-gold/20 text-brand-gold uppercase tracking-wide">PATIENT</span>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-2 sm:p-3 space-y-1 overflow-y-auto scrollbar-thin scrollbar-thumb-white/10 hover:scrollbar-thumb-white/20">
            <!-- Dashboard -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo ($currentPage === 'index') ? 'bg-white/10 text-brand-gold font-bold' : 'text-brand-gold'; ?>" href="/project/views/patient/index.php">
                    <?php if ($currentPage === 'index'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold">
                        <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                        <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                        <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                        <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Dashboard</span>
                </a>
            </div>


            <!-- Doc Appointments -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo ($currentPage === 'doc_appointments') ? 'bg-white/10 text-brand-gold font-bold' : 'text-brand-gold'; ?>" href="/project/views/patient/doc_appointments.php">
                    <?php if ($currentPage === 'doc_appointments'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold">
                        <path d="M8 2v4"></path>
                        <path d="M16 2v4"></path>
                        <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                        <path d="M3 10h18"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Doc Appointments</span>
                </a>
            </div>

            <!-- Counselling -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo ($currentPage === 'counselling') ? 'bg-white/10 text-brand-gold font-bold' : 'text-brand-gold'; ?>" href="/project/views/patient/counselling.php">
                    <?php if ($currentPage === 'counselling'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Counselling</span>
                </a>
            </div>

            <!-- Testings -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo ($currentPage === 'request_test_kits') ? 'bg-white/10 text-brand-gold font-bold' : 'text-brand-gold'; ?>" href="/project/views/patient/request_test_kits.php">
                    <?php if ($currentPage === 'request_test_kits'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-syringe w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold">
                        <path d="m18 2 4 4"></path>
                        <path d="m17 7 3-3"></path>
                        <path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"></path>
                        <path d="m9 11 4 4"></path>
                        <path d="m5 19-3 3"></path>
                        <path d="m14 4 6 6"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Testings</span>
                </a>
            </div>

            <!-- Preventive Medication -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo ($currentPage === 'preventive_medication') ? 'bg-white/10 text-brand-gold font-bold' : 'text-brand-gold'; ?>" href="/project/views/patient/preventive_medication.php">
                    <?php if ($currentPage === 'preventive_medication'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-pill w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold">
                        <g><path d="M4 12a4 4 0 0 1 4-4h4v8H8a4 4 0 0 1-4-4Z" fill="currentColor"/><path d="M20 12a4 4 0 0 0-4-4h-4v8h4a4 4 0 0 0 4-4Z" fill="none" stroke="currentColor" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="16" stroke="currentColor"/></g>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Preventive Medication</span>
                </a>
            </div>

            <!-- Medical Records -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo ($currentPage === 'records') ? 'bg-white/10 text-brand-gold font-bold' : 'text-brand-gold'; ?>" href="/project/views/patient/records.php">
                    <?php if ($currentPage === 'records'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold">
                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" x2="8" y1="13" y2="13"></line>
                        <line x1="16" x2="8" y1="17" y2="17"></line>
                        <line x1="10" x2="8" y1="9" y2="9"></line>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Prescriptions</span>
                </a>
            </div>

            <!-- Test Results -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo ($currentPage === 'results') ? 'bg-white/10 text-brand-gold font-bold' : 'text-brand-gold'; ?>" href="/project/views/patient/results.php">
                    <?php if ($currentPage === 'results'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-list w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold">
                        <rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect>
                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                        <line x1="8" x2="16" y1="10" y2="10"></line>
                        <line x1="8" x2="16" y1="14" y2="14"></line>
                        <line x1="8" x2="16" y1="18" y2="18"></line>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Test Results</span>
                </a>
            </div>

            <!-- Feedback -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo ($currentPage === 'feedback') ? 'bg-white/10 text-brand-gold font-bold transform scale-[1.02]' : 'text-brand-gold'; ?>" href="/project/views/patient/feedback.php">
                    <?php if ($currentPage === 'feedback'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-5 h-5 flex-shrink-0 transition-all duration-300 <?php echo ($currentPage === 'feedback') ? 'text-brand-gold scale-110' : 'text-gray-400 group-hover:text-brand-gold group-hover:scale-105'; ?>">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 <?php echo ($currentPage === 'feedback') ? 'text-brand-gold' : 'text-gray-300 group-hover:text-white'; ?>" style="max-width: 180px; opacity: 1; overflow: hidden;">Feedback</span>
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