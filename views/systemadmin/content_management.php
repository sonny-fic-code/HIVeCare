<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
    header('Location: /project/index/login.php');
    exit;
}

require_once '../../config/database.php';
require_once '../../models/systemadmin/ContentManagement.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    $contentModel = new ContentManagement($db);
    $contents = $contentModel->getAllContentWithInactive();
} catch (Exception $e) {
    error_log('Content management error: ' . $e->getMessage());
    $contents = [];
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

                <!-- Content Management (Active) -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold transform scale-[1.02]" href="content_management.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
                            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Content Management</span>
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
    <main class="flex-1 lg:ml-72 p-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Content Management</h1>
            <p class="text-gray-600 mt-2">Create and manage blog posts and articles</p>
        </div>

        <!-- Content Table -->
        <div class="bg-white rounded-xl shadow-card overflow-hidden">
            <!-- Table Header with Create Button -->
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">All Content</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Manage blog posts and articles</p>
                </div>
                <button onclick="openCreateModal()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-red text-white rounded-xl text-sm font-semibold hover:bg-red-700 transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Create Content
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Content ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Topic</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Content Preview</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Author</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="contentTableBody">
                        <?php if (empty($contents)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p>No content found. Create your first article!</p>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($contents as $content): ?>
                        <tr data-content-id="<?php echo $content['content_id']; ?>">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #<?php echo str_pad($content['content_id'], 4, '0', STR_PAD_LEFT); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if (!empty($content['content_image'])): ?>
                                <img src="<?php echo htmlspecialchars($content['content_image']); ?>" alt="Content Image" class="w-20 h-14 object-cover rounded-lg">
                                <?php else: ?>
                                <div class="w-20 h-14 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <?php echo htmlspecialchars($content['topic']); ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate" title="<?php echo htmlspecialchars($content['content_text']); ?>">
                                <?php echo htmlspecialchars(mb_substr($content['content_text'], 0, 80)) . (mb_strlen($content['content_text']) > 80 ? '...' : ''); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <?php echo htmlspecialchars($content['author']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $content['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                    <?php echo ucfirst(htmlspecialchars($content['status'])); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2">
                                    <button onclick="editContent(<?php echo htmlspecialchars(json_encode($content)); ?>)" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                        Edit
                                    </button>
                                    <button onclick="deleteContent(<?php echo $content['content_id']; ?>)" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors">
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
     CONTENT WIZARD MODAL (2 Steps)
══════════════════════════════════════════════════ -->
<div id="contentModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[92vh] flex flex-col">
        <!-- Header -->
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl flex items-center justify-between">
            <div>
                <h3 id="wizardTitle" class="text-lg font-bold">Create New Content</h3>
                <p class="text-xs text-white/70 mt-0.5">Step <span id="stepNum">1</span> of 2</p>
            </div>
            <button type="button" onclick="closeContentModal()" class="p-1.5 rounded-full hover:bg-white/20 transition-colors" aria-label="Close modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <!-- Progress Bar -->
        <div class="h-1.5 bg-gray-200 rounded-none">
            <div id="progressBar" class="h-full bg-brand-red transition-all duration-500 rounded-r" style="width: 50%"></div>
        </div>

        <!-- Form -->
        <form id="contentForm" enctype="multipart/form-data" class="flex-1 flex flex-col min-h-0">
            <input type="hidden" name="content_id" id="contentId">
            
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Step 1: Topic, Author, Image -->
                <div id="step1" class="step-content">
                    <p class="text-sm text-gray-500 mb-4">Enter the basic details for your content.</p>
                    
                    <div class="space-y-5">
                        <div>
                            <label for="topic" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Topic *</label>
                            <input type="text" name="topic" id="topic" required
                                class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 transition-all"
                                placeholder="Enter topic/title">
                        </div>

                        <div>
                            <label for="author" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Author *</label>
                            <input type="text" name="author" id="author" required
                                class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 transition-all"
                                placeholder="Enter author name">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Cover Image (Optional)</label>
                            <div id="dropZone" class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-brand-red hover:bg-red-50 transition-all cursor-pointer bg-gray-50">
                                <input type="file" name="content_image" id="contentImage" class="hidden" accept="image/*" onchange="previewImage(event)">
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
                    </div>
                </div>

                <!-- Step 2: Content Text -->
                <div id="step2" class="step-content hidden">
                    <p class="text-sm text-gray-500 mb-4">Write your article or blog post content.</p>
                    
                    <div class="space-y-5">
                        <div>
                            <label for="contentText" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Content *</label>
                            <textarea name="content_text" id="contentText" rows="12" required
                                class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 transition-all resize-none"
                                placeholder="Write your content here..."></textarea>
                        </div>

                        <!-- Summary Box -->
                        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-xl">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-600">
                                        <path d="M5 12h14"></path>
                                        <path d="m12 5 7 7-7 7"></path>
                                    </svg>
                                </div>
                                <h4 class="text-sm font-bold text-blue-800">Content Summary</h4>
                            </div>
                            <div id="contentSummary" class="text-sm text-gray-700 space-y-2 pl-1">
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
                    Create Content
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
            <p class="text-sm text-gray-500 mb-6">Are you sure you want to delete this content? This action cannot be undone.</p>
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

<!-- View Content Modal -->
<div id="viewContentModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[92vh] flex flex-col">
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl flex items-center justify-between">
            <div>
                <h3 id="viewTitle" class="text-lg font-bold">Content Details</h3>
            </div>
            <button type="button" onclick="closeViewModal()" class="p-1.5 rounded-full hover:bg-white/20 transition-colors" aria-label="Close modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto p-6">
            <div id="viewContentBody">
                <!-- Content populated by JavaScript -->
            </div>
        </div>
    </div>
</div>

<script>
let currentStep = 1;
let isEditMode = false;
let contentToDelete = null;

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    setupEventListeners();
    showStep(1);
});

function setupEventListeners() {
    // Form inputs validation
    ['topic', 'author', 'content_text'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('input', updateNextButton);
    });

    // Drag & drop for image
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('contentImage');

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
    document.getElementById('contentImage').value = '';
    document.getElementById('uploadPrompt').classList.remove('hidden');
    document.getElementById('imagePreview').classList.add('hidden');
}

// Step validation
function isStepValid(step) {
    if (step === 1) {
        const topic = document.getElementById('topic').value.trim();
        const author = document.getElementById('author').value.trim();
        return topic !== '' && author !== '';
    }
    if (step === 2) {
        const content = document.getElementById('contentText').value.trim();
        return content !== '';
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
    [1, 2].forEach(s => {
        const el = document.getElementById('step' + s);
        if (s === step) el.classList.remove('hidden');
        else el.classList.add('hidden');
    });

    // Update progress bar
    document.getElementById('stepNum').textContent = step;
    document.getElementById('progressBar').style.width = (step / 2 * 100) + '%';

    // Update buttons
    document.getElementById('prevBtn').classList.toggle('hidden', step === 1);
    document.getElementById('nextBtn').classList.toggle('hidden', step === 2);
    document.getElementById('submitBtn').classList.toggle('hidden', step !== 2);

    // Update title
    const titles = ['Create Content', 'Write Content'];
    document.getElementById('wizardTitle').textContent = isEditMode ? 'Edit Content' : titles[step - 1];

    // Update summary on step 2
    if (step === 2) updateContentSummary();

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
    document.getElementById('contentForm').reset();
    document.getElementById('uploadPrompt').classList.remove('hidden');
    document.getElementById('imagePreview').classList.add('hidden');
    document.getElementById('submitBtn').textContent = 'Create Content';
    currentStep = 1;
    showStep(1);
    document.getElementById('contentModal').classList.remove('hidden');
}

function editContent(contentData) {
    isEditMode = true;
    currentStep = 1;

    document.getElementById('contentId').value = contentData.content_id;
    document.getElementById('topic').value = contentData.topic;
    document.getElementById('author').value = contentData.author;
    document.getElementById('contentText').value = contentData.content_text;

    // Show existing image
    if (contentData.content_image) {
        document.getElementById('uploadPrompt').classList.add('hidden');
        document.getElementById('imagePreview').classList.remove('hidden');
        document.getElementById('previewImg').src = contentData.content_image;
    }

    document.getElementById('submitBtn').textContent = 'Update Content';
    showStep(1);
    document.getElementById('contentModal').classList.remove('hidden');
}

function closeContentModal() {
    document.getElementById('contentModal').classList.add('hidden');
}

// Content summary
function updateContentSummary() {
    const topic = document.getElementById('topic').value || 'Not set';
    const author = document.getElementById('author').value || 'Not set';
    const content = document.getElementById('contentText').value || 'Not set';
    const hasImage = !document.getElementById('uploadPrompt').classList.contains('hidden');

    document.getElementById('contentSummary').innerHTML = `
        <div class="flex justify-between border-b border-gray-200 pb-2">
            <span class="text-gray-500">Topic</span>
            <span class="font-semibold text-gray-900 text-right max-w-[60%]">${topic}</span>
        </div>
        <div class="flex justify-between border-b border-gray-200 pb-2">
            <span class="text-gray-500">Author</span>
            <span class="font-semibold text-gray-900">${author}</span>
        </div>
        <div class="flex justify-between border-b border-gray-200 pb-2">
            <span class="text-gray-500">Image</span>
            <span class="font-semibold text-gray-900">${hasImage ? 'Uploaded' : 'Not uploaded'}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Content Length</span>
            <span class="font-semibold text-gray-900">${content.length} characters</span>
        </div>
    `;
}

// Form submission
document.getElementById('contentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const url = isEditMode ? '/project/views/systemadmin/update_content.php' : '/project/views/systemadmin/create_content.php';

    fetch(url, { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                closeContentModal();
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
function deleteContent(contentId) {
    contentToDelete = contentId;
    document.getElementById('deleteConfirmationModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteConfirmationModal').classList.add('hidden');
    contentToDelete = null;
}

function confirmDelete() {
    if (!contentToDelete) return;
    
    fetch('/project/views/systemadmin/delete_content.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `content_id=${contentToDelete}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) location.reload();
        else alert('Error: ' + data.message);
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Error deleting content');
    });
    
    closeDeleteModal();
}

// View content popup
function viewContent(contentId) {
    fetch('/project/views/systemadmin/get_content.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `content_id=${contentId}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const content = data.content;
            document.getElementById('viewTitle').textContent = content.topic;
            document.getElementById('viewContentBody').innerHTML = `
                <?php if (!empty($content['content_image'])): ?>
                <div class="mb-6">
                    <img src="<?php echo htmlspecialchars($content['content_image']); ?>" alt="<?php echo htmlspecialchars($content['topic']); ?>" class="w-full max-h-96 object-contain rounded-lg">
                </div>
                <?php endif; ?>
                <div class="space-y-4">
                    <div class="flex items-center gap-4 text-sm text-gray-500">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            ${content.author}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            ${new Date(content.created_at).toLocaleDateString()}
                        </span>
                    </div>
                    <div class="prose max-w-none">
                        <p class="text-gray-700 leading-relaxed whitespace-pre-wrap">${content.content_text}</p>
                    </div>
                </div>
            `;
            document.getElementById('viewContentModal').classList.remove('hidden');
        } else {
            alert('Error loading content: ' + data.message);
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Error loading content');
    });
}

function closeViewModal() {
    document.getElementById('viewContentModal').classList.add('hidden');
}

// Close modals on backdrop click
window.onclick = function(event) {
    const contentModal = document.getElementById('contentModal');
    const deleteModal = document.getElementById('deleteConfirmationModal');
    const viewModal = document.getElementById('viewContentModal');
    if (event.target === contentModal) closeContentModal();
    if (event.target === deleteModal) closeDeleteModal();
    if (event.target === viewModal) closeViewModal();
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
