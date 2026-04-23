<?php
// Start session
session_start();

// Check if user is logged in
// Check if user is logged in and is a counsellor
if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'counsellor') {
    header('Location: /project/index/login.php');
    exit;
}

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
                                <img src="/project/assets/img/counsel.jpg" alt="User Profile" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 border-2 border-brand-red rounded-full"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate"><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?></p>
                        <p class="text-xs text-gray-400 truncate"><?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'user@example.com'; ?></p>
                        <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-brand-gold/20 text-brand-gold uppercase tracking-wide">COUNSELLOR</span>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-2 sm:p-3 space-y-1 overflow-y-auto scrollbar-thin scrollbar-thumb-white/10 hover:scrollbar-thumb-white/20">
                <!-- Dashboard -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/index.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                            <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                            <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                            <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Dashboard</span>
                    </a>
                </div>

                <!-- Counselling Sessions (ACTIVE) -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold transform scale-[1.02]" href="/project/views/cousellor/sessions.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-check w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
                            <path d="M8 2v4"></path>
                            <path d="M16 2v4"></path>
                            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                            <path d="M3 10h18"></path>
                            <path d="m9 16 2 2 4-4"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Counselling Sessions</span>
                    </a>
                </div>

                <!-- My Availability -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/availability.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">My Availability</span>
                    </a>
                </div>

                <!-- Consultation Notes -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/notes.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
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
    <main class="flex-1 transition-all duration-300 ease-in-out min-h-[calc(100vh-4rem)] w-full lg:ml-72">
        <div class="max-w-10xl mx-auto">
            <!-- Header Section -->
            <div class="hidden sm:block fixed top-16 right-0 z-20 bg-white border-b border-gray-200 left-0 lg:left-72" style="transition: left 300ms cubic-bezier(0.4, 0, 0.2, 1);">
                <div class="px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-1 h-8 rounded-full bg-gradient-to-b from-brand-red to-brand-red-light"></div>
                            <div>
                                <h1 class="text-xl sm:text-2xl font-bold text-brand-red">Counselling Sessions</h1>
                                <p class="text-sm text-gray-500">Manage your counselling sessions</p>
                            </div>
                        </div>
                        <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-brand-red/10 text-brand-red border border-brand-red/20">COUNSELLOR Dashboard</span>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="relative p-3 sm:p-4 md:p-6 lg:p-8 min-h-[calc(100vh-4rem)]" style="margin-top: 20px;">
                <div class="w-full" style="opacity: 1;">
                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-4 gap-4 mb-3">
                        <!-- Today's Sessions -->
                        <div class="bg-brand-red text-white rounded-lg p-4 shadow-sm">
                            <div class="text-2xl font-bold" id="todayAppointments">0</div>
                            <div class="text-sm opacity-90">Today's Sessions</div>
                        </div>

                        <!-- Upcoming Sessions -->
                        <div class="bg-brand-red text-white rounded-lg p-4 shadow-sm">
                            <div class="text-2xl font-bold" id="upcomingAppointments">0</div>
                            <div class="text-sm opacity-90">Upcoming Sessions</div>
                        </div>

                        <!-- Completed Sessions -->
                        <div class="bg-brand-red text-white rounded-lg p-4 shadow-sm">
                            <div class="text-2xl font-bold" id="completedAppointments">0</div>
                            <div class="text-sm opacity-90">Completed Sessions</div>
                        </div>

                        <!-- Cancelled/No-show Sessions -->
                        <div class="bg-brand-red text-white rounded-lg p-4 shadow-sm">
                            <div class="text-2xl font-bold" id="cancelledAppointments">0</div>
                            <div class="text-sm opacity-90">Cancelled/No-show</div>
                        </div>
                    </div>

                    <!-- Sessions Table -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-brand-red">Session Schedule</h3>
                            <div class="flex gap-2">
                                <button class="bg-brand-red text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-brand-red-dark transition-colors" onclick="refreshAppointments()">
                                    Refresh
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-brand-red text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Patient Code</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Time</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Mode</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Contact Info</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="appointmentsTableBody" class="bg-white divide-y divide-gray-200">
                                    <!-- Sessions will be loaded here -->
                                </tbody>
                            </table>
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

    // Load sessions on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadAppointments();
    });

    // Load sessions from server
    async function loadAppointments() {
        try {
            const response = await fetch('/project/controllers/cousellor/sessions.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'get_sessions'
                })
            });

            const result = await response.json();

            if (result.success) {
                updateStatistics(result.statistics);
                updateAppointmentsTable(result.appointments);
            } else {
                console.error('Error loading sessions:', result.message);
                document.getElementById('appointmentsTableBody').innerHTML = '<tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">Error loading sessions</td></tr>';
            }
        } catch (error) {
            console.error('Error:', error);
            document.getElementById('appointmentsTableBody').innerHTML = '<tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">Network error occurred</td></tr>';
        }
    }

    // Update statistics cards
    function updateStatistics(stats) {
        document.getElementById('todayAppointments').textContent = stats.today || 0;
        document.getElementById('upcomingAppointments').textContent = stats.upcoming || 0;
        document.getElementById('completedAppointments').textContent = stats.completed || 0;
        document.getElementById('cancelledAppointments').textContent = stats.cancelled || 0;
    }

    // Format mode label
    function formatMode(mode) {
        if (mode === 'online')    return 'Video Call';
        if (mode === 'in-person') return 'Call Back';
        return mode;
    }

    // Build contact info cell
    function formatContact(appt) {
        if (appt.mode === 'online' && appt.video_link) {
            return `<a href="${appt.video_link}" target="_blank" class="inline-flex items-center gap-1 text-blue-600 underline text-xs break-all" title="${appt.video_link}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15.9 11.15 21 15"/><path d="M15.9 12.85 21 9"/><rect width="18" height="18" x="3" y="21" rx="2" transform="rotate(-90 3 21)"/></svg>
                        Join Meeting
                    </a>`;
        }
        if (appt.mode === 'in-person' && appt.callback_number) {
            return `<span class="inline-flex items-center gap-1 text-gray-700 text-xs">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        ${appt.callback_number}
                    </span>`;
        }
        return '<span class="text-gray-400 text-xs">—</span>';
    }

    // Build action buttons
    function formatActions(appt) {
        let actions = '<div class="flex gap-2">';

        if (appt.status === 'scheduled') {
            actions += `
                <button onclick="updateStatus(${appt.appointment_id}, 'completed')"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-green-50 text-green-700 border border-green-200 text-xs font-semibold hover:bg-green-100 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Mark Complete
                </button>
                <button onclick="updateStatus(${appt.appointment_id}, 'no-show')"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    No Show
                </button>`;
        }

        // Add delete button for all sessions
        actions += `
            <button onclick="deleteSession(${appt.appointment_id})"
                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-gray-50 text-gray-700 border border-gray-200 text-xs font-semibold hover:bg-gray-100 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                Delete
            </button>`;

        actions += '</div>';
        return actions;
    }

    // Update sessions table
    function updateAppointmentsTable(appointments) {
        const tbody = document.getElementById('appointmentsTableBody');

        if (appointments.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No sessions found</td></tr>';
            return;
        }

        tbody.innerHTML = appointments.map(appt => `
            <tr class="hover:bg-gray-50 transition-colors" id="appt-row-${appt.appointment_id}">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${appt.patient_code}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${new Date(appt.appointment_date + 'T00:00:00').toLocaleDateString()}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${new Date('2000-01-01T' + appt.appointment_time).toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'})}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${getStatusClass(appt.status)}">
                        ${appt.status}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">${formatMode(appt.mode)}</td>
                <td class="px-6 py-4 text-sm">${formatContact(appt)}</td>
                <td class="px-6 py-4 whitespace-nowrap">${formatActions(appt)}</td>
            </tr>
        `).join('');
    }

    // Update session status
    async function updateStatus(appointmentId, status) {
        const label = status === 'completed' ? 'Mark as Complete' : 'No Show';
        if (!confirm(`Are you sure you want to mark this session as "${label}"?`)) return;

        try {
            const response = await fetch('/project/controllers/cousellor/sessions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'update_status', appointment_id: appointmentId, status })
            });
            const result = await response.json();
            if (result.success) {
                loadAppointments();
            } else {
                alert('Failed to update status: ' + (result.message || 'Unknown error'));
            }
        } catch (err) {
            console.error(err);
            alert('Network error. Please try again.');
        }
    }

    // Get status badge class
    function getStatusClass(status) {
        switch (status.toLowerCase()) {
            case 'scheduled': return 'bg-green-100 text-green-800';
            case 'completed': return 'bg-blue-100 text-blue-800';
            case 'cancelled': return 'bg-red-100 text-red-800';
            case 'no-show': return 'bg-gray-100 text-gray-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    }

    // Delete session
    async function deleteSession(sessionId) {
        if (!confirm('Are you sure you want to delete this session? This action cannot be undone.')) return;

        try {
            const response = await fetch('/project/controllers/cousellor/sessions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'delete_session', session_id: sessionId })
            });
            const result = await response.json();
            if (result.success) {
                loadAppointments();
            } else {
                alert('Failed to delete session: ' + (result.message || 'Unknown error'));
            }
        } catch (err) {
            console.error(err);
            alert('Network error. Please try again.');
        }
    }

    // Refresh sessions
    function refreshAppointments() {
        loadAppointments();
    }
</script>

</body>
</html>