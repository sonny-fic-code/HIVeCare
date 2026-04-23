<?php
// Start session
session_start();

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Ensure prescription table has patient_id column
try {
    $stmt = $db->prepare("SHOW COLUMNS FROM patient_prescription_records LIKE 'patient_id'");
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE patient_prescription_records ADD COLUMN patient_id INT(11) NOT NULL AFTER appointment_id");
        $db->exec("ALTER TABLE patient_prescription_records ADD KEY idx_patient_id (patient_id)");
    }
    // Populate patient_id for existing records
    $db->exec("UPDATE patient_prescription_records ppr
               JOIN patient_doctor_appointments pda ON ppr.appointment_id = pda.appointment_id
               SET ppr.patient_id = pda.patient_id
               WHERE ppr.patient_id = 0 OR ppr.patient_id IS NULL");
} catch (PDOException $e) {
    // Table might not exist yet or update failed, continue
}

// Resolve patient_id
$patient_id = $_SESSION['patient_id'] ?? null;
if (!$patient_id) {
    $s = $db->prepare("SELECT patient_id FROM patients WHERE username = ?");
    $s->execute([$_SESSION['username']]);
    $pat = $s->fetch(PDO::FETCH_ASSOC);
    if (!$pat) { header('Location: /project/index/login.php'); exit; }
    $patient_id = $pat['patient_id'];
}

$query = "SELECT * FROM patient_prescription_records WHERE patient_id = ? ORDER BY appointment_date DESC";
$stmt = $db->prepare($query);
$stmt->execute([$patient_id]);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check if user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'patient') {
    header('Location: /project/index/login.php');
    exit;
}

// Include header
include 'header.php';
?>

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
                                <h1 class="text-xl sm:text-2xl font-bold text-brand-red">Prescription</h1>
                                <p class="text-sm text-gray-500">View your prescriptions</p>
                            </div>
                        </div>
                        <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-brand-red/10 text-brand-red border border-brand-red/20">PATIENT Dashboard</span>
                    </div>
                </div>
            </div>
            <div class="relative p-3 sm:p-4 md:p-6 lg:p-8 min-h-[calc(100vh-4rem)]" style="margin-top:100px">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Prescription Records</h2>
                            <p class="text-xs text-gray-400 mt-0.5">View and manage your prescriptions</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-brand-red text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Appointment ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Doctor Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Appointment Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Appointment Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Prescription</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($records as $record): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo $record['appointment_id']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $record['doctor_name']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $record['appointment_date']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $record['appointment_time']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors" onclick="showPrescriptionModal(<?php echo htmlspecialchars(json_encode($record)); ?>)">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                            <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/>
                                        </svg>
                                        View
                                    </button>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="flex gap-2">
                                        <button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-green-50 text-green-700 border border-green-200 text-xs font-semibold hover:bg-green-100 transition-colors" onclick="showDownloadModal(<?php echo htmlspecialchars(json_encode($record)); ?>)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                                <polyline points="7 10 12 15 17 10"/>
                                                <line x1="12" y1="15" x2="12" y2="3"/>
                                            </svg>
                                            Download
                                        </button>
                                        <button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-brand-red border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors" onclick="confirmDeletePrescription(<?php echo $record['id']; ?>)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                                <path d="M10 11v6"/>
                                                <path d="M14 11v6"/>
                                                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Prescription Modal -->
    <div id="prescriptionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-brand-red text-white px-6 py-4 rounded-t-xl flex items-center justify-between">
                <h3 class="text-xl font-bold">Prescription Details</h3>
                <button onclick="closePrescriptionModal()" class="text-white/70 hover:text-white hover:bg-white/20 transition-colors p-2 rounded-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="p-6">
                <div id="prescriptionContent" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Appointment ID</label>
                            <p id="modalAppointmentId" class="text-gray-900"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Doctor Name</label>
                            <p id="modalDoctorName" class="text-gray-900"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Appointment Date</label>
                            <p id="modalDate" class="text-gray-900"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Appointment Time</label>
                            <p id="modalTime" class="text-gray-900"></p>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Prescription</label>
                        <p id="modalPrescription" class="text-gray-700 whitespace-pre-line bg-gray-50 p-3 rounded"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Download Modal -->
    <div id="downloadModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full mx-4">
            <div class="bg-brand-red text-white px-6 py-4 rounded-t-xl flex items-center justify-between">
                <h3 class="text-xl font-bold">Download Prescription</h3>
                <button onclick="closeDownloadModal()" class="text-white/70 hover:text-white hover:bg-white/20 transition-colors p-2 rounded-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <p class="text-sm text-gray-600">Choose download format:</p>
                <div class="space-y-3">
                    <button onclick="downloadPrescription('pdf')" class="w-full flex items-center gap-3 px-4 py-3 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors text-left">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-red-600">
                            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                        <div>
                            <div class="font-semibold text-gray-900">PDF Document</div>
                            <div class="text-xs text-gray-500">Formatted document with prescription details</div>
                        </div>
                    </button>
                    <button onclick="downloadPrescription('txt')" class="w-full flex items-center gap-3 px-4 py-3 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors text-left">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-600">
                            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" x2="8" y1="13" y2="13"/>
                            <line x1="16" x2="8" y1="17" y2="17"/>
                        </svg>
                        <div>
                            <div class="font-semibold text-gray-900">Text File</div>
                            <div class="text-xs text-gray-500">Plain text format</div>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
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
                <h3 class="text-xl font-bold text-gray-900 text-center">Delete Prescription?</h3>
                <p class="text-sm text-gray-500 text-center mt-2 leading-relaxed">
                    Are you sure you want to delete this prescription?<br>
                    <span class="font-semibold text-brand-red">This action cannot be undone.</span>
                </p>
            </div>
            <!-- Action Buttons -->
            <div class="flex items-center gap-3 px-6 pb-6 pt-2">
                <button onclick="closeDeleteModal()" class="flex-1 px-5 py-3 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition-colors">
                    No, Keep It
                </button>
                <button id="confirmDeleteBtn" class="flex-1 px-5 py-3 rounded-xl bg-brand-red text-white text-sm font-bold hover:bg-brand-red/90 transition-all shadow-lg hover:shadow-brand-red/30 disabled:opacity-50 disabled:cursor-not-allowed">
                    Yes, Delete It
                </button>
            </div>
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

    function toggleNotificationDropdown() {
        const dropdown = document.getElementById('notification-dropdown');
        dropdown.classList.toggle('opacity-0');
        dropdown.classList.toggle('invisible');
    }

    function showPrescriptionModal(record) {
        document.getElementById('modalAppointmentId').textContent = record.appointment_id;
        document.getElementById('modalDoctorName').textContent = record.doctor_name;
        document.getElementById('modalDate').textContent = record.appointment_date;
        document.getElementById('modalTime').textContent = record.appointment_time;
        document.getElementById('modalPrescription').textContent = record.prescription_text;
        document.getElementById('prescriptionModal').classList.remove('hidden');
    }

    function closePrescriptionModal() {
        document.getElementById('prescriptionModal').classList.add('hidden');
    }

    let currentDownloadRecord = null;

    function showDownloadModal(record) {
        currentDownloadRecord = record;
        document.getElementById('downloadModal').classList.remove('hidden');
    }

    function closeDownloadModal() {
        document.getElementById('downloadModal').classList.add('hidden');
        currentDownloadRecord = null;
    }

    function downloadPrescription(format) {
        if (!currentDownloadRecord) return;

        const content = `PRESCRIPTION RECORD

Appointment ID: ${currentDownloadRecord.appointment_id}
Doctor Name: ${currentDownloadRecord.doctor_name}
Appointment Date: ${currentDownloadRecord.appointment_date}
Appointment Time: ${currentDownloadRecord.appointment_time}

PRESCRIPTION:
${currentDownloadRecord.prescription_text}

Generated on: ${new Date().toLocaleString()}`;

        if (format === 'txt') {
            // Download as text file
            const blob = new Blob([content], { type: 'text/plain' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `prescription_${currentDownloadRecord.appointment_id}.txt`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        } else if (format === 'pdf') {
            // For PDF, we'll create a simple HTML and use print-to-PDF functionality
            // In a real application, you'd use a library like jsPDF or server-side PDF generation
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Prescription - Appointment ${currentDownloadRecord.appointment_id}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 40px; }
                        .header { border-bottom: 2px solid #dc2626; padding-bottom: 20px; margin-bottom: 30px; }
                        .prescription { background: #f9f9f9; padding: 20px; border-left: 4px solid #dc2626; white-space: pre-line; }
                        .details { margin-bottom: 20px; }
                        .label { font-weight: bold; color: #374151; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1 style="color: #dc2626; margin: 0;">Medical Prescription</h1>
                        <p style="color: #6b7280; margin: 5px 0;">Generated on ${new Date().toLocaleString()}</p>
                    </div>
                    <div class="details">
                        <p><span class="label">Appointment ID:</span> ${currentDownloadRecord.appointment_id}</p>
                        <p><span class="label">Doctor Name:</span> ${currentDownloadRecord.doctor_name}</p>
                        <p><span class="label">Appointment Date:</span> ${currentDownloadRecord.appointment_date}</p>
                        <p><span class="label">Appointment Time:</span> ${currentDownloadRecord.appointment_time}</p>
                    </div>
                    <div class="prescription">
                        <h3 style="margin-top: 0; color: #dc2626;">Prescription</h3>
                        ${currentDownloadRecord.prescription_text.replace(/\n/g, '<br>')}
                    </div>
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }

        closeDownloadModal();
    }

    // Delete Prescription Functions
    let prescriptionToDelete = null;

    function confirmDeletePrescription(prescriptionId) {
        prescriptionToDelete = prescriptionId;
        document.getElementById('deleteConfirmModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        prescriptionToDelete = null;
        document.getElementById('deleteConfirmModal').classList.add('hidden');
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
        if (!prescriptionToDelete) return;

        const prescriptionId = prescriptionToDelete;
        closeDeleteModal();

        this.disabled = true;
        this.textContent = 'Deleting...';

        try {
            const response = await fetch('/project/controllers/patient/records.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'delete_prescription', prescription_id: prescriptionId })
            });
            const result = await response.json();
            if (result.success) {
                // Remove the row from the table
                const row = document.querySelector(`button[onclick*="confirmDeletePrescription(${prescriptionId})"]`).closest('tr');
                row.remove();
                showToast('Prescription deleted successfully.');
            } else {
                showToast(result.message || 'Failed to delete prescription', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('Network error occurred', 'error');
        } finally {
            this.disabled = false;
            this.textContent = 'Yes, Delete It';
        }
    });

    // Close modals when clicking overlay
    document.getElementById('prescriptionModal').addEventListener('click', function(e) {
        if (e.target === this) closePrescriptionModal();
    });
    document.getElementById('downloadModal').addEventListener('click', function(e) {
        if (e.target === this) closeDownloadModal();
    });
    document.getElementById('deleteConfirmModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

    // Toast notification function
    function showToast(message, type = 'success') {
        const existingToast = document.getElementById('prescriptionToast');
        if (existingToast) existingToast.remove();

        const colors = type === 'success' ? 'bg-green-600 text-white' : 'bg-red-600 text-white';
        const icon = type === 'success'
            ? '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>'
            : '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';

        const toast = document.createElement('div');
        toast.id = 'prescriptionToast';
        toast.className = `fixed bottom-6 right-6 z-[9999] flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-2xl ${colors} text-sm font-semibold transition-all duration-300 opacity-0 translate-y-4`;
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
</script>

</body>
</html>