<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'patient') {
    header('Location: /project/index/login.php');
    exit;
}

require_once '../../config/database.php';
require_once '../../models/patient/PatientSelftestResults.php';
require_once '../../models/patient/PatientFacilitybasedtestResults.php';

$database = new Database();
$pdo = $database->getConnection();

// Resolve patient_id
$patient_id = $_SESSION['patient_id'] ?? null;
if (!$patient_id) {
    $s = $pdo->prepare("SELECT patient_id FROM patients WHERE username = ? OR email = ? LIMIT 1");
    $s->execute([$_SESSION['username'], $_SESSION['email'] ?? '']);
    $pat = $s->fetch(PDO::FETCH_ASSOC);
    if (!$pat) { header('Location: /project/index/login.php'); exit; }
    $patient_id = $pat['patient_id'];
}

// Load data
$selfResultsModel = new PatientSelftestResults($pdo);
$facilityResultsModel = new PatientFacilitybasedtestResults($pdo);
$selfResults = $selfResultsModel->getResults($patient_id);
$facilityResults = $facilityResultsModel->getResults($patient_id);

// Include header
include 'header.php';
?>

<!-- Main Dashboard Content -->
<div class="flex min-h-screen pt-16">
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 transition-all duration-300 ease-in-out min-h-[calc(100vh-4rem)] w-full lg:ml-72">
        <div class="max-w-6xl mx-auto">
            <!-- Header Section -->
            <div class="hidden sm:block fixed top-16 right-0 z-20 bg-white border-b border-gray-200 left-0 lg:left-72" style="transition: left 300ms cubic-bezier(0.4, 0, 0.2, 1);">
                <div class="px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-1 h-8 rounded-full bg-gradient-to-b from-brand-red to-brand-red-light"></div>
                            <div>
                                <h1 class="text-xl sm:text-2xl font-bold text-brand-red">Test Results</h1>
                                <p class="text-sm text-gray-500">View your test results</p>
                            </div>
                        </div>
                        <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-brand-red/10 text-brand-red border border-brand-red/20">PATIENT Dashboard</span>
                    </div>
                </div>
            </div>
            <div class="relative p-3 sm:p-4 md:p-6 lg:p-8 min-h-[calc(100vh-4rem)]" style="margin-top:100px">
                <!-- ════ BUTTONS ROW ════ -->
                <div class="flex gap-2 mb-6">
                    <button onclick="showSelfTable()" id="btnSelfTable" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"/></svg>
                        Self Test Results
                    </button>
                    <button onclick="showFacilityTable()" id="btnFacilityTable" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Facility Based Test Results
                    </button>
                </div>

                <!-- ════ SELF TESTING RESULTS TABLE ════ -->
                <div id="selfTableSection" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Self Test Results</h2>
                            <p class="text-xs text-gray-400 mt-0.5">View your self-test results</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-brand-red text-white">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Order ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Sample Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Sample Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Test Results</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <?php if (empty($selfResults)): ?>
                                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No results found</td></tr>
                                <?php else: ?>
                                <?php foreach ($selfResults as $result): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($result['order_id']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($result['sample_type']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($result['sample_date']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php if ($result['result_file']): ?>
                                        <button onclick="viewPDF('<?php echo htmlspecialchars($result['result_file']); ?>')" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors">View PDF</button>
                                        <?php else: ?>
                                        <span class="text-gray-400">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <div class="flex gap-2">
                                            <?php if ($result['result_file']): ?>
                                            <button onclick="downloadPDF('<?php echo htmlspecialchars($result['result_file']); ?>')" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-gray-50 text-gray-700 border border-gray-200 text-xs font-semibold hover:bg-gray-100 transition-colors">Download</button>
                                            <?php endif; ?>
                                            <button onclick="deleteResult('selftest', <?php echo $result['id']; ?>)" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-700 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ════ FACILITY TESTING RESULTS TABLE ════ -->
                <div id="facilityTableSection" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden" style="display: none;">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Facility Based Test Results</h2>
                            <p class="text-xs text-gray-400 mt-0.5">View your facility test results</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-brand-red text-white">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Booking ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Sample Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Sample Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Test Results</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <?php if (empty($facilityResults)): ?>
                                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No results found</td></tr>
                                <?php else: ?>
                                <?php foreach ($facilityResults as $result): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($result['booking_id']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($result['sample_type']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($result['sample_date']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php if ($result['result_file']): ?>
                                        <button onclick="viewPDF('<?php echo htmlspecialchars($result['result_file']); ?>')" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors">View PDF</button>
                                        <?php else: ?>
                                        <span class="text-gray-400">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <div class="flex gap-2">
                                            <?php if ($result['result_file']): ?>
                                            <button onclick="downloadPDF('<?php echo htmlspecialchars($result['result_file']); ?>')" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-gray-50 text-gray-700 border border-gray-200 text-xs font-semibold hover:bg-gray-100 transition-colors">Download</button>
                                            <?php endif; ?>
                                            <button onclick="deleteResult('facility', <?php echo $result['id']; ?>)" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-700 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

</div>

<!-- Delete Result Confirmation Modal -->
<div id="deleteResultModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full mx-4 overflow-hidden">
        <!-- Icon Header -->
        <div class="flex flex-col items-center pt-8 pb-4 px-6">
            <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-red">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 text-center">Delete Test Result?</h3>
            <p class="text-sm text-gray-500 text-center mt-2 leading-relaxed">
                Are you sure you want to delete this test result?<br>
                <span class="font-semibold text-brand-red">This action cannot be undone.</span>
            </p>
        </div>
        <!-- Action Buttons -->
        <div class="flex items-center gap-3 px-6 pb-6 pt-2">
            <button
                id="deleteResultNo"
                class="flex-1 px-5 py-3 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition-colors">
                No, Keep It
            </button>
            <button
                id="deleteResultYes"
                class="flex-1 px-5 py-3 rounded-xl bg-brand-red text-white text-sm font-bold hover:bg-brand-red/90 transition-all shadow-lg hover:shadow-brand-red/30 disabled:opacity-50 disabled:cursor-not-allowed">
                Yes, Delete It
            </button>
        </div>
    </div>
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

    function showSelfTable() {
        document.getElementById('selfTableSection').style.display = 'block';
        document.getElementById('facilityTableSection').style.display = 'none';
        document.getElementById('btnSelfTable').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md';
        document.getElementById('btnFacilityTable').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
    }

    function showFacilityTable() {
        document.getElementById('selfTableSection').style.display = 'none';
        document.getElementById('facilityTableSection').style.display = 'block';
        document.getElementById('btnSelfTable').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white';
        document.getElementById('btnFacilityTable').className = 'flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md';
    }

    function viewPDF(filename) {
        window.open(`/project/uploads/results/${filename}`, '_blank');
    }

    function downloadPDF(filename) {
        const link = document.createElement('a');
        link.href = `/project/uploads/results/${filename}`;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    function viewResult(id) {
        // For now, just show an alert. You can implement a modal to show details.
        alert('View result details for ID: ' + id);
    }

    let pendingDeleteType = null;
    let pendingDeleteId = null;

    function deleteResult(type, id) {
        pendingDeleteType = type;
        pendingDeleteId = id;
        document.getElementById('deleteResultModal').classList.remove('hidden');
    }

    function closeDeleteResultModal() {
        pendingDeleteType = null;
        pendingDeleteId = null;
        document.getElementById('deleteResultModal').classList.add('hidden');
    }

    document.getElementById('deleteResultNo').addEventListener('click', closeDeleteResultModal);

    // Close on overlay click
    document.getElementById('deleteResultModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteResultModal();
    });

    document.getElementById('deleteResultYes').addEventListener('click', async function() {
        if (!pendingDeleteType || !pendingDeleteId) return;
        const type = pendingDeleteType;
        const id = pendingDeleteId;
        closeDeleteResultModal();

        this.disabled = true;
        try {
            const response = await fetch('/project/controllers/patient/results.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'delete_' + type + '_result',
                    id: id
                })
            });
            const data = await response.json();
            if (data.success) {
                alert('Result deleted successfully');
                location.reload(); // Reload the page to update the table
            } else {
                alert('Error: ' + data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred while deleting the result');
        } finally {
            this.disabled = false;
        }
    });
</script>

</body>
</html>