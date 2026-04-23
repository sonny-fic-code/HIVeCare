<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
    header('Location: /project/index/login.php');
    exit;
}

require_once '../../config/database.php';
require_once '../../models/systemadmin/FeedbackManagement.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    $feedbackModel = new FeedbackManagement($db);
    $feedbacks = $feedbackModel->getAllFeedback();
} catch (Exception $e) {
    error_log('Feedback management error: ' . $e->getMessage());
    $feedbacks = [];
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

                <!-- Feedback Management (Active) -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold transform scale-[1.02]" href="feedback_management.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Feedback Management</span>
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
            <h1 class="text-3xl font-bold text-gray-900">Feedback Management</h1>
            <p class="text-gray-600 mt-2">Review and manage feedback from all system users</p>
        </div>

        <!-- Feedbacks Table -->
        <div class="bg-white rounded-xl shadow-card overflow-hidden">
            <!-- Table Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">All Feedbacks</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Manage feedback from patients, doctors, lab techs, and admins</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Feedback ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="feedbacksTableBody">
                        <?php if (empty($feedbacks)): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    <p>No feedbacks found. Feedbacks will appear here when users submit them.</p>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($feedbacks as $feedback): ?>
                        <tr data-feedback-id="<?php echo $feedback['id']; ?>" data-user-type="<?php echo $feedback['user_type']; ?>">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #<?php echo str_pad($feedback['id'], 4, '0', STR_PAD_LEFT); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php
                                    $typeColors = [
                                        'patient' => 'bg-blue-100 text-blue-800',
                                        'doctor' => 'bg-green-100 text-green-800',
                                        'labtech' => 'bg-purple-100 text-purple-800',
                                        'hospital_admin' => 'bg-orange-100 text-orange-800',
                                        'ngo_admin' => 'bg-pink-100 text-pink-800'
                                    ];
                                    echo $typeColors[$feedback['user_type']] ?? 'bg-gray-100 text-gray-600';
                                ?>">
                                    <?php
                                        $typeLabels = [
                                            'patient' => 'Patient',
                                            'doctor' => 'Doctor',
                                            'labtech' => 'Lab Tech',
                                            'hospital_admin' => 'Hospital Admin',
                                            'ngo_admin' => 'NGO Admin'
                                        ];
                                        echo $typeLabels[$feedback['user_type']] ?? ucfirst(str_replace('_', ' ', $feedback['user_type']));
                                    ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <?php echo htmlspecialchars($feedback['user_name']); ?>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 max-w-xs truncate" title="<?php echo htmlspecialchars($feedback['feedback_title']); ?>">
                                <?php echo htmlspecialchars($feedback['feedback_title']); ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate" title="<?php echo htmlspecialchars($feedback['feedback_message']); ?>">
                                <?php echo htmlspecialchars(substr($feedback['feedback_message'], 0, 100)) . (strlen($feedback['feedback_message']) > 100 ? '...' : ''); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <select onchange="updateFeedbackStatus(<?php echo $feedback['id']; ?>, '<?php echo $feedback['user_type']; ?>', this.value)" class="text-xs px-2 py-1 rounded-full font-medium <?php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'reviewed' => 'bg-blue-100 text-blue-800',
                                        'resolved' => 'bg-green-100 text-green-800'
                                    ];
                                    echo $statusColors[$feedback['status']] ?? 'bg-gray-100 text-gray-600';
                                ?>">
                                    <option value="pending" <?php echo $feedback['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="reviewed" <?php echo $feedback['status'] === 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                                    <option value="resolved" <?php echo $feedback['status'] === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                </select>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <div><?php echo date('M j, Y', strtotime($feedback['created_at'])); ?></div>
                                <div class="text-xs text-gray-500"><?php echo date('g:i A', strtotime($feedback['created_at'])); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2">
                                    <button onclick="viewFeedback(<?php echo htmlspecialchars(json_encode($feedback)); ?>)" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        View
                                    </button>
                                    <button onclick="deleteFeedback(<?php echo $feedback['id']; ?>, '<?php echo $feedback['user_type']; ?>')" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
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

<!-- Feedback Detail Modal -->
<div id="feedbackModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[92vh] flex flex-col">
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl flex items-center justify-between">
            <h3 class="text-lg font-bold">Feedback Details</h3>
            <button type="button" onclick="closeFeedbackModal()" class="p-1.5 rounded-full hover:bg-white/20 transition-colors" aria-label="Close modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6">
            <div id="feedbackContent" class="space-y-4">
                <!-- Content populated by JavaScript -->
            </div>
        </div>

        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-end">
            <button type="button" onclick="closeFeedbackModal()" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-100 transition-all">
                Close
            </button>
        </div>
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
            <p class="text-sm text-gray-500 mb-6">Are you sure you want to delete this feedback? This action cannot be undone.</p>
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
let currentFeedbackToDelete = null;

// View feedback details
function viewFeedback(feedback) {
    const modal = document.getElementById('feedbackModal');
    const content = document.getElementById('feedbackContent');

    const typeLabels = {
        'patient': 'Patient',
        'doctor': 'Doctor',
        'labtech': 'Lab Technician',
        'hospital_admin': 'Hospital Admin',
        'ngo_admin': 'NGO Admin'
    };

    const statusColors = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'reviewed': 'bg-blue-100 text-blue-800',
        'resolved': 'bg-green-100 text-green-800'
    };

    content.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700">Feedback ID</label>
                <p class="text-gray-900">#${String(feedback.id).padStart(4, '0')}</p>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700">User Type</label>
                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${
                    feedback.user_type === 'patient' ? 'bg-blue-100 text-blue-800' :
                    feedback.user_type === 'doctor' ? 'bg-green-100 text-green-800' :
                    feedback.user_type === 'labtech' ? 'bg-purple-100 text-purple-800' :
                    feedback.user_type === 'hospital_admin' ? 'bg-orange-100 text-orange-800' :
                    'bg-pink-100 text-pink-800'
                }">
                    ${typeLabels[feedback.user_type] || feedback.user_type}
                </span>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700">User Name</label>
                <p class="text-gray-900">${feedback.user_name}</p>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700">Status</label>
                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${statusColors[feedback.status]}">
                    ${feedback.status.charAt(0).toUpperCase() + feedback.status.slice(1)}
                </span>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700">Submitted Date</label>
                <p class="text-gray-900">${new Date(feedback.created_at).toLocaleString()}</p>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Title</label>
            <p class="text-lg font-medium text-gray-900">${feedback.feedback_title}</p>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Message</label>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <p class="text-gray-700 whitespace-pre-line">${feedback.feedback_message}</p>
            </div>
        </div>
    `;

    modal.classList.remove('hidden');
}

// Close feedback modal
function closeFeedbackModal() {
    document.getElementById('feedbackModal').classList.add('hidden');
}

// Update feedback status
function updateFeedbackStatus(feedbackId, userType, status) {
    fetch('/project/controllers/systemadmin/feedback_management.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'update_status',
            feedback_id: feedbackId,
            user_type: userType,
            status: status
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Feedback status updated successfully!', 'success');
        } else {
            showToast('Failed to update feedback status', 'error');
            // Reload page to revert select change
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error updating feedback status', 'error');
        location.reload();
    });
}

// Delete feedback
function deleteFeedback(feedbackId, userType) {
    currentFeedbackToDelete = { id: feedbackId, type: userType };
    document.getElementById('deleteConfirmationModal').classList.remove('hidden');
}

// Close delete modal
function closeDeleteModal() {
    document.getElementById('deleteConfirmationModal').classList.add('hidden');
    currentFeedbackToDelete = null;
}

// Confirm delete
function confirmDelete() {
    if (!currentFeedbackToDelete) return;

    fetch('/project/controllers/systemadmin/feedback_management.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'delete_feedback',
            feedback_id: currentFeedbackToDelete.id,
            user_type: currentFeedbackToDelete.type
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Feedback deleted successfully!', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('Failed to delete feedback', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error deleting feedback', 'error');
    });

    closeDeleteModal();
}

// Toast notification
function showToast(message, type = 'success') {
    const existing = document.querySelector('.toast');
    if (existing) existing.remove();

    const colors = type === 'success' ? 'bg-green-600 text-white' : 'bg-red-600 text-white';
    const icon = type === 'success'
        ? '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>'
        : '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';

    const toast = document.createElement('div');
    toast.className = `fixed bottom-6 right-6 z-[9999] flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-2xl ${colors} text-sm font-semibold transition-all duration-300 opacity-0 translate-y-4 toast`;
    toast.innerHTML = `${icon}<span>${message}</span>`;
    document.body.appendChild(toast);
    requestAnimationFrame(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
    });
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(1rem)';
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

// Sidebar toggle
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
</script>