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
                        <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'System Admin'; ?>
                    </p>
                    <p class="text-xs text-gray-400 truncate">
                        <?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'admin@healthsystem.com'; ?>
                    </p>
                    <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-brand-gold/20 text-brand-gold uppercase tracking-wide">SYSTEM ADMIN</span>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-2 sm:p-3 space-y-1 overflow-y-auto scrollbar-thin scrollbar-thumb-white/10 hover:scrollbar-thumb-white/20">
            <!-- Dashboard -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'bg-white/10 text-brand-gold font-bold transform scale-[1.02]' : 'text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]'; ?>" href="/project/views/systemadmin/index.php">
                    <?php if (basename($_SERVER['PHP_SELF']) === 'index.php'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard w-5 h-5 flex-shrink-0 transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'text-brand-gold scale-110' : 'text-gray-400 group-hover:text-brand-gold group-hover:scale-105'; ?>">
                        <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                        <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                        <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                        <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'text-brand-gold' : 'text-gray-300 group-hover:text-white'; ?>" style="max-width: 180px; opacity: 1; overflow: hidden;">Dashboard</span>
                </a>
            </div>

            <!-- Account Management -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo basename($_SERVER['PHP_SELF']) === 'account_management.php' ? 'bg-white/10 text-brand-gold font-bold transform scale-[1.02]' : 'text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]'; ?>" href="/project/views/systemadmin/account_management.php">
                    <?php if (basename($_SERVER['PHP_SELF']) === 'account_management.php'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-check w-5 h-5 flex-shrink-0 transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'account_management.php' ? 'text-brand-gold scale-110' : 'text-gray-400 group-hover:text-brand-gold group-hover:scale-105'; ?>">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <polyline points="16 11 18 13 22 9"></polyline>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'account_management.php' ? 'text-brand-gold' : 'text-gray-300 group-hover:text-white'; ?>" style="max-width: 180px; opacity: 1; overflow: hidden;">Account Management</span>
                </a>
            </div>

            <!-- Personnel Management -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo basename($_SERVER['PHP_SELF']) === 'personnel_management.php' ? 'bg-white/10 text-brand-gold font-bold transform scale-[1.02]' : 'text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]'; ?>" href="/project/views/systemadmin/personnel_management.php">
                    <?php if (basename($_SERVER['PHP_SELF']) === 'personnel_management.php'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users w-5 h-5 flex-shrink-0 transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'personnel_management.php' ? 'text-brand-gold scale-110' : 'text-gray-400 group-hover:text-brand-gold group-hover:scale-105'; ?>">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'personnel_management.php' ? 'text-brand-gold' : 'text-gray-300 group-hover:text-white'; ?>" style="max-width: 180px; opacity: 1; overflow: hidden;">Personnel Management</span>
                </a>
            </div>

            <!-- Event Management -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo basename($_SERVER['PHP_SELF']) === 'event_management.php' ? 'bg-white/10 text-brand-gold font-bold transform scale-[1.02]' : 'text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]'; ?>" href="/project/views/systemadmin/event_management.php">
                    <?php if (basename($_SERVER['PHP_SELF']) === 'event_management.php'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar w-5 h-5 flex-shrink-0 transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'event_management.php' ? 'text-brand-gold scale-110' : 'text-gray-400 group-hover:text-brand-gold group-hover:scale-105'; ?>">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect>
                        <line x1="16" x2="16" y1="2" y2="6"></line>
                        <line x1="8" x2="8" y1="2" y2="6"></line>
                        <line x1="3" x2="21" y1="10" y2="10"></line>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'event_management.php' ? 'text-brand-gold' : 'text-gray-300 group-hover:text-white'; ?>" style="max-width: 180px; opacity: 1; overflow: hidden;">Event Management</span>
                </a>
            </div>

            <!-- Content Management -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo basename($_SERVER['PHP_SELF']) === 'content_management.php' ? 'bg-white/10 text-brand-gold font-bold transform scale-[1.02]' : 'text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]'; ?>" href="/project/views/systemadmin/content_management.php">
                    <?php if (basename($_SERVER['PHP_SELF']) === 'content_management.php'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-5 h-5 flex-shrink-0 transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'content_management.php' ? 'text-brand-gold scale-110' : 'text-gray-400 group-hover:text-brand-gold group-hover:scale-105'; ?>">
                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'content_management.php' ? 'text-brand-gold' : 'text-gray-300 group-hover:text-white'; ?>" style="max-width: 180px; opacity: 1; overflow: hidden;">Content Management</span>
                </a>
            </div>

            <!-- Feedback Management -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo basename($_SERVER['PHP_SELF']) === 'feedback_management.php' ? 'bg-white/10 text-brand-gold font-bold transform scale-[1.02]' : 'text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]'; ?>" href="/project/views/systemadmin/feedback_management.php">
                    <?php if (basename($_SERVER['PHP_SELF']) === 'feedback_management.php'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-5 h-5 flex-shrink-0 transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'feedback_management.php' ? 'text-brand-gold scale-110' : 'text-gray-400 group-hover:text-brand-gold group-hover:scale-105'; ?>">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'feedback_management.php' ? 'text-brand-gold' : 'text-gray-300 group-hover:text-white'; ?>" style="max-width: 180px; opacity: 1; overflow: hidden;">Feedback Management</span>
                </a>
            </div>

            <!-- Reports and Analytics -->
            <div class="relative">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative <?php echo basename($_SERVER['PHP_SELF']) === 'reports.php' ? 'bg-white/10 text-brand-gold font-bold transform scale-[1.02]' : 'text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]'; ?>" href="/project/views/systemadmin/reports.php">
                    <?php if (basename($_SERVER['PHP_SELF']) === 'reports.php'): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bar-chart-3 w-5 h-5 flex-shrink-0 transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'reports.php' ? 'text-brand-gold scale-110' : 'text-gray-400 group-hover:text-brand-gold group-hover:scale-105'; ?>">
                        <path d="M3 3v18h18"></path>
                        <path d="M18 17V9"></path>
                        <path d="M13 17V5"></path>
                        <path d="M8 17v-3"></path>
                    </svg>
                    <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) === 'reports.php' ? 'text-brand-gold' : 'text-gray-300 group-hover:text-white'; ?>" style="max-width: 180px; opacity: 1; overflow: hidden;">Reports and Analytics</span>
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