<?php
session_start();
if (!isset($_SESSION['username'])) { header('Location: /project/index/login.php'); exit; }
include 'header.php';
?>

<div class="flex min-h-screen pt-16">
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 lg:ml-72 min-h-screen">
        <div class="hidden sm:block fixed top-16 right-0 left-0 lg:left-72 z-20 bg-white border-b border-gray-200" style="transition: left 300ms cubic-bezier(0.4, 0, 0.2, 1);">
            <div class="px-6 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-1 h-8 rounded-full bg-gradient-to-b from-brand-red to-brand-red-light"></div>
                    <div><h1 class="text-2xl font-bold text-brand-red">Preventive Medication</h1><p class="text-sm text-gray-500">Manage your preventive medication orders</p></div>
                </div>
                <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-brand-red/10 text-brand-red border border-brand-red/20">PATIENT Dashboard</span>
            </div>
        </div>

        <div class="max-w-6xl mx-auto">
            <div class="p-4 md:p-8" style="margin-top:100px">
            <!-- ════ STATISTICS ROW ════ -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 mb-4">
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"/><path d="m9 11 4 4"/><path d="m5 19-3 3"/><path d="m14 4 6 6"/></svg>
                        <span class="text-xs font-medium opacity-80">Total Orders</span>
                    </div>
                    <p id="statTotal" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">All Medication</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span class="text-xs font-medium opacity-80">Pending</span>
                    </div>
                    <p id="statPending" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Awaiting Delivery</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span class="text-xs font-medium opacity-80">Delivered</span>
                    </div>
                    <p id="statDelivered" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Completed Orders</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span class="text-xs font-medium opacity-80">Cancelled</span>
                    </div>
                    <p id="statCancelled" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Cancelled Orders</p>
                </div>
            </div>

            <!-- ════ MEDICATION ORDERS TABLE ════ -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Medication Orders</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Manage your preventive medication orders</p>
                    </div>
                    <button onclick="openMedsWizard()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-red text-white rounded-xl text-sm font-bold hover:bg-brand-red/90 transition-all shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Order Meds
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-brand-red text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Medicine Type</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Hospital</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">District</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Maximum Medicine Count</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Count</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Ordered Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Delivery Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="medsOrdersBody" class="bg-white divide-y divide-gray-100">
                            <tr><td colspan="9" class="px-6 py-8 text-center"><div class="flex flex-col items-center gap-2"><div class="animate-spin rounded-full h-7 w-7 border-b-2 border-brand-red"></div><span class="text-xs text-gray-400">Loading…</span></div></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            </div>
        </div>
    </main>
</div>

<!-- ══════════════════════════════════════════════════
      MEDS WIZARD  (4 steps)
      Step 1: Medicine Type (PrEP/PEP)
      Step 2: District → Hospital
      Step 3: Delivery Address
      Step 4: Confirm + Count
══════════════════════════════════════════════════ -->
<div id="medsModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[92vh] flex flex-col">
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl flex items-center justify-between">
         <div><h3 id="mTitle" class="text-lg font-bold">Select Medicine Type</h3><p class="text-xs text-white/70 mt-0.5">Step <span id="mStepNum">1</span> of 4</p></div>
         <button onclick="closeMedsModal()" class="p-1.5 rounded-full hover:bg-white/20"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
     </div>
     <div class="h-1.5 bg-gray-200"><div id="mProgress" class="h-full bg-brand-red transition-all duration-500 rounded-r" style="width:25%"></div></div>
        <div class="flex-1 overflow-y-auto p-6">

            <!-- Step 1: Medicine Type -->
            <div id="mStep1">
                <p class="text-sm text-gray-500 mb-4">Choose the type of preventive medication you need.</p>
                <div class="grid grid-cols-1 gap-3">
                    <button type="button" onclick="selectMedType('PrEP')" class="med-type-btn flex items-center p-4 rounded-xl border-2 border-gray-200 hover:border-brand-red transition-all text-left" data-type="PrEP">
                        <div class="card-icon w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-600"><path d="m10.5 20.5 8-8a2 2 0 0 0 0-2.83l-8-8a2 2 0 0 0-2.83 0l-8 8a2 2 0 0 0 0 2.83l8 8a2 2 0 0 0 2.83 0Z"/></svg>
                        </div>
                        <div class="flex-1">
                            <span class="font-semibold text-gray-800 block">PrEP</span>
                            <span class="text-xs text-gray-400">Pre-Exposure Prophylaxis</span>
                        </div>
                        <div class="w-4 h-4 rounded-full border-2 border-gray-300 flex items-center justify-center"><div class="med-dot w-2 h-2 rounded-full bg-brand-red opacity-0 transition-opacity"></div></div>
                    </button>
                    <button type="button" onclick="selectMedType('PEP')" class="med-type-btn flex items-center p-4 rounded-xl border-2 border-gray-200 hover:border-brand-red transition-all text-left" data-type="PEP">
                        <div class="card-icon w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-purple-600"><path d="m10.5 20.5 8-8a2 2 0 0 0 0-2.83l-8-8a2 2 0 0 0-2.83 0l-8 8a2 2 0 0 0 0 2.83l8 8a2 2 0 0 0 2.83 0Z"/><path d="m8.5 8.5 4 4"/><path d="m15.5 15.5 4-4"/></svg>
                        </div>
                        <div class="flex-1">
                            <span class="font-semibold text-gray-800 block">PEP</span>
                            <span class="text-xs text-gray-400">Post-Exposure Prophylaxis</span>
                        </div>
                        <div class="w-4 h-4 rounded-full border-2 border-gray-300 flex items-center justify-center"><div class="med-dot w-2 h-2 rounded-full bg-brand-red opacity-0 transition-opacity"></div></div>
                    </button>
                </div>
            </div>

            <!-- Step 2: District → Hospital -->
            <div id="mStep2" class="hidden">
                <p class="text-sm text-gray-500 mb-3">Select your district, then choose a hospital.</p>
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">District</label>
                    <select id="mDistrictSelect" onchange="mFilterHospitals(this.value)"
                        class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red bg-white transition-colors">
                        <option value="">— Select a district —</option>
                        <option>Colombo</option><option>Gampaha</option><option>Kandy</option>
                        <option>Galle</option><option>Jaffna</option><option>Anuradhapura</option>
                        <option>Kurunegala</option><option>Batticaloa</option><option>Ratnapura</option>
                        <option>Badulla</option><option>Polonnaruwa</option><option>Hambantota</option>
                    </select>
                </div>
                <div id="mHospitalCards" class="grid grid-cols-1 gap-2 max-h-60 overflow-y-auto pr-1">
                    <p class="text-xs text-gray-400 text-center py-4">Select a district to see hospitals.</p>
                </div>
            </div>

            <!-- Step 3: Delivery Address -->
            <div id="mStep3" class="hidden">
                <p class="text-sm text-gray-500 mb-3">Enter your complete delivery address.</p>
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Delivery Address</label>
                    <textarea id="mDeliveryAddress" rows="3" oninput="mSetDeliveryAddress()"
                        class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red bg-white transition-colors resize-none"
                        placeholder="Enter your full address including street, city, and postal code"></textarea>
                </div>
            </div>

            <!-- Step 4: Confirm -->
            <div id="mStep4" class="hidden">
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4 flex items-start gap-3">
                    <div class="w-9 h-9 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-600"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </div>
                    <div>
                        <p class="font-bold text-green-800 text-sm">Estimated Delivery</p>
                        <p class="text-xs text-green-700 mt-0.5">Earliest: <strong>same day</strong> &nbsp;•&nbsp; Maximum: <strong>2–3 business days</strong></p>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-xl border border-gray-200 p-4 space-y-2.5 text-sm">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Order Summary</p>
                    <div class="flex justify-between"><span class="text-gray-500">Medicine Type</span><span class="font-bold text-gray-900" id="mSumType">—</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Hospital</span><span class="font-bold text-gray-900 text-right max-w-[60%]" id="mSumHospital">—</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">District</span><span class="font-bold text-gray-900" id="mSumDistrict">—</span></div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Count</span>
                        <div class="flex items-center gap-2">
                            <button onclick="mChangeCount(-1)" class="w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center font-bold text-gray-600 hover:bg-gray-100">−</button>
                            <span id="mCountDisplay" class="font-bold text-gray-900 w-6 text-center">1</span>
                            <button onclick="mChangeCount(1)" class="w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center font-bold text-gray-600 hover:bg-gray-100">+</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-between">
            <button id="mPrevBtn" onclick="mGoPrev()" class="hidden px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-100">← Back</button>
            <div class="flex-1"></div>
            <button id="mNextBtn" onclick="mGoNext()" class="px-7 py-2.5 rounded-xl bg-brand-red text-white text-sm font-bold transition-all">Proceed →</button>
            <button id="mOrderBtn" onclick="placeMedsOrder()" class="hidden px-7 py-2.5 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-700 transition-all">Place Order</button>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteMedsModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity opacity-0" id="deleteMedsBackdrop"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md pointer-events-auto transform scale-95 opacity-0 transition-all duration-300" id="deleteMedsContent">
        <!-- Red Header -->
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl">
            <h3 class="text-xl font-bold">Confirm Delete</h3>
            <p class="text-sm opacity-80">This action cannot be undone</p>
        </div>
        <div class="p-6">
            <p class="text-gray-700 mb-6">Are you sure you want to delete this medication order? This will permanently remove it from the system.</p>
            <input type="hidden" id="deleteMedsOrderId">
            <div class="flex gap-3 justify-end">
                <button onclick="closeDeleteMedsModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">Cancel</button>
                <button onclick="confirmDeleteMeds()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">Delete Order</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="toast" class="fixed bottom-6 right-6 z-[9999] hidden px-5 py-3.5 rounded-xl shadow-2xl text-sm font-semibold"></div>

<script>
// ═══════════════════════════════════════════════════
// MEDS WIZARD STATE
// ═══════════════════════════════════════════════════
let mStep = 1;
let mSelectedType = '';
let mSelectedDistrict = '';
let mSelectedHospital = '';
let mDeliveryAddress = '';
let mCount = 1;
let mMaxcount = 5;

const mHospitals = {
    'Colombo': ['National Hospital of Sri Lanka (STD Clinic)', 'Colombo South Teaching Hospital (Kalubowila STD Clinic)', 'Infectious Disease Hospital (IDH)'],
    'Gampaha': ['Teaching Hospital Ragama (STD Clinic)', 'District General Hospital Negombo (STD Clinic)'],
    'Kandy': ['Teaching Hospital Kandy (STD Clinic)'],
    'Galle': ['Teaching Hospital Karapitiya (STD Clinic)'],
    'Jaffna': ['Teaching Hospital Jaffna (STD Clinic)'],
    'Anuradhapura': ['General Hospital Anuradhapura (STD Clinic)'],
    'Kurunegala': ['General Hospital Kurunegala (STD Clinic)'],
    'Batticaloa': ['Teaching Hospital Batticaloa (STD Clinic)'],
    'Ratnapura': ['Teaching Hospital Ratnapura (STD Clinic)'],
    'Badulla': ['General Hospital Badulla (STD Clinic)'],
    'Polonnaruwa': ['General Hospital Polonnaruwa (STD Clinic)'],
    'Hambantota': ['Base Hospital Hambantota (STD Clinic)']
};

// Load stats and orders on page load
document.addEventListener('DOMContentLoaded', function() {
    loadMedsStats();
    loadMedsOrders();
});

// ═══ STATS ═══
function loadMedsStats() {
    fetch('/project/controllers/patient/meds.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'get_med_stats'})
    })
    .then(r => r.json())
    .then(d => {
        if(d.success && d.stats) {
            document.getElementById('statTotal').textContent = d.stats.total || 0;
            document.getElementById('statPending').textContent = d.stats.pending || 0;
            document.getElementById('statDelivered').textContent = d.stats.delivered || 0;
            document.getElementById('statCancelled').textContent = d.stats.cancelled || 0;
        }
    })
    .catch(() => {
        document.getElementById('statTotal').textContent = '0';
        document.getElementById('statPending').textContent = '0';
        document.getElementById('statDelivered').textContent = '0';
        document.getElementById('statCancelled').textContent = '0';
    });
}

// ═══ ORDERS TABLE ═══
function loadMedsOrders() {
    fetch('/project/controllers/patient/meds.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'get_med_orders'})
    })
    .then(r => r.json())
    .then(d => {
        const tbody = document.getElementById('medsOrdersBody');
        if(!d.success || !d.orders || d.orders.length === 0) {
            tbody.innerHTML = '<tr><td colspan="9" class="px-6 py-8 text-center text-gray-400">No medication orders yet</td></tr>';
            return;
        }
        tbody.innerHTML = d.orders.map(o => {
            const statusColors = {
                'pending': 'bg-yellow-100 text-yellow-800',
                'processing': 'bg-blue-100 text-blue-800',
                'shipped': 'bg-purple-100 text-purple-800',
                'delivered': 'bg-green-100 text-green-800',
                'cancelled': 'bg-red-100 text-red-800'
            };
            const btn = o.status === 'pending'
                ? `<button onclick="openDeleteMedsModal(${o.order_id})" class="text-xs px-2 py-1 rounded bg-red-100 text-red-600 hover:bg-red-200">Delete</button>`
                : '<span class="text-xs text-gray-400">—</span>';
            return `<tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-sm text-gray-900">${o.medicine_type}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${o.hospital}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${o.district}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${o.max_count}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${o.count}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${o.ordered_date || '—'}</td>
                <td class="px-6 py-4 text-sm text-gray-600">${o.delivery_date || '—'}</td>
                <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs font-medium ${statusColors[o.status] || 'bg-gray-100 text-gray-600'}">${o.status}</span></td>
                <td class="px-6 py-4">${btn}</td>
            </tr>`;
        }).join('');
    })
    .catch(() => {
        document.getElementById('medsOrdersBody').innerHTML = '<tr><td colspan="9" class="px-6 py-8 text-center text-red-500">Error loading orders</td></tr>';
    });
}

// ── Delete Meds Order Modal ──
function openDeleteMedsModal(orderId) {
    document.getElementById('deleteMedsOrderId').value = orderId;
    const modal = document.getElementById('deleteMedsModal');
    const content = document.getElementById('deleteMedsContent');
    const backdrop = document.getElementById('deleteMedsBackdrop');
    modal.classList.remove('hidden');
    setTimeout(() => {
        backdrop.classList.remove('opacity-0');
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}
function closeDeleteMedsModal() {
    const modal = document.getElementById('deleteMedsModal');
    const content = document.getElementById('deleteMedsContent');
    const backdrop = document.getElementById('deleteMedsBackdrop');
    backdrop.classList.add('opacity-0');
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    setTimeout(() => modal.classList.add('hidden'), 300);
}
function confirmDeleteMeds() {
    const id = document.getElementById('deleteMedsOrderId').value;
    closeDeleteMedsModal();
    fetch('/project/controllers/patient/meds.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'delete_med_order', order_id: id})
    })
    .then(r => r.json())
    .then(d => {
        if(d.success) {
            loadMedsStats();
            loadMedsOrders();
            showToast('Order deleted successfully!');
        } else {
            showToast(d.message || 'Failed to delete order', 'error');
        }
    })
    .catch(() => showToast('Error deleting order', 'error'));
}
// Close modal on backdrop click
document.getElementById('deleteMedsBackdrop').addEventListener('click', closeDeleteMedsModal);

// ═══ WIZARD FUNCTIONS ═══
function openMedsWizard() {
    mStep = 1; mSelectedType = ''; mSelectedDistrict = ''; mSelectedHospital = ''; mDeliveryAddress = ''; mCount = 1; mMaxcount =4;
    document.getElementById('mDistrictSelect').value = '';
    document.getElementById('mHospitalCards').innerHTML = '<p class="text-xs text-gray-400 text-center py-4">Select a district to see hospitals.</p>';
    document.getElementById('mDeliveryAddress').value = '';
    document.getElementById('medsModal').classList.remove('hidden');
    updateMedsUI();
}

function closeMedsModal() {
    document.getElementById('medsModal').classList.add('hidden');
}

function selectMedCard(el, groupClass) {
    document.querySelectorAll('.'+groupClass).forEach(c => {
        c.classList.remove('border-red-600','border-2','bg-red-50');
        c.style.borderColor = '#e5e7eb';
        const icon = c.querySelector('.card-icon');
        if(icon) icon.classList.remove('bg-red-100');
        const dot = c.querySelector('.med-dot');
        if(dot) dot.classList.add('opacity-0');
    });
    if(el) {
        el.classList.add('border-red-600','border-2','bg-red-50');
        el.style.borderColor = '#dc2626';
        const icon = el.querySelector('.card-icon');
        if(icon) icon.classList.add('bg-red-100');
        const dot = el.querySelector('.med-dot');
        if(dot) dot.classList.remove('opacity-0');
    }
}

function selectMedType(type) {
    mSelectedType = type;
    selectMedCard(document.querySelector('.med-type-btn[data-type="' + type + '"]'), 'med-type-btn');
    updateMedsUI();
}

function updateMedsUI() {
    // Steps
    for(let i=1; i<=4; i++) {
        document.getElementById('mStep'+i).classList.toggle('hidden', i !== mStep);
    }
    document.getElementById('mStepNum').textContent = mStep;
    document.getElementById('mProgress').style.width = (mStep * 25) + '%';

    // Buttons
    document.getElementById('mPrevBtn').classList.toggle('hidden', mStep === 1);
    document.getElementById('mNextBtn').classList.toggle('hidden', mStep === 4);
    document.getElementById('mOrderBtn').classList.toggle('hidden', mStep !== 4);

    // Title
    const titles = ['Select Medicine Type', 'Select Hospital', 'Enter Delivery Address', 'Confirm Order'];
    document.getElementById('mTitle').textContent = titles[mStep-1];

    // Next button state
    let canProceed = false;
    if(mStep === 1) canProceed = !!mSelectedType;
    else if(mStep === 2) canProceed = !!mSelectedHospital;
    else if(mStep === 3) canProceed = !!mDeliveryAddress.trim();
    else canProceed = true;
    const nextBtn = document.getElementById('mNextBtn');
    if(canProceed) {
        nextBtn.removeAttribute('disabled');
        nextBtn.classList.remove('opacity-50', 'cursor-not-allowed');
    } else {
        nextBtn.setAttribute('disabled', 'true');
        nextBtn.classList.add('opacity-50', 'cursor-not-allowed');
    }

    // Update summary in step 4
    if(mStep === 4) {
        document.getElementById('mSumType').textContent = mSelectedType;
        document.getElementById('mSumHospital').textContent = mSelectedHospital;
        document.getElementById('mSumDistrict').textContent = mSelectedDistrict;
        document.getElementById('mCountDisplay').textContent = mCount;
    }
}


// Step 2: Filter hospitals by district
function mFilterHospitals(district) {
    mSelectedDistrict = district;
    mSelectedHospital = '';
    const container = document.getElementById('mHospitalCards');
    const hospitals = mHospitals[district] || [];

    if(hospitals.length === 0) {
        container.innerHTML = '<p class="text-xs text-gray-400 text-center py-4">Select a district to see hospitals.</p>';
        updateMedsUI();
        return;
    }

    container.innerHTML = hospitals.map(h => {
        const safeName = h.replace(/'/g, "\\'");
        return `<button onclick="mSelectHospital('${safeName}')" id="mh-${h.replace(/\W+/g,'_')}"
            class="med-hosp-btn text-left px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-brand-red transition-all flex items-center justify-between w-full">
            <div><p class="font-semibold text-gray-800 text-sm">${h}</p><p class="text-xs text-gray-400 mt-0.5">${district}</p></div>
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-300 flex-shrink-0"><path d="m9 18 6-6-6-6"/></svg>
        </button>`;
    }).join('');

    updateMedsUI();
}

function mSelectHospital(name) {
    mSelectedHospital = name;
    selectMedCard(document.getElementById('mh-'+name.replace(/\W+/g,'_')), 'med-hosp-btn');
    updateMedsUI();
}

function mSetDeliveryAddress() {
    mDeliveryAddress = document.getElementById('mDeliveryAddress').value.trim();
    updateMedsUI();
}

// Step 3: Count controls
function mChangeCount(delta) {
    mCount = Math.max(1, Math.min(10, mCount + delta));
    document.getElementById('mCountDisplay').textContent = mCount;
}

// Navigation
function mGoNext() {
    if(mStep < 4) {
        if(mStep === 3) {
            // Update delivery address when proceeding from step 3
            mDeliveryAddress = document.getElementById('mDeliveryAddress').value.trim();
        }
        mStep++;
        updateMedsUI();
    }
}

function mGoPrev() {
    if(mStep > 1) { mStep--; updateMedsUI(); }
}

// Place order
function placeMedsOrder() {
    fetch('/project/controllers/patient/meds.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            action: 'create_med_order',
            medicine_type: mSelectedType,
            hospital: mSelectedHospital,
            district: mSelectedDistrict,
            delivery_address: mDeliveryAddress,
            count: mCount,
            max_count: mMaxcount
            
        })
    })
    .then(r => r.json())
    .then(d => {
        if(d.success) {
            closeMedsModal();
            loadMedsStats();
            loadMedsOrders();
            showToast('Order placed successfully!');
        } else {
            showToast(d.message || 'Failed to place order', 'error');
        }
    })
    .catch(() => showToast('Error placing order', 'error'));
}

function showToast(msg, type = 'success') {
    const t = document.getElementById('toast');
    t.className = `fixed bottom-6 right-6 z-[9999] flex items-center px-5 py-3.5 rounded-xl shadow-2xl text-sm font-semibold ${type === 'success' ? 'bg-green-600 text-white' : 'bg-red-600 text-white'}`;
    t.textContent = msg;
    requestAnimationFrame(() => {
        t.style.opacity = '1';
        t.style.transform = 'translateY(0)';
    });
    setTimeout(() => {
        t.style.opacity = '0';
        setTimeout(() => t.className = 'fixed bottom-6 right-6 z-[9999] hidden', 300);
    }, 4500);
}
</script>

</body>
</html>