<?php
// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
// if (!isset($_SESSION['username'])) {
//     header('Location: /index/login.php');
//     exit;
// }

// Check if user is a lab technician
// if ($_SESSION['user_type'] !== 'labtech') {
//     header('Location: /index/login.php');
//     exit;
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Technician Dashboard - HIV Management System</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/global.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom color palette -->
    <style>
        :root {
            --brand-red: #8a1e1e;
            --brand-red-dark: #af1e1e;
            --brand-red-light: #f63b3b;
            --brand-gold: #f0f2bd;
            --brand-gold-dark: #efcd92;
            --brand-gold-light: #F5D742;
            --brand-white: #FFFFFF;
            --brand-gray: #F5F5F5;
            --brand-text: #333333;
            --brand-text-light: #666666;
        }

        .bg-brand-red { background-color: var(--brand-red); }
        .bg-brand-red-dark { background-color: var(--brand-red-dark); }
        .bg-brand-red-light { background-color: var(--brand-red-light); }
        .bg-brand-gold { background-color: var(--brand-gold); }
        .bg-brand-gold-dark { background-color: var(--brand-gold-dark); }
        .bg-brand-gold-light { background-color: var(--brand-gold-light); }
        .bg-brand-white { background-color: var(--brand-white); }
        .bg-brand-gray { background-color: var(--brand-gray); }

        .text-brand-red { color: var(--brand-red); }
        .text-brand-red-dark { color: var(--brand-red-dark); }
        .text-brand-red-light { color: var(--brand-red-light); }
        .text-brand-gold { color: var(--brand-gold); }
        .text-brand-gold-dark { color: var(--brand-gold-dark); }
        .text-brand-gold-light { color: var(--brand-gold-light); }
        .text-brand-white { color: var(--brand-white); }
        .text-brand-gray { color: var(--brand-gray); }
        .text-brand-text { color: var(--brand-text); }
        .text-brand-text-light { color: var(--brand-text-light); }

        .border-brand-red { border-color: var(--brand-red); }
        .border-brand-red-dark { border-color: var(--brand-red-dark); }
        .border-brand-red-light { border-color: var(--brand-red-light); }
        .border-brand-gold { border-color: var(--brand-gold); }
        .border-brand-gold-dark { border-color: var(--brand-gold-dark); }
        .border-brand-gold-light { border-color: var(--brand-gold-light); }
        .border-brand-white { border-color: var(--brand-white); }
        .border-brand-gray { border-color: var(--brand-gray); }

        .ring-brand-red { --tw-ring-color: var(--brand-red); }
        .ring-brand-gold { --tw-ring-color: var(--brand-gold); }

        .sidebar-collapsed {
            width: 80px !important;
        }

        .sidebar-collapsed .sidebar-text {
            opacity: 0 !important;
            max-width: 0 !important;
            overflow: hidden !important;
        }

        .sidebar-collapsed .sidebar-icon-only {
            margin-left: 0 !important;
        }

        .scrollbar-thin::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb {
            background-color: rgba(156, 163, 175, 0.3);
            border-radius: 9999px;
        }

        .scrollbar-thin:hover::-webkit-scrollbar-thumb {
            background-color: rgba(156, 163, 175, 0.5);
        }

        .patient-profile-box {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Top Navigation Bar -->
    <nav class="fixed top-0 left-0 right-0 z-40 bg-white border-b border-gray-200">
        <div class="flex items-center justify-between px-4 py-3">
            <!-- Left side: Logo -->
            <div class="flex items-center gap-3">
                <a href="index.php" class="flex items-center">
                    <img src="../../assets/img/logo.jpg" alt="Logo" class="h-10 w-auto hover:opacity-80 transition-opacity">
                </a>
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
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-navy to-brand-navy-light flex items-center justify-center shadow-md ring-2 ring-white overflow-hidden">
                            <img src="../../assets/img/person.jpg" alt="User Profile" class="w-full h-full object-cover">
                        </div>
                        <div class="hidden sm:block text-left mr-1">
                            <p class="text-xs font-semibold text-gray-700 leading-tight max-w-20 truncate">
                                <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?>
                            </p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down hidden sm:block w-3.5 h-3.5 text-gray-400 transition-transform duration-200" id="dropdown-arrow">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div class="absolute top-full right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden opacity-0 invisible transition-all duration-200 dropdown-menu" id="user-dropdown">
                        <div class="hidden sm:block px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-50">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-brand-navy to-brand-navy-light flex items-center justify-center shadow-lg overflow-hidden">
                                    <img src="../../assets/img/person.jpg" alt="User Profile" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-900 truncate">
                                        <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?>
                                    </p>
                                    <p class="text-xs text-gray-500 truncate">
                                        <?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'user@example.com'; ?>
                                    </p>
                                    <span class="inline-flex mt-1 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider bg-brand-gold/10 text-brand-navy border border-brand-gold/20">LAB TECHNICIAN</span>
                                </div>
                            </div>
                        </div>
                        <div class="py-2">
                        </div>
                        <div class="border-t border-gray-100 py-2">
                            <button onclick="window.location.href='/project/index/logout.php'" class="flex items-center gap-3 px-5 py-3 w-full text-left hover:bg-red-50 text-red-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-out w-5 h-5 sm:w-4 sm:h-4">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" x2="9" y1="12" y2="12"></line>
                                </svg>
                                <span class="text-base sm:text-sm font-medium">Sign Out</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

     <script>
          function toggleDropdown() {
              const dropdown = document.getElementById('user-dropdown');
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

          // Close dropdown when clicking outside
          document.addEventListener('click', function(event) {
              const dropdown = document.getElementById('user-dropdown');
              const profileButton = event.target.closest('[onclick="toggleDropdown()"]');

              if (!profileButton && dropdown && !dropdown.contains(event.target)) {
                  dropdown.classList.remove('opacity-100', 'visible');
                  dropdown.classList.add('opacity-0', 'invisible');
                  document.getElementById('dropdown-arrow').style.transform = 'rotate(0deg)';
              }
          });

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
     </script>
</body>
</html>