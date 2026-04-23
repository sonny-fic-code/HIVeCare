<?php
// Start session
session_start();

// Check if user is logged in and is a counsellor
if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'counsellor') {
    header('Location: /project/index/login.php');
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
                                <img src="/project/assets/img/counsel.jpg" alt="User Profile" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 border-2 border-brand-red rounded-full"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate">
                            <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Counsellor'; ?>
                        </p>
                        <p class="text-xs text-gray-400 truncate">
                            <?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'counsellor@example.com'; ?>
                        </p>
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

                <!-- Counselling Sessions -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/sessions.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-check w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M8 2v4"></path>
                            <path d="M16 2v4"></path>
                            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                            <path d="M3 10h18"></path>
                            <path d="m9 16 2 2 4-4"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Counselling Sessions</span>
                    </a>
                </div>

                <!-- My Availability -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/availability.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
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
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold transform scale-[1.02]" href="/project/views/cousellor/feedback.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Feedback</span>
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
        <div class="max-w-7xl mx-auto">
            <div class="relative p-4 sm:p-6 lg:p-8 min-h-[calc(100vh-4rem)]">
                <div class="w-full space-y-6">

                    <!-- Header -->
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                    </svg>
                                    Counsellor Feedback & Support
                                </h1>
                                <p class="text-gray-600 mt-1">Share your thoughts, suggestions, or report any issues with the system</p>
                            </div>
                            <button onclick="openFeedbackModal()" class="inline-flex items-center gap-2 bg-brand-red text-white px-4 py-2 rounded-lg hover:bg-brand-red/90 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 5v14M5 12h14"/>
                                </svg>
                                Submit Feedback
                            </button>
                        </div>
                    </div>

                    <!-- Feedback History Table -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h2 class="text-lg font-semibold text-gray-900">Your Feedback History</h2>
                            <p class="text-sm text-gray-600">Track the status of your submitted feedback</p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="feedbackHistoryBody" class="bg-white divide-y divide-gray-100">
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" class="mx-auto mb-2 text-gray-300">
                                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                            </svg>
                                            <p>Loading your feedback history...</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Feedback Modal -->
<div id="feedbackModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                        Submit Feedback
                    </h1>
                    <button onclick="closeFeedbackModal()" class="text-white hover:text-red-200 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 6L6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <p class="text-red-100 text-sm mt-1">Share your thoughts, suggestions, or report any issues</p>
            </div>

            <div class="p-6">
                <!-- Success/Error Messages -->
                <div id="modalMessageContainer" class="hidden mb-6 p-4 rounded-lg"></div>

                <form id="modalFeedbackForm" class="space-y-6">
                    <div>
                        <label for="modalFeedbackTitle" class="block text-sm font-medium text-gray-700 mb-2">
                            Enter your feedback/complaint
                        </label>
                        <input
                            type="text"
                            id="modalFeedbackTitle"
                            name="feedbackTitle"
                            placeholder="Brief title or subject of your feedback..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-red focus:border-transparent transition-colors"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div>
                        <label for="modalFeedbackMessage" class="block text-sm font-medium text-gray-700 mb-2">
                            Detailed Description
                        </label>
                        <textarea
                            id="modalFeedbackMessage"
                            name="feedbackMessage"
                            rows="8"
                            placeholder="Please provide detailed information about your feedback, complaint, or suggestion..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-red focus:border-transparent transition-colors resize-vertical"
                            required
                        ></textarea>
                        <p class="text-xs text-gray-500 mt-1">Minimum 10 characters required</p>
                    </div>

                    <div class="flex gap-4">
                        <button
                            type="submit"
                            class="flex-1 bg-brand-red text-white py-3 px-6 rounded-lg font-medium hover:bg-brand-red/90 transition-colors focus:ring-2 focus:ring-brand-red focus:ring-offset-2"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2">
                                <path d="M21.2 8.4c.5.38.8.97.8 1.6v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V10a2 2 0 0 1 .8-1.6l8-6a2 2 0 0 1 2.4 0l8 6Z"/>
                                <path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10"/>
                            </svg>
                            Submit Feedback
                        </button>
                        <button
                            type="button"
                            onclick="closeFeedbackModal()"
                            class="px-6 py-3 text-gray-700 bg-gray-100 rounded-lg font-medium hover:bg-gray-200 transition-colors focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                        >
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/50 z-50 hidden">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center">
        <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-red-600"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-2">Delete Feedback?</h3>
        <p class="text-sm text-gray-500 mb-6">This feedback entry will be permanently deleted. This cannot be undone.</p>
        <div class="flex gap-3">
            <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Cancel</button>
            <button id="confirmDeleteBtn" class="flex-1 px-4 py-2.5 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 transition-colors">Delete</button>
        </div>
    </div>
</div>

<script>
    // Modal functions
    function openFeedbackModal() {
        document.getElementById('feedbackModal').classList.remove('hidden');
    }

    function closeFeedbackModal() {
        document.getElementById('feedbackModal').classList.add('hidden');
        document.getElementById('modalFeedbackForm').reset();
        document.getElementById('modalMessageContainer').classList.add('hidden');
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

    // Load feedback history on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadFeedbackHistory();
    });

    // Form submission
    document.getElementById('modalFeedbackForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        formData.append('action', 'submit_feedback');

        fetch('/project/controllers/cousellor/feedback.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            const messageContainer = document.getElementById('modalMessageContainer');
            if (data.success) {
                messageContainer.className = 'mb-6 p-4 rounded-lg bg-green-50 text-green-800 border border-green-200';
                messageContainer.textContent = data.message;
                setTimeout(() => {
                    closeFeedbackModal();
                    loadFeedbackHistory();
                }, 2000);
            } else {
                messageContainer.className = 'mb-6 p-4 rounded-lg bg-red-50 text-red-800 border border-red-200';
                messageContainer.textContent = data.message || 'An error occurred. Please try again.';
            }
            messageContainer.classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error:', error);
            const messageContainer = document.getElementById('modalMessageContainer');
            messageContainer.className = 'mb-6 p-4 rounded-lg bg-red-50 text-red-800 border border-red-200';
            messageContainer.textContent = 'Network error. Please try again.';
            messageContainer.classList.remove('hidden');
        });
    });

    // Load feedback history
    function loadFeedbackHistory() {
        fetch('/project/controllers/cousellor/feedback.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_history'
        })
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('feedbackHistoryBody');

            if (data.success && data.feedback && data.feedback.length > 0) {
                tbody.innerHTML = data.feedback.map(item => {
                    const statusColors = {
                        'pending': 'bg-yellow-100 text-yellow-800',
                        'reviewed': 'bg-blue-100 text-blue-800',
                        'resolved': 'bg-green-100 text-green-800'
                    };

                    const statusText = item.status.charAt(0).toUpperCase() + item.status.slice(1);
                    const createdDate = new Date(item.created_at).toLocaleDateString();

                    return `
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">${item.feedback_title}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${statusColors[item.status] || 'bg-gray-100 text-gray-800'}">
                                    ${statusText}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">${createdDate}</td>
                            <td class="px-6 py-4 text-sm">
                                <button onclick="deleteFeedback(${item.id})" class="text-red-600 hover:text-red-900 transition-colors font-medium" title="Delete this feedback">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    `;
                }).join('');
            } else {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" class="mx-auto mb-2 text-gray-300">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                            <p>No feedback submitted yet.</p>
                            <p class="text-sm mt-1">Click "Submit Feedback" to share your thoughts!</p>
                        </td>
                    </tr>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading feedback history:', error);
            document.getElementById('feedbackHistoryBody').innerHTML = `
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-red-500">
                        Error loading feedback history. Please refresh the page.
                    </td>
                </tr>
            `;
        });
    }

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

    // Delete feedback - show confirmation modal
    let feedbackToDelete = null;

    function deleteFeedback(id) {
        feedbackToDelete = id;
        const modal = document.getElementById('deleteModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex', 'items-center', 'justify-center', 'p-4');
    }
    
    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex', 'items-center', 'justify-center', 'p-4');
        feedbackToDelete = null;
    }

    // Handle actual deletion when confirmed
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (!feedbackToDelete) return;

        const id = feedbackToDelete;
        closeDeleteModal();

        const formData = new FormData();
        formData.append('action', 'delete_feedback');
        formData.append('id', id);

        fetch('/project/controllers/cousellor/feedback.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadFeedbackHistory();
                showToast('Feedback deleted successfully');
            } else {
                showToast(data.message || 'Failed to delete feedback', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Network error. Please try again.', 'error');
        });
    });
</script>