<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
    header('Location: /project/index/login.php');
    exit;
}

require_once '../../config/database.php';
require_once '../../models/systemadmin/EventManagement.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    $eventModel = new EventManagement($db);
    $events = $eventModel->getAllEventsWithInactive();
} catch (Exception $e) {
    error_log('Event management error: ' . $e->getMessage());
    $events = [];
}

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
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="index.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-110">
                            <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                            <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                            <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                            <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Dashboard</span>
                    </a>
                </div>

                <!-- Account Management -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="account_management.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-check w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <polyline points="16 11 18 13 22 9"></polyline>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Account Management</span>
                    </a>
                </div>

                <!-- Personnel Management -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="personnel_management.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Personnel Management</span>
                    </a>
                </div>

                <!-- Event Management (Active) -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold transform scale-[1.02]" href="event_management.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect>
                            <line x1="16" x2="16" y1="2" y2="6"></line>
                            <line x1="8" x2="8" y1="2" y2="6"></line>
                            <line x1="3" x2="21" y1="10" y2="10"></line>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Event Management</span>
                    </a>
                </div>

                <!-- Content Management -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="content_management.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Content Management</span>
                    </a>
                </div>

                <!-- Feedback Management -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Feedback Management</span>
                    </a>
                </div>

                <!-- Reports and Analytics -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="reports.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bar-chart-3 w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M3 3v18h18"></path>
                            <path d="M18 17V9"></path>
                            <path d="M13 17V5"></path>
                            <path d="M8 17v-3"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Reports and Analytics</span>
                    </a>
                </div>
            </nav>
        </aside>
    </div>

    <!-- Main Content -->
    <main class="flex-1 lg:ml-72 p-8">
        <!-- Page Header (Title only) -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Event Management</h1>
            <p class="text-gray-600 mt-2">Create and manage system events</p>
        </div>

        <!-- Events Table -->
        <div class="bg-white rounded-xl shadow-card overflow-hidden">
            <!-- Table Header with Create Button -->
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">All Events</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Manage upcoming and past events</p>
                </div>
                <button onclick="openCreateModal()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-red text-white rounded-xl text-sm font-semibold hover:bg-red-700 transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Create Event
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Venue</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registration</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="eventsTableBody">
                        <?php if (empty($events)): ?>
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p>No events found. Create your first event!</p>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($events as $event): ?>
                        <tr data-event-id="<?php echo $event['event_id']; ?>">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #<?php echo str_pad($event['event_id'], 4, '0', STR_PAD_LEFT); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if (!empty($event['event_image'])): ?>
                                <img src="<?php echo htmlspecialchars($event['event_image']); ?>" alt="Event Image" class="w-16 h-12 object-cover rounded-lg">
                                <?php else: ?>
                                <div class="w-16 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <?php echo htmlspecialchars($event['event_name']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $event['event_type'] === 'Physical' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800'; ?>">
                                    <?php echo htmlspecialchars($event['event_type']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <div><?php echo date('M j, Y', strtotime($event['event_date'])); ?></div>
                                <div class="text-xs text-gray-500"><?php echo date('g:i A', strtotime($event['event_time'])); ?></div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate" title="<?php echo htmlspecialchars($event['venue']); ?>">
                                <?php echo htmlspecialchars($event['venue']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <?php if (!empty($event['registration_link'])): ?>
                                <a href="<?php echo htmlspecialchars($event['registration_link']); ?>" target="_blank" class="text-brand-red hover:underline text-sm">
                                    Register &rarr;
                                </a>
                                <?php else: ?>
                                <span class="text-gray-400 text-sm">Not required</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $event['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                    <?php echo ucfirst(htmlspecialchars($event['status'])); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2">
                                    <button onclick="editEvent(<?php echo htmlspecialchars(json_encode($event)); ?>)" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                        Edit
                                    </button>
                                    <button onclick="deleteEvent(<?php echo $event['event_id']; ?>)" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 6h18"></path>
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                        </svg>
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- ══════════════════════════════════════════════════
     EVENT WIZARD MODAL (4 Steps)
══════════════════════════════════════════════════ -->
<div id="eventModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[92vh] flex flex-col">
        <!-- Header -->
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl flex items-center justify-between">
            <div>
                <h3 id="wizardTitle" class="text-lg font-bold">Create New Event</h3>
                <p class="text-xs text-white/70 mt-0.5">Step <span id="stepNum">1</span> of 4</p>
            </div>
            <button type="button" onclick="closeEventModal()" class="p-1.5 rounded-full hover:bg-white/20 transition-colors" aria-label="Close modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <!-- Progress Bar -->
        <div class="h-1.5 bg-gray-200 rounded-none">
            <div id="progressBar" class="h-full bg-brand-red transition-all duration-500 rounded-r" style="width: 25%"></div>
        </div>

        <!-- Form -->
        <form id="eventForm" enctype="multipart/form-data" class="flex-1 flex flex-col min-h-0">
            <input type="hidden" name="event_id" id="eventId">
            
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Step 1: Basic Information -->
                <div id="step1" class="step-content">
                    <p class="text-sm text-gray-500 mb-4">Enter the basic details for your event.</p>
                    
                    <div class="space-y-5">
                        <div>
                            <label for="eventName" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Event Name *</label>
                            <input type="text" name="event_name" id="eventName" required
                                class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 transition-all"
                                placeholder="Enter event name">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Event Type *</label>
                            <div class="grid grid-cols-2 gap-3">
                                <button type="button" onclick="selectEventType('Physical')" id="cardPhysical"
                                    class="event-type-card relative p-4 rounded-xl border-2 border-gray-200 hover:border-brand-red hover:bg-red-50 transition-all flex flex-col items-center gap-2 text-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                    </svg>
                                    <span class="font-semibold text-gray-800 text-sm">Physical</span>
                                </button>
                                <button type="button" onclick="selectEventType('Online')" id="cardOnline"
                                    class="event-type-card relative p-4 rounded-xl border-2 border-gray-200 hover:border-brand-red hover:bg-red-50 transition-all flex flex-col items-center gap-2 text-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red">
                                        <rect width="18" height="11" x="3" y="4" rx="2"></rect>
                                        <path d="M3 16v4"></path>
                                        <path d="M12 12v9"></path>
                                        <path d="M12 12l-2-2"></path>
                                        <path d="M12 12l2-2"></path>
                                        <path d="M21 13v4"></path>
                                    </svg>
                                    <span class="font-semibold text-gray-800 text-sm">Online</span>
                                </button>
                            </div>
                            <input type="hidden" name="event_type" id="selectedEventType" value="">
                        </div>

                        <div>
                            <label for="description" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Description *</label>
                            <textarea name="description" id="description" rows="4" required
                                class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 transition-all resize-none"
                                placeholder="Describe the event..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Date, Time & Venue -->
                <div id="step2" class="step-content hidden">
                    <p class="text-sm text-gray-500 mb-4">Set the schedule and location for the event.</p>
                    
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="eventDate" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Event Date *</label>
                                <input type="date" name="event_date" id="eventDate" required
                                    class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 transition-all">
                            </div>
                            <div>
                                <label for="eventTime" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Event Time *</label>
                                <input type="time" name="event_time" id="eventTime" required
                                    class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 transition-all">
                            </div>
                        </div>
                        <div>
                            <label for="venue" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Venue *</label>
                            <input type="text" name="venue" id="venue" required
                                class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 transition-all"
                                placeholder="Enter venue address or online meeting link">
                        </div>
                    </div>
                </div>

                <!-- Step 3: Image Upload -->
                <div id="step3" class="step-content hidden">
                    <p class="text-sm text-gray-500 mb-4">Upload an event banner or image (optional).</p>
                    
                    <div id="dropZone" class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-brand-red hover:bg-red-50 transition-all cursor-pointer bg-gray-50">
                        <input type="file" name="event_image" id="eventImage" class="hidden" accept="image/*" onchange="previewImage(event)">
                        <div id="uploadPrompt">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-600 font-medium">Click to upload or drag and drop</p>
                            <p class="mt-1 text-xs text-gray-500">PNG, JPG, GIF up to 5MB</p>
                        </div>
                        <div id="imagePreview" class="hidden">
                            <img id="previewImg" src="" alt="Preview" class="max-h-48 mx-auto rounded-lg shadow-md">
                            <button type="button" onclick="removeImage()" class="mt-3 inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-lg text-xs font-semibold hover:bg-red-100 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 6h18"></path>
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                </svg>
                                Remove Image
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Registration & Summary -->
                <div id="step4" class="step-content hidden">
                    <p class="text-sm text-gray-500 mb-4">Add registration details and confirm.</p>
                    
                    <div class="space-y-5">
                        <div>
                            <label for="registrationLink" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Registration Link (Optional)</label>
                            <input type="url" name="registration_link" id="registrationLink"
                                class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 transition-all"
                                placeholder="https://forms.example.com/register">
                            <p class="mt-1 text-xs text-gray-500">Leave empty if registration is not required</p>
                        </div>

                        <!-- Summary Box -->
                        <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-xl">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600">
                                        <path d="M5 12h14"></path>
                                        <path d="m12 5 7 7-7 7"></path>
                                    </svg>
                                </div>
                                <h4 class="text-sm font-bold text-green-800">Event Summary</h4>
                            </div>
                            <div id="eventSummary" class="text-sm text-gray-700 space-y-2.5 pl-1">
                                <!-- Populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-between">
                <button type="button" id="prevBtn" onclick="changeStep(-1)" class="hidden px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-100 transition-all">
                    ← Back
                </button>
                <div class="flex-1"></div>
                <button type="button" id="nextBtn" onclick="changeStep(1)" class="px-7 py-2.5 rounded-xl bg-brand-red text-white text-sm font-bold hover:bg-red-700 transition-all shadow-md">
                    Proceed →
                </button>
                <button type="submit" id="submitBtn" class="hidden px-7 py-2.5 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-700 transition-all shadow-md">
                    Create Event
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteConfirmationModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl">
            <div class="flex items-center justify-center">
                <h3 class="text-lg font-bold text-center">Confirm Delete</h3>
            </div>
        </div>
        <div class="p-6 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </div>
            <p class="text-sm text-gray-500 mb-6">Are you sure you want to delete this event? This action cannot be undone.</p>
            <div class="flex items-center justify-center gap-3">
                <button onclick="confirmDelete()" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition-all">
                    Yes, Delete
                </button>
                <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-300 transition-all">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// State
let currentStep = 1;
let isEditMode = false;
let eventToDelete = null;

// Initialize on load
document.addEventListener('DOMContentLoaded', function() {
    setupEventListeners();
    showStep(1);
});

function setupEventListeners() {
    // Form inputs - validate current step
    const inputs = ['eventName', 'description', 'eventDate', 'eventTime', 'venue', 'selectedEventType'];
    inputs.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('input', updateNextButton);
    });

    // Drag & drop for image
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('eventImage');

    if (dropZone && fileInput) {
        dropZone.addEventListener('click', () => fileInput.click());
        
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-brand-red', 'bg-red-50');
        });
        
        dropZone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-brand-red', 'bg-red-50');
        });
        
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-brand-red', 'bg-red-50');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                previewImage({ target: { files } });
            }
        });
    }
}

// Event type selection
function selectEventType(type) {
    // Clear all selections
    document.querySelectorAll('.event-type-card').forEach(card => {
        card.classList.remove('border-red-600', 'bg-red-50');
        card.classList.add('border-gray-200');
        card.style.borderColor = '';
    });

    // Select this card
    const card = document.getElementById('card' + type);
    if (card) {
        card.classList.remove('border-gray-200');
        card.classList.add('border-red-600', 'bg-red-50');
        card.style.borderColor = '#dc2626';
    }

    document.getElementById('selectedEventType').value = type;
    updateNextButton();
}

// Image preview
function previewImage(event) {
    const file = event.target.files[0];
    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('uploadPrompt').classList.add('hidden');
            document.getElementById('imagePreview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    document.getElementById('eventImage').value = '';
    document.getElementById('uploadPrompt').classList.remove('hidden');
    document.getElementById('imagePreview').classList.add('hidden');
}

// Step validation
function isStepValid(step) {
    if (step === 1) {
        const name = document.getElementById('eventName').value.trim();
        const type = document.getElementById('selectedEventType').value;
        const desc = document.getElementById('description').value.trim();
        return name !== '' && type !== '' && desc !== '';
    }
    if (step === 2) {
        const date = document.getElementById('eventDate').value;
        const time = document.getElementById('eventTime').value;
        const venue = document.getElementById('venue').value.trim();
        return date !== '' && time !== '' && venue !== '';
    }
    return true;
}

function updateNextButton() {
    const btn = document.getElementById('nextBtn');
    const isValid = isStepValid(currentStep);
    btn.disabled = !isValid;
    btn.classList.toggle('opacity-50', !isValid);
    btn.classList.toggle('cursor-not-allowed', !isValid);
}

// Step navigation
function showStep(step) {
    [1, 2, 3, 4].forEach(s => {
        const el = document.getElementById('step' + s);
        if (s === step) el.classList.remove('hidden');
        else el.classList.add('hidden');
    });

    // Update progress bar
    document.getElementById('stepNum').textContent = step;
    document.getElementById('progressBar').style.width = (step / 4 * 100) + '%';

    // Update buttons
    document.getElementById('prevBtn').classList.toggle('hidden', step === 1);
    document.getElementById('nextBtn').classList.toggle('hidden', step === 4);
    document.getElementById('submitBtn').classList.toggle('hidden', step !== 4);

    // Update title
    const titles = ['Create New Event', 'Schedule & Venue', 'Event Image', 'Confirmation'];
    document.getElementById('wizardTitle').textContent = isEditMode ? 'Edit Event' : titles[step - 1];

    // Update summary on last step
    if (step === 4) updateEventSummary();

    updateNextButton();
}

function changeStep(direction) {
    if (direction === 1 && !isStepValid(currentStep)) {
        alert('Please fill in all required fields for this step.');
        return;
    }
    currentStep += direction;
    showStep(currentStep);
}

// Modal controls
function openCreateModal() {
    isEditMode = false;
    document.getElementById('eventForm').reset();
    document.getElementById('selectedEventType').value = '';
    document.querySelectorAll('.event-type-card').forEach(card => {
        card.classList.remove('border-red-600', 'bg-red-50');
    });
    document.getElementById('uploadPrompt').classList.remove('hidden');
    document.getElementById('imagePreview').classList.add('hidden');
    document.getElementById('submitBtn').textContent = 'Create Event';
    currentStep = 1;
    showStep(1);
    document.getElementById('eventModal').classList.remove('hidden');
}

function editEvent(eventData) {
    isEditMode = true;
    currentStep = 1;

    document.getElementById('eventId').value = eventData.event_id;
    document.getElementById('eventName').value = eventData.event_name;
    document.getElementById('description').value = eventData.description;
    document.getElementById('eventDate').value = eventData.event_date;
    document.getElementById('eventTime').value = eventData.event_time;
    document.getElementById('venue').value = eventData.venue;
    document.getElementById('registrationLink').value = eventData.registration_link || '';

    // Select event type card
    selectEventType(eventData.event_type);

    // Show existing image
    if (eventData.event_image) {
        document.getElementById('uploadPrompt').classList.add('hidden');
        document.getElementById('imagePreview').classList.remove('hidden');
        document.getElementById('previewImg').src = eventData.event_image;
    }

    document.getElementById('submitBtn').textContent = 'Update Event';
    showStep(1);
    document.getElementById('eventModal').classList.remove('hidden');
}

function closeEventModal() {
    document.getElementById('eventModal').classList.add('hidden');
}

// Event summary
function updateEventSummary() {
    const name = document.getElementById('eventName').value || 'Not set';
    const type = document.getElementById('selectedEventType').value || 'Not set';
    const desc = document.getElementById('description').value || 'Not set';
    const date = document.getElementById('eventDate').value || 'Not set';
    const time = document.getElementById('eventTime').value || 'Not set';
    const venue = document.getElementById('venue').value || 'Not set';
    const regLink = document.getElementById('registrationLink').value || 'Not required';

    const formatDate = (val) => val !== 'Not set' ? new Date(val).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) : 'Not set';
    const formatTime = (val) => val !== 'Not set' ? new Date(`2000-01-01T${val}`).toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true }) : 'Not set';

    const typeLabel = type === 'Physical' ? 'Physical Event' : 'Online Event';

    document.getElementById('eventSummary').innerHTML = `
        <div class="flex justify-between border-b border-gray-200 pb-2">
            <span class="text-gray-500">Event Name</span>
            <span class="font-semibold text-gray-900 text-right max-w-[60%]">${name}</span>
        </div>
        <div class="flex justify-between border-b border-gray-200 pb-2">
            <span class="text-gray-500">Type</span>
            <span class="font-semibold text-gray-900">${typeLabel}</span>
        </div>
        <div class="flex justify-between border-b border-gray-200 pb-2">
            <span class="text-gray-500">Description</span>
            <span class="font-semibold text-gray-900 text-right max-w-[60%]">${desc.substring(0, 60)}${desc.length > 60 ? '...' : ''}</span>
        </div>
        <div class="flex justify-between border-b border-gray-200 pb-2">
            <span class="text-gray-500">Date</span>
            <span class="font-semibold text-gray-900">${formatDate(date)}</span>
        </div>
        <div class="flex justify-between border-b border-gray-200 pb-2">
            <span class="text-gray-500">Time</span>
            <span class="font-semibold text-gray-900">${formatTime(time)}</span>
        </div>
        <div class="flex justify-between border-b border-gray-200 pb-2">
            <span class="text-gray-500">Venue</span>
            <span class="font-semibold text-gray-900 text-right max-w-[60%]">${venue}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Registration</span>
            <span class="font-semibold text-gray-900">${regLink === 'Not required' ? 'Not required' : '<a href=\'' + regLink + '\' target=\'_blank\' class=\'text-brand-red hover:underline\'>Register &rarr;</a>'}</span>
        </div>
    `;
}

// Form submission
document.getElementById('eventForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const url = isEditMode ? '/project/views/systemadmin/update_event.php' : '/project/views/systemadmin/create_event.php';

    fetch(url, { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                closeEventModal();
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('An error occurred. Please try again.');
        });
});

// Delete functionality
function deleteEvent(eventId) {
    eventToDelete = eventId;
    document.getElementById('deleteConfirmationModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteConfirmationModal').classList.add('hidden');
    eventToDelete = null;
}

function confirmDelete() {
    if (!eventToDelete) return;
    
    fetch('/project/views/systemadmin/delete_event.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `event_id=${eventToDelete}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) location.reload();
        else alert('Error: ' + data.message);
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Error deleting event');
    });
    
    closeDeleteModal();
}

// Close modals on backdrop click
window.onclick = function(event) {
    const eventModal = document.getElementById('eventModal');
    const deleteModal = document.getElementById('deleteConfirmationModal');
    if (event.target === eventModal) closeEventModal();
    if (event.target === deleteModal) closeDeleteModal();
};

// User dropdown toggle
function toggleDropdown() {
    const dropdown = document.getElementById('dropdown-menu');
    const arrow = document.getElementById('dropdown-arrow');
    
    if (dropdown && arrow) {
        if (dropdown.classList.contains('opacity-0')) {
            dropdown.classList.remove('opacity-0', 'invisible');
            dropdown.classList.add('opacity-100', 'visible');
            arrow.style.transform = 'rotate(180deg)';
        } else {
            dropdown.classList.remove('opacity-100', 'visible');
            dropdown.classList.add('opacity-0', 'invisible');
            arrow.style.transform = 'rotate(0deg)';
        }
    }
}

// Notification dropdown toggle
function toggleNotificationDropdown() {
    const dropdown = document.getElementById('notification-dropdown');
    if (dropdown) {
        if (dropdown.classList.contains('opacity-0')) {
            dropdown.classList.remove('opacity-0', 'invisible');
            dropdown.classList.add('opacity-100', 'visible');
        } else {
            dropdown.classList.remove('opacity-100', 'visible');
            dropdown.classList.add('opacity-0', 'invisible');
        }
    }
}

// Close user dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('dropdown-menu');
    const button = event.target.closest('button');
    
    if (dropdown && !button?.onclick?.toString().includes('toggleDropdown') && !dropdown.contains(event.target)) {
        dropdown.classList.remove('opacity-100', 'visible');
        dropdown.classList.add('opacity-0', 'invisible');
        const arrow = document.getElementById('dropdown-arrow');
        if (arrow) arrow.style.transform = 'rotate(0deg)';
    }
});

// Close notification dropdown when clicking outside
document.addEventListener('click', function(event) {
    const notifDropdown = document.getElementById('notification-dropdown');
    const notifButton = event.target.closest('button[onclick="toggleNotificationDropdown()"]');
    
    if (!notifButton && notifDropdown && !notifDropdown.contains(event.target)) {
        notifDropdown.classList.remove('opacity-100', 'visible');
        notifDropdown.classList.add('opacity-0', 'invisible');
    }
});
</script>

</body>
</html>
