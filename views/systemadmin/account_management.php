<?php
// Start session
session_start();

// Check if user is logged in and is system admin
if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
    header('Location: /project/index/login.php');
    exit;
}

// Include database configuration
require_once '../../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    // Get the selected actor type from GET parameter
    $actor_type = $_POST['actor_type'] ?? $_GET['actor_type'] ?? 'doctors';

    // Define table names and display names
    $actor_tables = [
        'doctors' => ['table' => 'doctors', 'name' => 'Doctors', 'status_field' => 'status', 'id_field' => 'doctor_id'],
        'counsellors' => ['table' => 'system_admin_counsellorAcc', 'name' => 'Counsellors', 'status_field' => 'account_status', 'id_field' => 'id'],
        'lab_technicians' => ['table' => 'system_admin_labtechAcc', 'name' => 'Lab Technicians', 'status_field' => 'account_status', 'id_field' => 'id'],
        'ngo_admins' => ['table' => 'system_admin_ngoadminAcc', 'name' => 'NGO Admins', 'status_field' => 'account_status', 'id_field' => 'id'],
        'hospital_admins' => ['table' => 'system_admin_hospitaladminAcc', 'name' => 'Hospital Admins', 'status_field' => 'account_status', 'id_field' => 'id']
    ];

    $accounts = [];
    if (isset($actor_tables[$actor_type])) {
        $config = $actor_tables[$actor_type];
        $table = $config['table'];
        $status_field = $config['status_field'];

        $stmt = $db->prepare("SELECT * FROM $table ORDER BY created_at DESC");
        $stmt->execute();
        $accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (Exception $e) {
    error_log('Account management error: ' . $e->getMessage());
    $accounts = [];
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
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
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold transform scale-[1.02]" href="account_management.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-check w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <polyline points="16 11 18 13 22 9"></polyline>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Account Management</span>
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

                <!-- Event Management -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="event_management.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect>
                            <line x1="16" x2="16" y1="2" y2="6"></line>
                            <line x1="8" x2="8" y1="2" y2="6"></line>
                            <line x1="3" x2="21" y1="10" y2="10"></line>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Event Management</span>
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
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/systemadmin/feedback_management.php">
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
    <div class="main-content flex-1 ml-72 p-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Account Management</h1>
            <p class="text-gray-600 mt-2">Manage user account approvals and status</p>
        </div>

        <!-- Actor Type Selection -->
        <div class="bg-white rounded-lg shadow-card p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Select Account Type</h2>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <form method="GET" class="inline">
                    <input type="hidden" name="actor_type" value="doctors">
                    <button type="submit" class="w-full flex items-center p-4 border <?php echo $actor_type === 'doctors' ? 'border-brand-red bg-red-50' : 'border-gray-200 hover:border-brand-red hover:bg-red-50'; ?> rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                        </svg>
                        <span class="text-sm font-medium">Doctors</span>
                    </button>
                </form>

                <form method="GET" class="inline">
                    <input type="hidden" name="actor_type" value="counsellors">
                    <button type="submit" class="w-full flex items-center p-4 border <?php echo $actor_type === 'counsellors' ? 'border-brand-red bg-red-50' : 'border-gray-200 hover:border-brand-red hover:bg-red-50'; ?> rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span class="text-sm font-medium">Counsellors</span>
                    </button>
                </form>

                <form method="GET" class="inline">
                    <input type="hidden" name="actor_type" value="lab_technicians">
                    <button type="submit" class="w-full flex items-center p-4 border <?php echo $actor_type === 'lab_technicians' ? 'border-brand-red bg-red-50' : 'border-gray-200 hover:border-brand-red hover:bg-red-50'; ?> rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                        </svg>
                        <span class="text-sm font-medium">Lab Techs</span>
                    </button>
                </form>

                <form method="GET" class="inline">
                    <input type="hidden" name="actor_type" value="ngo_admins">
                    <button type="submit" class="w-full flex items-center p-4 border <?php echo $actor_type === 'ngo_admins' ? 'border-brand-red bg-red-50' : 'border-gray-200 hover:border-brand-red hover:bg-red-50'; ?> rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                            <rect width="20" height="14" x="2" y="3" rx="2"></rect>
                            <line x1="8" x2="16" y1="21" y2="21"></line>
                            <line x1="12" x2="12" y1="17" y2="21"></line>
                        </svg>
                        <span class="text-sm font-medium">NGO Admins</span>
                    </button>
                </form>

                <form method="GET" class="inline">
                    <input type="hidden" name="actor_type" value="hospital_admins">
                    <button type="submit" class="w-full flex items-center p-4 border <?php echo $actor_type === 'hospital_admins' ? 'border-brand-red bg-red-50' : 'border-gray-200 hover:border-brand-red hover:bg-red-50'; ?> rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                            <rect width="20" height="14" x="2" y="3" rx="2"></rect>
                            <line x1="8" x2="16" y1="21" y2="21"></line>
                            <line x1="12" x2="12" y1="17" y2="21"></line>
                        </svg>
                        <span class="text-sm font-medium">Hospital Admins</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Accounts Table -->
        <div class="bg-white rounded-lg shadow-card p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4"><?php echo $actor_tables[$actor_type]['name']; ?> Accounts</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Account Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($accounts as $account): ?>
                        <?php
                        $id_field = $actor_tables[$actor_type]['id_field'];
                        $status_field = $actor_tables[$actor_type]['status_field'];
                        $account_id = $account[$id_field];
                        $account_status = $account[$status_field];
                        ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($account_id); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <button onclick="showDetails(<?php echo $account_id; ?>, '<?php echo $actor_type; ?>')" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-brand-red border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" x2="8" y1="13" y2="13"></line><line x1="16" x2="8" y1="17" y2="17"></line><line x1="10" x2="8" y1="9" y2="9"></line></svg>
                                    Application
                                </button>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                    <?php
                                    switch($account_status) {
                                        case 'pending':
                                            echo 'bg-yellow-100 text-yellow-800';
                                            break;
                                        case 'active':
                                            echo 'bg-green-100 text-green-800';
                                            break;
                                        case 'cancelled':
                                        case 'rejected':
                                            echo 'bg-red-100 text-red-800';
                                            break;
                                        default:
                                            echo 'bg-gray-100 text-gray-800';
                                    }
                                    ?>">
                                    <?php echo ucfirst(htmlspecialchars($account_status)); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2">
                                    <?php if ($account_status !== 'active'): ?>
                                    <button onclick="showConfirmationModal('activate', <?php echo $account_id; ?>, '<?php echo $actor_type; ?>')"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-green-50 text-green-700 border border-green-200 text-xs font-semibold hover:bg-green-100 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        Activate
                                    </button>
                                    <?php endif; ?>
                                    <?php if ($account_status !== 'cancelled' && $account_status !== 'rejected'): ?>
                                    <button onclick="showConfirmationModal('deactivate', <?php echo $account_id; ?>, '<?php echo $actor_type; ?>')"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-orange-50 text-orange-600 border border-orange-200 text-xs font-semibold hover:bg-orange-100 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                        Deactivate
                                    </button>
                                    <?php endif; ?>
                                    <button onclick="showConfirmationModal('delete', <?php echo $account_id; ?>, '<?php echo $actor_type; ?>')"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($accounts)): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No accounts found</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Details Modal -->
<div id="detailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center hidden z-50">
    <div class="w-11/12 max-w-xl shadow-lg rounded-md bg-white max-h-[90vh] flex flex-col">
        <!-- Red Header -->
        <div class="bg-brand-red text-white px-4 py-3 rounded-t-md flex-shrink-0">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold" id="modalTitle">Account Application Details</h3>
                <button onclick="closeModal()" class="text-white hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        <div id="modalContent" class="p-4 overflow-y-auto flex-1">
            <!-- Content will be loaded here -->
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmationModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center hidden z-50">
    <div class="w-96 shadow-lg rounded-md bg-white">
        <!-- Red Header -->
        <div class="bg-brand-red text-white px-4 py-3 rounded-t-md">
            <div class="flex items-center justify-center">
                <h3 class="text-lg font-bold text-center" id="confirmationTitle">Confirm Action</h3>
            </div>
        </div>
        <div class="text-center p-4">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 mb-4" id="confirmationIcon">
                    <!-- Icon will be set by JavaScript -->
                </div>
                <div class="mb-4">
                    <p class="text-sm text-gray-500" id="confirmationMessage">Are you sure you want to proceed?</p>
                </div>
                <div class="flex items-center justify-center gap-4">
                    <button id="confirmYesBtn" class="px-4 py-2 bg-brand-red text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                        Yes
                    </button>
                    <button id="confirmNoBtn" class="px-4 py-2 bg-gray-300 text-gray-900 text-base font-medium rounded-md shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        No
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
// Sidebar toggle functionality
function toggleSidebar() {
    const sidebar = document.querySelector('aside');
    const mainContent = document.querySelector('.main-content');
    const toggleIcon = document.getElementById('sidebar-toggle-icon');

    if (sidebar.classList.contains('w-72')) {
        sidebar.classList.remove('w-72');
        sidebar.classList.add('w-20');
        mainContent.classList.remove('ml-72');
        mainContent.classList.add('ml-20');
        toggleIcon.style.transform = 'rotate(180deg)';
    } else {
        sidebar.classList.remove('w-20');
        sidebar.classList.add('w-72');
        mainContent.classList.remove('ml-20');
        mainContent.classList.add('ml-72');
        toggleIcon.style.transform = 'rotate(0deg)';
    }
}

function showDetails(accountId, actorType) {
    // Show loading
    document.getElementById('modalContent').innerHTML = 'Loading...';
    document.getElementById('detailsModal').classList.remove('hidden');

    // Fetch account details
    fetch(`/project/views/systemadmin/get_account_details.php?account_id=${accountId}&actor_type=${actorType}`)
        .then(response => response.text())
        .then(data => {
            document.getElementById('modalContent').innerHTML = data;
        })
        .catch(error => {
            document.getElementById('modalContent').innerHTML = 'Error loading details';
            console.error('Error:', error);
        });
}

function closeModal() {
    document.getElementById('detailsModal').classList.add('hidden');
}

let pendingAction = null;

function showConfirmationModal(action, accountId, actorType) {
    const modal = document.getElementById('confirmationModal');
    const title = document.getElementById('confirmationTitle');
    const message = document.getElementById('confirmationMessage');
    const icon = document.getElementById('confirmationIcon');

    // Set modal content based on action
    switch (action) {
        case 'activate':
            title.textContent = 'Activate Account';
            message.textContent = 'Do you want to activate this account? The user will be able to log in and access their dashboard.';
            icon.innerHTML = '<svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>';
            break;
        case 'deactivate':
            title.textContent = 'Deactivate Account';
            message.textContent = 'Do you want to deactivate this account? The user will no longer be able to log in.';
            icon.innerHTML = '<svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>';
            break;
        case 'delete':
            title.textContent = 'Delete Account';
            message.textContent = 'Do you want to delete this account? This action cannot be undone and will permanently remove all account data.';
            icon.innerHTML = '<svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path></svg>';
            break;
    }

    // Store the pending action
    pendingAction = { action, accountId, actorType };

    // Show modal
    modal.classList.remove('hidden');
}

function executePendingAction() {
    if (!pendingAction) return;

    const { action, accountId, actorType } = pendingAction;

    if (action === 'delete') {
        // Handle delete
        fetch('/project/views/systemadmin/delete_account.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `account_id=${accountId}&actor_type=${actorType}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error deleting account: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting account');
        });
    } else {
        // Handle activate/deactivate
        const newStatus = action === 'activate' ? 'active' : 'cancelled';
        fetch('/project/views/systemadmin/update_account_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `account_id=${accountId}&status=${newStatus}&actor_type=${actorType}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error updating status: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating status');
        });
    }

    // Close modal
    closeConfirmationModal();
}

function closeConfirmationModal() {
    document.getElementById('confirmationModal').classList.add('hidden');
    pendingAction = null;
}

 // Dropdown toggle functionality for header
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
     if (dropdown.classList.contains('opacity-0')) {
         dropdown.classList.remove('opacity-0', 'invisible');
         dropdown.classList.add('opacity-100', 'visible');
     } else {
         dropdown.classList.remove('opacity-100', 'visible');
         dropdown.classList.add('opacity-0', 'invisible');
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

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners for confirmation modal buttons
    const confirmYesBtn = document.getElementById('confirmYesBtn');
    const confirmNoBtn = document.getElementById('confirmNoBtn');

    if (confirmYesBtn) {
        confirmYesBtn.addEventListener('click', executePendingAction);
    }

    if (confirmNoBtn) {
        confirmNoBtn.addEventListener('click', closeConfirmationModal);
    }

    console.log('Account Management loaded');
});
</script>

</body>
</html>