<?php
// Start session
session_start();

// Check if user is logged in and is system admin
if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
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

                <!-- Time Period Selector -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <div class="flex flex-wrap gap-3 mb-6">
                        <button onclick="setTimePeriod('daily')" id="btnDaily" class="px-6 py-3 rounded-xl font-medium transition-all bg-brand-red text-white shadow-md">
                            Daily Reports
                        </button>
                        <button onclick="setTimePeriod('weekly')" id="btnWeekly" class="px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                            Weekly Reports
                        </button>
                        <button onclick="setTimePeriod('monthly')" id="btnMonthly" class="px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                            Monthly Reports
                        </button>
                        <button onclick="setTimePeriod('yearly')" id="btnYearly" class="px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                            Yearly Reports
                        </button>
                    </div>

                    <!-- Download Section -->
                    <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                        <div class="text-sm text-gray-600">
                            <span id="reportPeriod">Daily Report</span> • Generated on <span id="currentDate"><?php echo date('M d, Y'); ?></span>
                        </div>
                        <button onclick="downloadReport()" class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7,10 12,15 17,10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            Download Report
                        </button>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Total Beneficiaries Served -->
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-600">Total Beneficiaries Served</p>
            <p id="statTotalUsers" class="text-3xl font-bold text-gray-900 mt-1">Loading...</p>
            <p class="text-xs text-green-600 mt-1 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-1">
                    <polyline points="23,4 23,10 17,10"/>
                    <path d="M20.49,9A9,9,0,1,1,5.64,5.64L23,10"/>
                </svg>
                <span id="userChange">+5%</span> from last period
            </p>
        </div>
        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-600">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </div>
    </div>
</div>

                    <!-- Healthcare Personnel -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Healthcare Personnel</p>
                                <p id="statPersonnel" class="text-3xl font-bold text-gray-900 mt-1">Loading...</p>
                                <p class="text-xs text-green-600 mt-1 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-1">
                                        <polyline points="23,4 23,10 17,10"/>
                                        <path d="M20.49,9A9,9,0,1,1,5.64,5.64L23,10"/>
                                    </svg>
                                    <span id="personnelChange">+3%</span> from last period
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600">
                                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Test Results Processed -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Test Results Processed</p>
                                <p id="statTestResults" class="text-3xl font-bold text-gray-900 mt-1">Loading...</p>
                                <p class="text-xs text-green-600 mt-1 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-1">
                                        <polyline points="23,4 23,10 17,10"/>
                                        <path d="M20.49,9A9,9,0,1,1,5.64,5.64L23,10"/>
                                    </svg>
                                    <span id="testChange">+8%</span> from last period
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-purple-600">
                                    <path d="M10 14.5 14 9.5"/>
                                    <path d="M14 9.5 18 14.5"/>
                                    <path d="M14 9.5 14 14.5"/>
                                    <path d="M10 14.5 10 9.5"/>
                                    <path d="M12 14.5 12 19.5"/>
                                    <path d="M10 19.5 14 19.5"/>
                                    <path d="M17 3.5 7 3.5"/>
                                    <path d="M17 3.5 14 9.5"/>
                                    <path d="M7 3.5 10 9.5"/>
                                    <path d="M17 3.5 19 5.5"/>
                                    <path d="M7 3.5 5 5.5"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Appointments Scheduled -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Appointments Scheduled</p>
                                <p id="statAppointments" class="text-3xl font-bold text-gray-900 mt-1">Loading...</p>
                                <p class="text-xs text-green-600 mt-1 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-1">
                                        <polyline points="23,4 23,10 17,10"/>
                                        <path d="M20.49,9A9,9,0,1,1,5.64,5.64L23,10"/>
                                    </svg>
                                    <span id="appointmentChange">+12%</span> from last period
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-orange-600">
                                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Overview Table -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">System Overview</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Current system statistics and metrics</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table id="system-overview-table" class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Count</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Last Updated</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Patients</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Loading...</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Active</span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M d, Y H:i'); ?></td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Healthcare Personnel</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Loading...</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Active</span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M d, Y H:i'); ?></td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Doc appointments</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Loading...</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">Completed</span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M d, Y H:i'); ?></td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Test Results</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Loading...</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">Processed</span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M d, Y H:i'); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let currentPeriod = 'daily';
    let currentDate = new Date();

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Test controller accessibility first
        testControllerAccess();
    });

    async function testControllerAccess() {
        try {
            console.log('Testing controller access...');
            const response = await fetch('/project/controllers/systemadmin/reports.php?action=get_stats&period=daily');
            console.log('Controller response status:', response.status);

            if (response.ok) {
                const data = await response.json();
                console.log('Controller response data:', data);

                if (data.success) {
                    console.log('Controller is working! Loading data...');
                    loadStatistics();
                    loadCharts();
                } else {
                    console.error('Controller returned error:', data);
                    showFallbackData();
                }
            } else {
                console.error('Controller HTTP error:', response.status);
                showFallbackData();
            }
        } catch (error) {
            console.error('Controller access test failed:', error);
            showFallbackData();
        }
    }

    function setTimePeriod(period) {
        currentPeriod = period;

        // Update button styles
        document.getElementById('btnDaily').className = period === 'daily' ? 'px-6 py-3 rounded-xl font-medium transition-all bg-brand-red text-white shadow-md' : 'px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        document.getElementById('btnWeekly').className = period === 'weekly' ? 'px-6 py-3 rounded-xl font-medium transition-all bg-brand-red text-white shadow-md' : 'px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        document.getElementById('btnMonthly').className = period === 'monthly' ? 'px-6 py-3 rounded-xl font-medium transition-all bg-brand-red text-white shadow-md' : 'px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        document.getElementById('btnYearly').className = period === 'yearly' ? 'px-6 py-3 rounded-xl font-medium transition-all bg-brand-red text-white shadow-md' : 'px-6 py-3 rounded-xl font-medium transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';

        // Update period display
        const periodText = period.charAt(0).toUpperCase() + period.slice(1) + ' Report';
        document.getElementById('reportPeriod').textContent = periodText;

        // Reload data
        loadStatistics();
        loadCharts();
    }

    async function loadStatistics() {
        try {
            const response = await fetch(`/project/controllers/systemadmin/reports.php?action=get_stats&period=${currentPeriod}`);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                const stats = data.stats;

                // Update the display values
                document.getElementById('statTotalUsers').textContent = stats.total_users.toLocaleString();
                document.getElementById('statPersonnel').textContent = stats.healthcare_personnel.toLocaleString();
                document.getElementById('statTestResults').textContent = stats.test_results.toLocaleString();
                document.getElementById('statAppointments').textContent = stats.appointments.toLocaleString();

                // Update percentage changes
                document.getElementById('userChange').textContent = `${stats.user_change >= 0 ? '+' : ''}${stats.user_change}%`;
                document.getElementById('personnelChange').textContent = `${stats.personnel_change >= 0 ? '+' : ''}${stats.personnel_change}%`;
                document.getElementById('testChange').textContent = `${stats.test_change >= 0 ? '+' : ''}${stats.test_change}%`;
                document.getElementById('appointmentChange').textContent = `${stats.appointment_change >= 0 ? '+' : ''}${stats.appointment_change}%`;

                // Update table values
                updateTableValues(stats);

                // Update colors based on change direction
                updateChangeColor('userChange', stats.user_change);
                updateChangeColor('personnelChange', stats.personnel_change);
                updateChangeColor('testChange', stats.test_change);
                updateChangeColor('appointmentChange', stats.appointment_change);
            } else {
                console.error('Failed to load statistics:', data.error);
                // Show error in UI
                document.getElementById('statTotalUsers').textContent = 'Error loading data';
                document.getElementById('statPersonnel').textContent = 'Error loading data';
                document.getElementById('statTestResults').textContent = 'Error loading data';
                document.getElementById('statAppointments').textContent = 'Error loading data';
            }
        } catch (error) {
            console.error('Error loading statistics:', error);
            // Show error in UI
            document.getElementById('statTotalUsers').textContent = 'Error loading data';
            document.getElementById('statPersonnel').textContent = 'Error loading data';
            document.getElementById('statTestResults').textContent = 'Error loading data';
            document.getElementById('statAppointments').textContent = 'Error loading data';
        }
    }

    function updateTableValues(stats) {
        // Update table row values based on current period
        const tableRows = document.querySelectorAll('#system-overview-table tbody tr');

        // Patients row
        if (tableRows[0]) {
            const cells = tableRows[0].querySelectorAll('td');
            if (cells[1]) cells[1].textContent = stats.total_users.toLocaleString();
        }

        // Healthcare Personnel row
        if (tableRows[1]) {
            const cells = tableRows[1].querySelectorAll('td');
            if (cells[1]) cells[1].textContent = stats.healthcare_personnel.toLocaleString();
        }

        // Doc appointments row
        if (tableRows[2]) {
            const cells = tableRows[2].querySelectorAll('td');
            if (cells[1]) cells[1].textContent = stats.appointments.toLocaleString();
        }

        // Test Results row
        if (tableRows[3]) {
            const cells = tableRows[3].querySelectorAll('td');
            if (cells[1]) cells[1].textContent = stats.test_results.toLocaleString();
        }
    }

    function showFallbackData() {
        console.log('Showing fallback data...');
        // Show zeros if controller is not accessible
        document.getElementById('statTotalUsers').textContent = '0';
        document.getElementById('statPersonnel').textContent = '0';
        document.getElementById('statTestResults').textContent = '0';
        document.getElementById('statAppointments').textContent = '0';

        updateTableValues({
            total_users: 0,
            healthcare_personnel: 0,
            test_results: 0,
            appointments: 0
        });

        // Load empty charts
        loadSampleCharts();
    }

    function loadSampleCharts() {
        console.log('Loading sample charts...');
        // Load sample chart data without AJAX
        try {
            // User Trends Chart
            const userCtx = document.getElementById('userTrendsChart').getContext('2d');
            new Chart(userCtx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Total Users',
                        data: [0, 0, 0, 0, 0, 0, 0],
                        borderColor: '#dc2626',
                        backgroundColor: 'rgba(220, 38, 38, 0.1)',
                        tension: 0.4,
                        fill: true
                    }, {
                        label: 'Test Results',
                        data: [0, 0, 0, 0, 0, 0, 0],
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22, 163, 74, 0.1)',
                        tension: 0.4,
                        fill: true
                    }, {
                        label: 'Appointments',
                        data: [0, 0, 0, 0, 0, 0, 0],
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: true, position: 'top' } },
                    scales: { y: { beginAtZero: true, ticks: { callback: function(value) { return value.toLocaleString(); } } } }
                }
            });

            // Distribution Chart
            const activityCtx = document.getElementById('activityDistributionChart').getContext('2d');
            new Chart(activityCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Test Results', 'Appointments', 'Events'],
                    datasets: [{
                        data: [0, 0, 0],
                        backgroundColor: ['#dc2626', '#16a34a', '#2563eb', '#f59e0b'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true } }
                    }
                }
            });

            console.log('Sample charts loaded successfully');
        } catch (error) {
            console.error('Error loading sample charts:', error);
        }
    }

    function updateChangeColor(elementId, change) {
        const element = document.getElementById(elementId).parentElement;
        element.className = `text-xs mt-1 flex items-center ${change >= 0 ? 'text-green-600' : 'text-red-600'}`;
    }

    function downloadReport() {
        // Open report in new window for printing/saving as PDF
        const reportUrl = `/project/controllers/systemadmin/reports.php?action=download_pdf&period=${currentPeriod}`;
        const reportWindow = window.open(reportUrl, '_blank', 'width=1000,height=800,scrollbars=yes,resizable=yes');

        if (!reportWindow) {
            alert('Please allow popups for this site to view reports.');
        }
    }

    async function loadCharts() {
        try {
            // Destroy existing charts if they exist
            if (window.userTrendsChart) {
                window.userTrendsChart.destroy();
            }
            if (window.activityDistributionChart) {
                window.activityDistributionChart.destroy();
            }

            let trendsData, distributionData;

            try {
                // Fetch user trends data
                const trendsResponse = await fetch(`/project/controllers/systemadmin/reports.php?action=get_user_trends&period=${currentPeriod}`);
                trendsData = await trendsResponse.json();

                // Fetch system distribution data
                const distributionResponse = await fetch(`/project/controllers/systemadmin/reports.php?action=get_system_distribution&period=${currentPeriod}`);
                distributionData = await distributionResponse.json();
            } catch (fetchError) {
                console.error('Chart data fetch failed, using empty data:', fetchError);
                // Use empty data if fetch fails
                trendsData = { success: true, labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'], values: { users: [0, 0, 0, 0, 0, 0, 0], tests: [0, 0, 0, 0, 0, 0, 0], appointments: [0, 0, 0, 0, 0, 0, 0] } };
                distributionData = { success: true, labels: ['Test Results', 'Appointments', 'Events'], values: [0, 0, 0] };
            }

            if (trendsData.success && distributionData.success) {
                // User Growth Trends Chart
                const userCtx = document.getElementById('userTrendsChart').getContext('2d');

                window.userTrendsChart = new Chart(userCtx, {
                    type: 'line',
                    data: {
                        labels: trendsData.labels,
                        datasets: [{
                            label: 'Total Users',
                            data: trendsData.values.users,
                            borderColor: '#dc2626',
                            backgroundColor: 'rgba(220, 38, 38, 0.1)',
                            tension: 0.4,
                            fill: true
                        }, {
                            label: 'Test Results',
                            data: trendsData.values.tests,
                            borderColor: '#16a34a',
                            backgroundColor: 'rgba(22, 163, 74, 0.1)',
                            tension: 0.4,
                            fill: true
                        }, {
                            label: 'Appointments',
                            data: trendsData.values.appointments,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return value.toLocaleString();
                                    }
                                }
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'index'
                        }
                    }
                });

                // System Activity Distribution Chart
                const activityCtx = document.getElementById('activityDistributionChart').getContext('2d');

                window.activityDistributionChart = new Chart(activityCtx, {
                    type: 'doughnut',
                    data: {
                        labels: distributionData.labels,
                        datasets: [{
                            data: distributionData.values,
                            backgroundColor: ['#dc2626', '#16a34a', '#2563eb', '#f59e0b'],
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
                                    padding: 15,
                                    usePointStyle: true
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                        return `${label}: ${value.toLocaleString()} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            } else {
                console.error('Failed to load chart data');
            }
        } catch (error) {
            console.error('Error loading charts:', error);
            loadSampleCharts();
        }
    }

</script>

</body>
</html>