<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'doctor') {
    header('Location: /project/index/login.php'); exit;
}
include 'header.php';
?>

<div class="flex min-h-screen pt-16">
    <!-- Sidebar -->
    <div class="hidden lg:block">
        <aside class="fixed left-0 top-14 sm:top-16 bottom-0 z-20 w-72 bg-brand-red text-white border-r border-brand-red-dark shadow-xl flex flex-col">
            <button class="absolute -right-3 top-6 w-7 h-7 bg-brand-red-dark border border-brand-red-light rounded-full shadow-lg flex items-center justify-center text-gray-300 hover:text-brand-gold hover:scale-110 transition-all z-50" onclick="toggleSidebar()">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4" id="sidebar-toggle-icon"><path d="m15 18-6-6 6-6"></path></svg>
            </button>
            <!-- Profile -->
            <div class="p-4 border-b border-white/10">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5">
                    <div class="relative">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-brand-gold to-yellow-600 p-[2px]">
                            <div class="w-full h-full rounded-full bg-brand-red overflow-hidden">
                                <img src="/project/assets/img/doc.jpg" alt="Profile" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 border-2 border-brand-red rounded-full"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Doctor'); ?></p>
                        <p class="text-xs text-gray-400 truncate"><?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></p>
                        <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-brand-gold/20 text-brand-gold uppercase tracking-wide">DOCTOR</span>
                    </div>
                </div>
            </div>
            <!-- Navigation -->
            <nav class="flex-1 p-2 sm:p-3 space-y-1 overflow-y-auto scrollbar-thin scrollbar-thumb-white/10 hover:scrollbar-thumb-white/20">
                <!-- Dashboard -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/doctor/index.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                            <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                            <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                            <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Dashboard</span>
                    </a>
                </div>

                <!-- My Appointments -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/doctor/appointments.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-check w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M8 2v4"></path>
                            <path d="M16 2v4"></path>
                            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                            <path d="M3 10h18"></path>
                            <path d="m9 16 2 2 4-4"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">My Appointments</span>
                    </a>
                </div>

                <!-- My Availability -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/doctor/availability.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">My Availability</span>
                    </a>
                </div>

                <!-- Consultation Notes -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold transform scale-[1.02]" href="/project/views/doctor/notes.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110">
                            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" x2="8" y1="13" y2="13"></line>
                            <line x1="16" x2="8" y1="17" y2="17"></line>
                            <line x1="10" x2="8" y1="9" y2="9"></line>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width: 180px; opacity: 1; overflow: hidden;">Consultation Notes</span>
                    </a>
                </div>

                <!-- Feedback -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/doctor/feedback.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width: 180px; opacity: 1; overflow: hidden;">Feedback</span>
                    </a>
                </div>
            </nav>
            <div class="border-t border-white/10 bg-black/20 p-3">
                <a href="/project/index/help.php" class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                    <span class="ml-3 text-sm font-medium">Help &amp; Support</span>
                </a>
            </div>
        </aside>
    </div>

    <!-- Main Content -->
    <main class="flex-1 lg:ml-72 min-h-screen">
        <!-- Top bar -->
        <div class="hidden sm:block fixed top-16 right-0 left-0 lg:left-72 z-20 bg-white border-b border-gray-200">
            <div class="px-6 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-1 h-8 rounded-full bg-gradient-to-b from-brand-red to-brand-red-light"></div>
                    <div>
                        <h1 class="text-2xl font-bold text-brand-red">My Consultation Notes</h1>
                        <p class="text-sm text-gray-500">View and manage patient consultation notes</p>
                    </div>
                </div>
                <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-brand-red/10 text-brand-red border border-brand-red/20">DOCTOR Dashboard</span>
            </div>
        </div>

        <div class="p-4 md:p-8" style="margin-top:100px">
            <!-- Stats -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
                    <div class="text-2xl font-bold text-brand-red" id="statTotal">—</div>
                    <div class="text-sm text-gray-500 mt-1">Total Notes</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
                    <div class="text-2xl font-bold text-green-600" id="statFilled">—</div>
                    <div class="text-sm text-gray-500 mt-1">Filled In</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
                    <div class="text-2xl font-bold text-amber-500" id="statPending">—</div>
                    <div class="text-sm text-gray-500 mt-1">Pending</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
                    <div class="text-2xl font-bold text-blue-600" id="statToday">—</div>
                    <div class="text-sm text-gray-500 mt-1">Today</div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900">Consultation Notes</h2>
                    <button onclick="loadNotes()" class="text-xs px-4 py-2 bg-brand-red text-white rounded-lg hover:bg-brand-red/90 font-semibold transition-colors">Refresh</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-brand-red text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Patient Code</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Time</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Consultation Notes</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="notesTableBody" class="bg-white divide-y divide-gray-100">
                            <tr><td colspan="5" class="px-6 py-10 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-brand-red"></div>
                                    <p class="text-sm text-gray-400">Loading notes...</p>
                                </div>
                            </td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- ── Note Edit Modal ─────────────────────────────────────────────────── -->
<div id="noteModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[92vh] flex flex-col">
        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-brand-red text-white rounded-t-2xl">
            <h3 class="text-lg font-bold">Consultation Notes</h3>
            <button onclick="closeNoteModal()" class="p-1.5 rounded-full hover:bg-white/20 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="overflow-y-auto flex-1 p-6 space-y-6">
            <!-- Patient summary -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Patient Code</p>
                    <p class="text-sm font-bold text-gray-900 mt-1" id="mPatientCode">—</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</p>
                    <p class="text-sm font-bold text-gray-900 mt-1" id="mDate">—</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Time</p>
                    <p class="text-sm font-bold text-gray-900 mt-1" id="mTime">—</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Doctor</p>
                    <p class="text-sm font-bold text-gray-900 mt-1" id="mDoctor">—</p>
                </div>
            </div>

            <!-- Note fields -->
            <input type="hidden" id="mNoteId">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Chief Complaint</label>
                    <textarea id="fChiefComplaint" rows="3" placeholder="Patient's main reason for visit..." class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent resize-none transition-all"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Symptoms &amp; Observations</label>
                    <textarea id="fSymptoms" rows="4" placeholder="Describe observed symptoms and clinical findings..." class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent resize-none transition-all"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Test Results</label>
                    <textarea id="fTestResults" rows="3" placeholder="Laboratory or diagnostic test results..." class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent resize-none transition-all"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Diagnosis</label>
                    <textarea id="fDiagnosis" rows="3" placeholder="Clinical diagnosis..." class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent resize-none transition-all"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Prescription</label>
                    <textarea id="fPrescription" rows="4" placeholder="Medications, dosage, and instructions..." class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent resize-none transition-all"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Follow-Up Plan</label>
                    <textarea id="fFollowUp" rows="3" placeholder="Next steps, referrals, follow-up date..." class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent resize-none transition-all"></textarea>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-3 bg-gray-50 rounded-b-2xl">
            <button type="button" onclick="closeNoteModal()" class="px-6 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-100 transition-colors">Cancel</button>
            <button type="button" id="saveNoteBtn" onclick="saveNote()" class="px-8 py-2.5 rounded-xl bg-brand-red text-white text-sm font-bold hover:bg-brand-red/90 transition-all shadow-lg">Save Note</button>
        </div>
    </div>
</div>

<!-- ── Delete Confirm Modal ───────────────────────────────────────────── -->
<div id="deleteNoteModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center">
        <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-red-600"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-2">Delete Note?</h3>
        <p class="text-sm text-gray-500 mb-6">This consultation note will be permanently deleted. This cannot be undone.</p>
        <div class="flex gap-3">
            <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Cancel</button>
            <button id="confirmDeleteBtn" class="flex-1 px-4 py-2.5 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 transition-colors">Delete</button>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="notesT" class="fixed bottom-6 right-6 z-[9999] hidden items-center gap-3 px-5 py-3.5 rounded-xl shadow-2xl text-sm font-semibold"></div>

<script>
    function toggleSidebar() {
        const aside = document.querySelector('aside');
        aside.classList.toggle('sidebar-collapsed');
    }

    const API = '/project/controllers/doctor/notes.php';
    let allNotes = [];
    let pendingDeleteId = null;

    // ── Load Notes ────────────────────────────────────────────────────────
    async function loadNotes() {
        const tbody = document.getElementById('notesTableBody');
        tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-10 text-center"><div class="flex flex-col items-center gap-3"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-brand-red"></div><p class="text-sm text-gray-400">Loading...</p></div></td></tr>';
        try {
            const res  = await fetch(API, { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({action:'get_notes'}) });
            const data = await res.json();
            if (!data.success) throw new Error(data.message);
            allNotes = data.notes || [];
            renderStats(allNotes);
            renderTable(allNotes);
        } catch(e) {
            tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-8 text-center text-red-500">Error: ${e.message}</td></tr>`;
        }
    }

    function renderStats(notes) {
        const today = new Date().toISOString().slice(0,10);
        const filled  = notes.filter(n => n.chief_complaint || n.diagnosis || n.prescription).length;
        const pending  = notes.length - filled;
        const todayC   = notes.filter(n => n.appointment_date === today).length;
        document.getElementById('statTotal').textContent   = notes.length;
        document.getElementById('statFilled').textContent  = filled;
        document.getElementById('statPending').textContent = pending;
        document.getElementById('statToday').textContent   = todayC;
    }

    function renderTable(notes) {
        const tbody = document.getElementById('notesTableBody');
        if (!notes.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-10 text-center text-gray-400">No consultation notes found.</td></tr>';
            return;
        }
        tbody.innerHTML = notes.map(n => {
            const hasFilled = n.chief_complaint || n.diagnosis || n.prescription;
            const noteBadge = hasFilled
                ? `<button onclick="openNote(${n.note_id})" title="View / Edit Note" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-brand-red/10 text-brand-red border border-brand-red/20 rounded-lg text-xs font-semibold hover:bg-brand-red hover:text-white transition-all">
                       <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/></svg>
                       Notes
                   </button>`
                : `<button onclick="openNote(${n.note_id})" title="Add Note" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 text-amber-600 border border-amber-200 rounded-lg text-xs font-semibold hover:bg-amber-500 hover:text-white transition-all">
                       <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                       Add Notes
                   </button>`;

            return `<tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 text-sm font-semibold text-gray-900">${n.patient_code}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${new Date(n.appointment_date+'T00:00:00').toLocaleDateString()}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${new Date('2000-01-01T'+n.appointment_time).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'})}</td>
                <td class="px-6 py-4">${noteBadge}</td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <button onclick="sendToPatient(${n.note_id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors" title="Send to Patient">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            Send
                        </button>
                        <button onclick="openNote(${n.note_id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-gray-50 text-gray-700 border border-gray-200 text-xs font-semibold hover:bg-gray-100 transition-colors" title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Edit
                        </button>
                        <button onclick="confirmDelete(${n.note_id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors" title="Delete">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                            Delete
                        </button>
                    </div>
                </td>
            </tr>`;
        }).join('');
    }

    // ── Note Modal ─────────────────────────────────────────────────────────
    async function openNote(noteId) {
        document.getElementById('noteModal').classList.remove('hidden');
        // fetch note data
        try {
            const res  = await fetch(API, { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({action:'get_note', note_id: noteId}) });
            const data = await res.json();
            if (!data.success) throw new Error(data.message);
            const n = data.note;
            document.getElementById('mNoteId').value      = n.note_id;
            document.getElementById('mPatientCode').textContent = n.patient_code;
            document.getElementById('mDate').textContent  = new Date(n.appointment_date+'T00:00:00').toLocaleDateString();
            document.getElementById('mTime').textContent  = new Date('2000-01-01T'+n.appointment_time).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
            document.getElementById('mDoctor').textContent = n.doctor_name;
            document.getElementById('fChiefComplaint').value = n.chief_complaint       || '';
            document.getElementById('fSymptoms').value       = n.symptoms_observations || '';
            document.getElementById('fTestResults').value    = n.test_results          || '';
            document.getElementById('fDiagnosis').value      = n.diagnosis             || '';
            document.getElementById('fPrescription').value   = n.prescription          || '';
            document.getElementById('fFollowUp').value       = n.follow_up_plan        || '';
        } catch(e) {
            showToast('Failed to load note: ' + e.message, 'error');
            closeNoteModal();
        }
    }

    function closeNoteModal() {
        document.getElementById('noteModal').classList.add('hidden');
    }

    async function saveNote() {
        const btn = document.getElementById('saveNoteBtn');
        btn.disabled = true; btn.textContent = 'Saving...';
        try {
            const res  = await fetch(API, {
                method:'POST', headers:{'Content-Type':'application/json'},
                body: JSON.stringify({
                    action:                'save_note',
                    note_id:               document.getElementById('mNoteId').value,
                    chief_complaint:       document.getElementById('fChiefComplaint').value,
                    symptoms_observations: document.getElementById('fSymptoms').value,
                    test_results:          document.getElementById('fTestResults').value,
                    diagnosis:             document.getElementById('fDiagnosis').value,
                    prescription:          document.getElementById('fPrescription').value,
                    follow_up_plan:        document.getElementById('fFollowUp').value,
                })
            });
            const data = await res.json();
            if (data.success) {
                closeNoteModal();
                await loadNotes();
                showToast('Consultation note saved successfully!');
            } else {
                showToast(data.message || 'Failed to save', 'error');
            }
        } catch(e) { showToast('Network error', 'error'); }
        finally { btn.disabled = false; btn.textContent = 'Save Note'; }
    }

    // ── Delete ─────────────────────────────────────────────────────────────
    function confirmDelete(noteId) {
        pendingDeleteId = noteId;
        document.getElementById('deleteNoteModal').classList.remove('hidden');
    }
    function closeDeleteModal() {
        pendingDeleteId = null;
        document.getElementById('deleteNoteModal').classList.add('hidden');
    }
    document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
        if (!pendingDeleteId) return;
        const id = pendingDeleteId;
        closeDeleteModal();
        try {
            const res  = await fetch(API, { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({action:'delete_note', note_id: id}) });
            const data = await res.json();
            if (data.success) { await loadNotes(); showToast('Note deleted.'); }
            else showToast(data.message || 'Failed to delete', 'error');
        } catch(e) { showToast('Network error', 'error'); }
    });

    // ── Send to Patient ─────────────────────────────────────────────────────
    async function sendToPatient(noteId) {
        try {
            const res = await fetch(API, { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({action:'send_to_patient', note_id: noteId}) });
            const data = await res.json();
            if (data.success) {
                showToast('Prescription sent to patient successfully!');
            } else {
                showToast(data.message || 'Failed to send prescription', 'error');
            }
        } catch(e) {
            showToast('Network error', 'error');
        }
    }

    // ── Toast ──────────────────────────────────────────────────────────────
    function showToast(msg, type = 'success') {
        const t = document.getElementById('notesT');
        const colors = type === 'success' ? 'bg-green-600 text-white' : type === 'error' ? 'bg-red-600 text-white' : 'bg-blue-600 text-white';
        t.className = `fixed bottom-6 right-6 z-[9999] flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-2xl text-sm font-semibold ${colors} transition-all opacity-0 translate-y-4`;
        t.textContent = msg;
        requestAnimationFrame(() => { t.style.opacity='1'; t.style.transform='translateY(0)'; });
        setTimeout(() => { t.style.opacity='0'; t.style.transform='translateY(1rem)'; setTimeout(()=>t.className='fixed bottom-6 right-6 z-[9999] hidden',300); }, 3500);
    }

    // Overlay click closes
    document.getElementById('noteModal').addEventListener('click', e => { if(e.target===e.currentTarget) closeNoteModal(); });
    document.getElementById('deleteNoteModal').addEventListener('click', e => { if(e.target===e.currentTarget) closeDeleteModal(); });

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

    // Init
    loadNotes();
</script>
</body>
</html>
