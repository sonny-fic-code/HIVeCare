<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Admin Dashboard</title>

    <!-- Favicon -->
    <link rel="icon" href="/project/assets/img/logo2.jpg" type="image/x-icon">

    <!-- CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/global.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../assets/css/dashboard.css?v=<?php echo time(); ?>">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        /* System Admin Dashboard Specific Styles */
        :root {
            --brand-red: #8a1e1e;
            --brand-red-light: #f63b3b;
            --brand-red-dark: #af1e1e;
            --brand-gold: #f0f2bd;
            --brand-gold-dark: #efcd92;
        }

        /* Brand color utility classes */
        .brand-red {
            color: var(--brand-red);
        }

        .bg-brand-red {
            background-color: var(--brand-red);
        }

        .bg-brand-red-light {
            background-color: var(--brand-red-light);
        }

        .bg-brand-red-dark {
            background-color: var(--brand-red-dark);
        }

        .brand-gold {
            color: var(--brand-gold);
        }

        .bg-brand-gold {
            background-color: var(--brand-gold);
        }

        .bg-brand-gold-dark {
            background-color: var(--brand-gold-dark);
        }

        .text-brand-red {
            color: var(--brand-red);
        }

        .border-brand-red {
            border-color: var(--brand-red);
        }

        .hover\:bg-brand-red:hover {
            background-color: var(--brand-red);
        }

        /* Sidebar collapsed state styles */
        .sidebar-collapsed {
            width: 80px !important;
        }

        .sidebar-collapsed .sidebar-content {
            display: none;
        }

        .sidebar-collapsed .sidebar-icon-only {
            display: block !important;
        }

        .sidebar-icon-only {
            display: none;
        }

        /* Sidebar scrollbar styles - remove up/down arrows */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        /* Remove scrollbar arrows */
        ::-webkit-scrollbar-button {
            display: none;
        }

        /* Button hover effects */
        .btn-hover:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        /* Card hover effects */
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        /* Loading animation */
        .loading {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        /* Notification styles */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateX(400px);
            transition: transform 0.3s ease-in-out;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            background-color: #10b981;
        }

        .notification.error {
            background-color: #ef4444;
        }

        .notification.info {
            background-color: #3b82f6;
        }

        /* Form styles */
        .form-input {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            transition: all 0.2s ease-in-out;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--brand-red);
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        /* Modal styles */
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        /* Table styles */
        .table-responsive {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .table th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #374151;
        }

        .table tbody tr:hover {
            background-color: #f9fafb;
        }

        /* Badge styles */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .badge-success {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-error {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .badge-info {
            background-color: #dbeafe;
            color: #1e40af;
        }

        /* Dropdown styles */
        .dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            z-index: 10;
            margin-top: 0.5rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            min-width: 160px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.2s ease-in-out;
        }

        .dropdown.open .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: block;
            padding: 0.75rem 1rem;
            color: #374151;
            text-decoration: none;
            transition: background-color 0.2s ease-in-out;
        }

        .dropdown-item:hover {
            background-color: #f9fafb;
        }

        /* Progress bar styles */
        .progress-bar {
            width: 100%;
            height: 8px;
            background-color: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background-color: var(--brand-red);
            transition: width 0.3s ease-in-out;
        }

        /* Avatar styles */
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .avatar-lg {
            width: 64px;
            height: 64px;
        }

        .avatar-sm {
            width: 32px;
            height: 32px;
        }

        /* Utility classes */
        .text-truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .shadow-card {
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }

        .shadow-card-lg {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .transition-all {
            transition: all 0.2s ease-in-out;
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50 font-['Inter']">
    <!-- Dashboard Header -->
    <header class="bg-white border-b border-gray-200 fixed top-0 left-0 right-0 z-40">
        <div class="flex items-center justify-between px-4 py-3">
            <!-- Left side: Logo -->
            <div class="flex items-center gap-3">
                <img src="../../assets/img/logo.jpg" alt="Logo" class="h-10 w-auto">
            </div>

            <!-- Right side: Notification and User Profile -->
            <div class="flex items-center gap-1 sm:gap-2 md:gap-3">
                 <!-- Notification Bell -->
                 <div class="relative">
                     <button onclick="toggleNotificationDropdown()" class="p-1.5 sm:p-2 rounded-xl text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition-all duration-200 relative">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bell w-4 h-4 sm:w-5 sm:h-5">
                             <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                             <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                         </svg>
                     </button>

                     <!-- Notification Dropdown -->
                     <div id="notification-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50 opacity-0 invisible transition-all duration-200">
                         <div class="px-4 py-3 border-b border-gray-100">
                             <h3 class="text-sm font-semibold text-gray-900">Notifications</h3>
                         </div>
                         <div class="max-h-96 overflow-y-auto">
                             <div class="px-4 py-6 text-center text-gray-500 text-sm">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="mx-auto mb-2 text-gray-300">
                                     <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                                     <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                                 </svg>
                                 <p>No new notifications</p>
                             </div>
                         </div>
                     </div>
                 </div>

                <!-- User Profile Dropdown -->
                <div class="relative">
                    <button onclick="toggleDropdown()" class="flex items-center gap-2 pl-1 pr-2 py-1 rounded-full hover:bg-gray-100 transition-all duration-200 border border-transparent hover:border-gray-200">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-red to-brand-red-light flex items-center justify-center shadow-md ring-2 ring-white overflow-hidden">
                            <img src="../../assets/img/person.jpg" alt="User Profile" class="w-full h-full object-cover">
                        </div>
                        <div class="hidden sm:block text-left mr-1">
                            <p class="text-xs font-semibold text-gray-700 leading-tight max-w-20 truncate">
                                <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'System Admin'; ?>
                            </p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down hidden sm:block w-3.5 h-3.5 text-gray-400 transition-transform duration-200" id="dropdown-arrow">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="dropdown-menu" class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden opacity-0 invisible transition-all duration-200">
                        <div class="hidden sm:block px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-50">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-brand-red to-brand-red-light flex items-center justify-center shadow-lg overflow-hidden">
                                    <img src="/project/assets/img/person.jpg" alt="User Profile" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-900 truncate">
                                        <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'System Admin'; ?>
                                    </p>
                                    <p class="text-xs text-gray-500 truncate">
                                        <?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'admin@example.com'; ?>
                                    </p>
                                    <span class="inline-flex mt-1 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider bg-red-500/10 text-red-600 border border-red-500/20">SYSTEM ADMIN</span>
                                </div>
                            </div>
                        </div>
                        <div class="py-2">
                            <!-- Menu items removed as requested -->
                        </div>
                        <div class="border-t border-gray-100 py-2">
                            <a href="/project/index/logout.php" class="flex items-center gap-3 px-5 py-3 w-full text-left hover:bg-red-50 text-red-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-out w-5 h-5 sm:w-4 sm:h-4">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" x2="9" y1="12" y2="12"></line>
                                </svg>
                                <span class="text-base sm:text-sm font-medium">Sign Out</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div id="notification-container"></div>