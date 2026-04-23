<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'patient') {
    header('Location: /project/index/login.php');
    exit;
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

                    <!-- Welcome Section -->
                    <div class="bg-brand-red rounded-2xl p-6 sm:p-8 text-white shadow-xl">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-6">
                            <div class="flex items-center gap-6">
                                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-white/20 backdrop-blur-sm flex items-center justify-center ring-4 ring-white/30">
                                    <img src="/project/assets/img/person.jpg" alt="Patient Profile" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <h1 class="text-2xl sm:text-4xl font-bold mb-2">Welcome, <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Patient'; ?>! 👋</h1>
                                    <p class="text-lg opacity-90 mb-1">Patient Dashboard</p>
                                    <p class="text-sm opacity-75">Manage your health records and appointments</p>
                                </div>
                            </div>
                            <div class="text-center sm:text-right">
                                <div class="text-3xl font-bold"><?php echo date('M j, Y'); ?></div>
                                <div class="text-sm opacity-75"><?php echo date('l'); ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Key Metrics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                        <!-- Doctor Appointments -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Doctor Appointments</p>
                                    <p class="text-2xl font-bold text-gray-900" id="appointments-count">—</p>
                                    <p class="text-xs text-gray-500 mt-1">Scheduled & completed</p>
                                </div>
                                <div class="w-12 h-12 bg-brand-red/10 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red">
                                        <path d="M8 2v4"></path>
                                        <path d="M16 2v4"></path>
                                        <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                                        <path d="M3 10h18"></path>
                                        <path d="M9 16 2 23l3-3 4 4L22 7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Counselling Sessions -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Counselling Sessions</p>
                                    <p class="text-2xl font-bold text-gray-900" id="counselling-count">—</p>
                                    <p class="text-xs text-gray-500 mt-1">Mental health support</p>
                                </div>
                                <div class="w-12 h-12 bg-brand-gold/10 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-gold-dark">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Medication Orders -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Medication Orders</p>
                                    <p class="text-2xl font-bold text-gray-900" id="medications-count">—</p>
                                    <p class="text-xs text-gray-500 mt-1">Prescription management</p>
                                </div>
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600">
                                        <path d="M10.5 6.5V9.5"></path>
                                        <path d="M14 7l-4 4"></path>
                                        <path d="M14 11l-4-4"></path>
                                        <path d="M10.5 13.5V16.5"></path>
                                        <path d="M4 2v20l16-10L4 2z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Test Bookings -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Test Bookings</p>
                                    <p class="text-2xl font-bold text-gray-900" id="tests-count">—</p>
                                    <p class="text-xs text-gray-500 mt-1">Health screenings</p>
                                </div>
                                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-purple-600">
                                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="16" x2="8" y1="13" y2="13"></line>
                                        <line x1="16" x2="8" y1="17" y2="17"></line>
                                        <line x1="10" x2="8" y1="9" y2="9"></line>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Section -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                        <!-- Health Activities Chart -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-900">Health Activities Overview</h3>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 6v6l4 2"></path>
                                </svg>
                            </div>
                            <div class="h-64">
                                <canvas id="healthChart"></canvas>
                            </div>
                        </div>

                        <!-- Monthly Trends Chart -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-900">Monthly Trends</h3>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400">
                                    <path d="M3 3v18h18"></path>
                                    <path d="M18 9V3"></path>
                                    <path d="M13 9V3"></path>
                                    <path d="M8 9V3"></path>
                                </svg>
                            </div>
                            <div class="h-64">
                                <canvas id="trendsChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Patient Information Card -->
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="m16 16 2 2 4-4"></path>
                                </svg>
                                Patient Information
                            </h3>
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                                Active
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Username</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Not specified'; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Patient Code</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['patient_code']) ? htmlspecialchars($_SESSION['patient_code']) : 'Not available'; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Registration Date</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['registration_date']) ? htmlspecialchars($_SESSION['registration_date']) : 'Not specified'; ?></p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Email</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'Not specified'; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Account Status</p>
                                    <p class="text-lg font-semibold text-green-600">Active</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Last Login</p>
                                    <p class="text-lg font-semibold text-gray-900"><?php echo date('M j, Y'); ?></p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="bg-brand-red/5 border border-brand-red/10 rounded-lg p-4">
                                    <p class="text-sm font-medium text-gray-600 mb-2">Health Summary</p>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Total Appointments:</span>
                                            <span class="text-sm font-semibold text-brand-red" id="summary-appointments">—</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Completed Tests:</span>
                                            <span class="text-sm font-semibold text-brand-red" id="summary-tests">—</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Active Medications:</span>
                                            <span class="text-sm font-semibold text-brand-red" id="summary-meds">—</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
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

    // Charts variables
    let healthChart;
    let trendsChart;

    // Initialize charts
    document.addEventListener('DOMContentLoaded', function() {
        // Health Activities Chart
        const healthCtx = document.getElementById('healthChart').getContext('2d');
        healthChart = new Chart(healthCtx, {
            type: 'doughnut',
            data: {
                labels: ['Doctor Appointments', 'Counselling Sessions', 'Medication Orders', 'Test Bookings'],
                datasets: [{
                    data: [0, 0, 0, 0],
                    backgroundColor: [
                        'rgba(220, 38, 38, 0.8)', // brand-red
                        'rgba(245, 158, 11, 0.8)', // brand-gold
                        'rgba(34, 197, 94, 0.8)', // green
                        'rgba(147, 51, 234, 0.8)' // purple
                    ],
                    borderColor: [
                        'rgb(220, 38, 38)',
                        'rgb(245, 158, 11)',
                        'rgb(34, 197, 94)',
                        'rgb(147, 51, 234)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });

        // Trends Chart (placeholder - could be monthly data)
        const trendsCtx = document.getElementById('trendsChart').getContext('2d');
        trendsChart = new Chart(trendsCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Activities',
                    data: [0, 0, 0, 0, 0, 0],
                    borderColor: 'rgb(220, 38, 38)',
                    backgroundColor: 'rgba(220, 38, 38, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Load chart data
        loadChartData();
    });

    function loadChartData() {
        fetch('/project/controllers/patient/chart_data.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update stats cards
                    document.getElementById('appointments-count').textContent = data.doctorAppointments || 0;
                    document.getElementById('counselling-count').textContent = data.counsellingSessions || 0;
                    document.getElementById('medications-count').textContent = data.medications || 0;
                    document.getElementById('tests-count').textContent = data.testResults || 0;

                    // Update health chart
                    if (healthChart) {
                        healthChart.data.datasets[0].data = [
                            data.doctorAppointments || 0,
                            data.counsellingSessions || 0,
                            data.medications || 0,
                            data.testResults || 0
                        ];
                        healthChart.update();
                    }

                    // Update trends chart (placeholder data)
                    if (trendsChart) {
                        // For now, just show cumulative data
                        const total = (data.doctorAppointments || 0) + (data.counsellingSessions || 0) +
                                     (data.medications || 0) + (data.testResults || 0);
                        trendsChart.data.datasets[0].data = [
                            Math.round(total * 0.1),
                            Math.round(total * 0.2),
                            Math.round(total * 0.4),
                            Math.round(total * 0.6),
                            Math.round(total * 0.8),
                            total
                        ];
                        trendsChart.update();
                    }

                    // Update summary stats
                    document.getElementById('summary-appointments').textContent = data.doctorAppointments || 0;
                    document.getElementById('summary-tests').textContent = data.testResults || 0;
                    document.getElementById('summary-meds').textContent = data.medications || 0;
                }
            })
            .catch(error => console.error('Error loading chart data:', error));
    }
</script>

</body>
</html>