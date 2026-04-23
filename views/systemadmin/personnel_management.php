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
    $actor_type = $_GET['actor_type'] ?? 'patients';

    // Define table configurations
    $actor_configs = [
        'patients' => [
            'table' => 'patients',
            'name' => 'Patients',
            'columns' => ['Patient ID' => 'patient_id', 'Patient Code' => 'patient_code'],
            'status_field' => 'status'
        ],
        'doctors' => [
            'table' => 'system_admin_docAcc',
            'name' => 'Doctors',
            'columns' => ['Doctor ID' => 'id', 'Doctor Name' => 'full_name', 'Hospital' => 'workplace', 'Specialty' => 'specialty'],
            'status_field' => 'account_status'
        ],
        'counsellors' => [
            'table' => 'system_admin_counsellorAcc',
            'name' => 'Counsellors',
            'columns' => ['Counsellor ID' => 'id', 'Counsellor Name' => 'full_name', 'Hospital' => 'workplace', 'Specialty' => 'specialization'],
            'status_field' => 'account_status'
        ],
        'lab_technicians' => [
            'table' => 'system_admin_labtechAcc',
            'name' => 'Lab Technicians',
            'columns' => ['Labtech ID' => 'id', 'Labtech Name' => 'full_name', 'Hospital' => 'workplace', 'Specialty' => 'department'],
            'status_field' => 'account_status'
        ],
        'ngo_admins' => [
            'table' => 'system_admin_ngoadminAcc',
            'name' => 'NGO Admins',
            'columns' => ['Admin ID' => 'id', 'Admin Name' => 'full_name', 'NGO' => 'ngo_name', 'Address' => 'office_address'],
            'status_field' => 'account_status'
        ],
        'hospital_admins' => [
            'table' => 'system_admin_hospitaladminAcc',
            'name' => 'Hospital Admins',
            'columns' => ['Admin ID' => 'id', 'Admin Name' => 'full_name', 'Hospital' => 'affiliated_hospital', 'Address' => 'hospital_address'],
            'status_field' => 'account_status'
        ]
    ];

    $personnel = [];
    $columns = [];
    $table_name = '';
    if (isset($actor_configs[$actor_type])) {
        $config = $actor_configs[$actor_type];
        $columns = $config['columns'];
        $table_name = $config['name'];
        $column_list = implode(', ', array_values($columns));
        $primary_key = array_values($columns)[0]; // Get first column (ID column)
        $status_field = $config['status_field'] ?? 'status';
        $stmt = $db->prepare("SELECT $column_list FROM {$config['table']} WHERE $status_field = 'active' ORDER BY $primary_key DESC");
        $stmt->execute();
        $personnel = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

 } catch (Exception $e) {
     error_log('Personnel management error: ' . $e->getMessage());
     // Display error for debugging
     echo '<div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
     $personnel = [];
     $columns = [];
     $table_name = 'Unknown';
 }

// Include header
include 'header.php';
?>

<!-- Main Dashboard Content -->
<div class="flex min-h-screen pt-16">
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 transition-all duration-300 ease-in-out min-h-[calc(100vh-4rem)] w-full lg:ml-72">
        <div class="max-w-7xl mx-auto">
            <div class="relative p-4 sm:p-6 lg:p-8 min-h-[calc(100vh-4rem)]">
                <div class="w-full space-y-6">
                    <!-- Header -->
                    <div class="mb-8">
                        <h1 class="text-3xl font-bold text-gray-900">Personnel Management</h1>
                        <p class="text-gray-600 mt-2">View active personnel information</p>
                    </div>

         <!-- Actor Type Buttons -->
         <div class="bg-white rounded-lg shadow-card p-6 mb-8">
             <h2 class="text-xl font-semibold text-gray-900 mb-4">Select Personnel Type</h2>
             <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                 <?php
                 $actor_configs = [
                     'patients' => ['name' => 'Patients', 'icon' => 'user'],
                     'doctors' => ['name' => 'Doctors', 'icon' => 'user-check'],
                     'counsellors' => ['name' => 'Counsellors', 'icon' => 'users'],
                     'lab_technicians' => ['name' => 'Lab Technicians', 'icon' => 'user'],
                     'ngo_admins' => ['name' => 'NGO Admins', 'icon' => 'building'],
                     'hospital_admins' => ['name' => 'Hospital Admins', 'icon' => 'building']
                 ];
                 foreach ($actor_configs as $key => $config): ?>
                 <form method="GET" class="inline">
                     <input type="hidden" name="actor_type" value="<?php echo $key; ?>">
                     <button type="submit" class="w-full flex items-center p-4 border <?php echo $actor_type === $key ? 'border-brand-red bg-red-50' : 'border-gray-200 hover:border-brand-red hover:bg-red-50'; ?> rounded-lg transition-colors">
                         <?php if ($config['icon'] === 'user'): ?>
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                             <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                         </svg>
                         <?php elseif ($config['icon'] === 'user-check'): ?>
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                             <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                             <circle cx="9" cy="7" r="4"></circle>
                             <polyline points="16 11 18 13 22 9"></polyline>
                         </svg>
                         <?php elseif ($config['icon'] === 'users'): ?>
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                             <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                             <circle cx="9" cy="7" r="4"></circle>
                             <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                             <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                         </svg>
                         <?php elseif ($config['icon'] === 'building'): ?>
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red mr-3">
                             <rect width="20" height="14" x="2" y="3" rx="2"></rect>
                             <line x1="8" x2="16" y1="21" y2="21"></line>
                             <line x1="12" x2="12" y1="17" y2="21"></line>
                         </svg>
                         <?php endif; ?>
                         <span class="text-sm font-medium"><?php echo $config['name']; ?></span>
                     </button>
                 </form>
                 <?php endforeach; ?>
             </div>
         </div>

        <!-- Personnel Table -->
        <div class="bg-white rounded-lg shadow-card overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900" id="table-title"><?php echo $table_name; ?> (Active)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" id="personnel-table">
                    <thead class="bg-gray-50" id="table-head">
                        <tr>
                            <?php foreach (array_keys($columns) as $col_name): ?>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo $col_name; ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="table-body">
                        <?php if (empty($personnel)): ?>
                        <tr>
                            <td colspan="<?php echo count($columns); ?>" class="px-6 py-4 text-center text-gray-500">No active <?php echo strtolower($table_name); ?> found.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($personnel as $person): ?>
                        <tr>
                            <?php foreach ($columns as $col): ?>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($person[$col] ?? ''); ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                        </div>
                    </div>
                </div>
            </main>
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

 // Close notification dropdown when clicking outside
 document.addEventListener('click', function(event) {
     const notifDropdown = document.getElementById('notification-dropdown');
     const notifButton = event.target.closest('button[onclick="toggleNotificationDropdown()"]');

     if (!notifButton && notifDropdown && !notifDropdown.contains(event.target)) {
         notifDropdown.classList.remove('opacity-100', 'visible');
         notifDropdown.classList.add('opacity-0', 'invisible');
     }
 });

 // User profile dropdown toggle
 function toggleDropdown() {
     const dropdown = document.getElementById('dropdown-menu');
     const arrow = document.getElementById('dropdown-arrow');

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

 // Close user dropdown when clicking outside
 document.addEventListener('click', function(event) {
     const dropdown = document.getElementById('dropdown-menu');
     const button = event.target.closest('button');

     if (!button || !button.onclick || typeof button.onclick !== 'function' || button.onclick.toString().indexOf('toggleDropdown') === -1) {
         if (dropdown && !dropdown.contains(event.target)) {
             dropdown.classList.remove('opacity-100', 'visible');
             dropdown.classList.add('opacity-0', 'invisible');
             const arrow = document.getElementById('dropdown-arrow');
             if (arrow) arrow.style.transform = 'rotate(0deg)';
         }
     }
 });

 // Initialize when DOM is loaded
 document.addEventListener('DOMContentLoaded', function() {
     console.log('Personnel Management loaded');
 });
 </script>

</body>
</html>