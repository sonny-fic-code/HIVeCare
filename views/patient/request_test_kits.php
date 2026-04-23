<?php
session_start();
if (!isset($_SESSION['username'])) { header('Location: /project/index/login.php'); exit; }
include 'header.php';
?>

<div class="flex min-h-screen pt-16">
    <!-- Sidebar -->
    <div class="hidden lg:block">
        <aside class="fixed left-0 top-14 sm:top-16 bottom-0 z-20 w-72 bg-brand-red text-white border-r border-brand-red-dark shadow-xl flex flex-col transition-all duration-300">
            <button class="absolute -right-3 top-6 w-7 h-7 bg-brand-red-dark border border-brand-red-light rounded-full shadow-lg flex items-center justify-center text-gray-300 hover:text-brand-gold hover:scale-110 transition-all z-50" onclick="toggleSidebar()">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4" id="sidebar-toggle-icon"><path d="m15 18-6-6 6-6"></path></svg>
            </button>
            <div class="p-4 border-b border-white/10">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5">
                    <div class="relative"><div class="w-12 h-12 rounded-full bg-gradient-to-tr from-brand-gold to-yellow-600 p-[2px]"><div class="w-full h-full rounded-full bg-brand-red overflow-hidden"><img src="/project/assets/img/person.jpg" alt="Profile" class="w-full h-full object-cover"></div></div><div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 border-2 border-brand-red rounded-full"></div></div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate"><?php echo htmlspecialchars($_SESSION['username']??'User'); ?></p>
                        <p class="text-xs text-gray-400 truncate"><?php echo htmlspecialchars($_SESSION['email']??''); ?></p>
                        <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-brand-gold/20 text-brand-gold uppercase tracking-wide">PATIENT</span>
                    </div>
                </div>
            </div>
            <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
                <?php
                $nav = [
                    ['/project/views/patient/index.php','Dashboard','<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>'],
                    ['/project/views/patient/doc_appointments.php','Doc Appointments','<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>'],
                    ['/project/views/patient/counselling.php','Counselling','<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
                    ['/project/views/patient/request_test_kits.php','Testings','<path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"/><path d="m9 11 4 4"/><path d="m5 19-3 3"/><path d="m14 4 6 6"/>',true],
                    ['/project/views/patient/preventive_medication.php','Preventive Medication','<g><path d="M4 12a4 4 0 0 1 4-4h4v8H8a4 4 0 0 1-4-4Z" fill="currentColor"/><path d="M20 12a4 4 0 0 0-4-4h-4v8h4a4 4 0 0 0 4-4Z" fill="none" stroke="currentColor" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="16" stroke="currentColor"/></g>'],
                    ['/project/views/patient/records.php','Prescriptions','<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13" stroke="currentColor"/><line x1="16" x2="8" y1="17" y2="17" stroke="currentColor"/><line x1="10" x2="8" y1="9" y2="9" stroke="currentColor"/>'],
                    ['/project/views/patient/results.php','Test Results','<rect width="8" height="4" x="8" y="2" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><line x1="8" x2="16" y1="10" y2="10" stroke="currentColor"/><line x1="8" x2="16" y1="14" y2="14" stroke="currentColor"/><line x1="8" x2="16" y1="18" y2="18" stroke="currentColor"/>'],
                    ['/project/views/patient/feedback.php','Feedback','<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>'],
                ];
                foreach($nav as $item):
                    $active = !empty($item[3]);
                    $cls = $active ? 'flex items-center min-h-[44px] px-3 py-2.5 rounded-xl bg-white/10 text-brand-gold font-bold relative transition-all' : 'flex items-center min-h-[44px] px-3 py-2.5 rounded-xl text-brand-gold transition-all';
                ?>
                <a class="<?php echo $cls; ?>" href="<?php echo $item[0]; ?>">
                    <?php if($active): ?><div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div><?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="flex-shrink-0 text-brand-gold"><?php echo $item[2]; ?></svg>
                    <span class="ml-3 text-sm truncate whitespace-nowrap text-brand-gold"><?php echo $item[1]; ?></span>
                </a>
                <?php endforeach; ?>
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
        <div class="hidden sm:block fixed top-16 right-0 left-0 lg:left-72 z-20 bg-white border-b border-gray-200">
            <div class="px-6 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-1 h-8 rounded-full bg-gradient-to-b from-brand-red to-brand-red-light"></div>
                    <div><h1 class="text-2xl font-bold text-brand-red">Testings</h1><p class="text-sm text-gray-500">Manage self-test kit orders and facility test bookings</p></div>
                </div>
                <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-brand-red/10 text-brand-red border border-brand-red/20">PATIENT Dashboard</span>
            </div>
        </div>

        <div class="p-4 md:p-8" style="margin-top:100px">

            <!-- ════ STATISTICS ROW ════ -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 mb-6">
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"/></svg>
                        <span class="text-xs font-medium opacity-80">Self Tests</span>
                    </div>
                    <p id="statSelfTotal" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Total Orders</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span class="text-xs font-medium opacity-80">Pending</span>
                    </div>
                    <p id="statSelfPending" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Awaiting Delivery</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span class="text-xs font-medium opacity-80">Facility</span>
                    </div>
                    <p id="statFacilityTotal" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Total Bookings</p>
                </div>
                <div class="bg-brand-red rounded-xl p-4 text-white shadow-md">
                    <div class="flex items-center gap-2 mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="opacity-80"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span class="text-xs font-medium opacity-80">Completed</span>
                    </div>
                    <p id="statFacilityCompleted" class="text-2xl font-bold">—</p>
                    <p class="text-[10px] opacity-60">Tests Done</p>
                </div>
            </div>

            <!-- ════ BUTTONS ROW ════ -->
            <div class="flex gap-2 mb-6">
                <button onclick="showSelfTable()" id="btnSelfTable" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-brand-red text-white shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"/></svg>
                    Self Testing
                </button>
                <button onclick="showFacilityTable()" id="btnFacilityTable" class="flex-1 py-3 px-4 rounded-xl font-bold text-sm transition-all bg-gray-100 text-gray-700 border-2 border-gray-200 hover:border-brand-red hover:bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="inline mr-2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Facility Based Testing
                </button>
            </div>

            <!-- ════ SELF TESTING TABLE ════ -->
            <div id="selfTableSection" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Self Testing</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Home test kit orders delivered to you</p>
                    </div>
                    <button onclick="openSelfWizard()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-red text-white rounded-xl text-sm font-bold hover:bg-brand-red/90 transition-all shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Request New Test Kit
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-brand-red text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Test Name</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Hospital</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">District</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Count</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Ordered Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Delivery Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="selfOrdersBody" class="bg-white divide-y divide-gray-100">
                            <tr><td colspan="8" class="px-6 py-8 text-center"><div class="flex flex-col items-center gap-2"><div class="animate-spin rounded-full h-7 w-7 border-b-2 border-brand-red"></div><span class="text-xs text-gray-400">Loading…</span></div></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ════ FACILITY BASED TESTING TABLE ════ -->
            <div id="facilityTableSection" class="hidden bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Facility Based Testing</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Appointments at STD clinics across Sri Lanka</p>
                    </div>
                    <button onclick="openFacilityWizard()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-red text-white rounded-xl text-sm font-bold hover:bg-brand-red/90 transition-all shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Book a Test
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-brand-red text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Test Name</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Hospital</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">District</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Time</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="facilityBookingsBody" class="bg-white divide-y divide-gray-100">
                            <tr><td colspan="7" class="px-6 py-8 text-center"><div class="flex flex-col items-center gap-2"><div class="animate-spin rounded-full h-7 w-7 border-b-2 border-brand-red"></div><span class="text-xs text-gray-400">Loading…</span></div></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- ══════════════════════════════════════════════════
     SELF-TEST WIZARD  (4 steps)
     Step 1: Test Name
     Step 2: Order From (District → Hospital)
     Step 3: Delivery Address
     Step 4: Confirm + Count
══════════════════════════════════════════════════ -->
<div id="selfModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[92vh] flex flex-col">
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl flex items-center justify-between">
            <div><h3 id="sTitle" class="text-lg font-bold">Select Test Name</h3><p class="text-xs text-white/70 mt-0.5">Step <span id="sStepNum">1</span> of 4</p></div>
            <button onclick="closeSelfModal()" class="p-1.5 rounded-full hover:bg-white/20"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="h-1.5 bg-gray-200"><div id="sProgress" class="h-full bg-brand-red transition-all duration-500 rounded-r" style="width:25%"></div></div>
        <div class="flex-1 overflow-y-auto p-6">

            <!-- Step 1: Test Name -->
            <div id="sStep1">
                <p class="text-sm text-gray-500 mb-4">Choose the home self-test kit you need.</p>
                <div class="grid grid-cols-1 gap-3" id="selfTestCards"></div>
            </div>

            <!-- Step 2: Order From -->
            <div id="sStep2" class="hidden">
                <p class="text-sm text-gray-500 mb-3">Select your district, then choose a clinic to order from.</p>
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">District</label>
                    <select id="sDistrictSelect" onchange="sFilterHospitals(this.value)"
                        class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red bg-white transition-colors">
                        <option value="">— Select a district —</option>
                        <option>Colombo</option><option>Gampaha</option><option>Kandy</option>
                        <option>Galle</option><option>Jaffna</option><option>Anuradhapura</option>
                        <option>Kurunegala</option><option>Batticaloa</option><option>Ratnapura</option>
                        <option>Badulla</option><option>Polonnaruwa</option><option>Hambantota</option>
                    </select>
                </div>
                <div id="sHospitalCards" class="grid grid-cols-1 gap-2 max-h-60 overflow-y-auto pr-1">
                    <p class="text-xs text-gray-400 text-center py-4">Select a district to see clinics.</p>
                </div>
            </div>

            <!-- Step 3: Delivery Address -->
            <div id="sStep3" class="hidden">
                <p class="text-sm text-gray-500 mb-3">Enter your complete delivery address.</p>
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Delivery Address</label>
                    <textarea id="sDeliveryAddress" rows="3" oninput="sSetDeliveryAddress()"
                        class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:border-brand-red bg-white transition-colors resize-none"
                        placeholder="Enter your full address including street, city, and postal code"></textarea>
                </div>
            </div>

            <!-- Step 4: Confirm -->
            <div id="sStep4" class="hidden">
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
                    <div class="flex justify-between"><span class="text-gray-500">Test Name</span><span class="font-bold text-gray-900" id="sSumTest">—</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Hospital</span><span class="font-bold text-gray-900 text-right max-w-[60%]" id="sSumHospital">—</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">District</span><span class="font-bold text-gray-900" id="sSumDistrict">—</span></div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Count</span>
                        <div class="flex items-center gap-2">
                            <button onclick="sChangeCount(-1)" class="w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center font-bold text-gray-600 hover:bg-gray-100">−</button>
                            <span id="sCountDisplay" class="font-bold text-gray-900 w-6 text-center">1</span>
                            <button onclick="sChangeCount(1)" class="w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center font-bold text-gray-600 hover:bg-gray-100">+</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-between">
            <button id="sPrevBtn" onclick="sGoPrev()" class="hidden px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-100">← Back</button>
            <div class="flex-1"></div>
            <button id="sNextBtn" onclick="sGoNext()" disabled class="px-7 py-2.5 rounded-xl bg-brand-red text-white text-sm font-bold opacity-50 cursor-not-allowed transition-all">Proceed →</button>
            <button id="sOrderBtn" onclick="placeSelfOrder()" class="hidden px-7 py-2.5 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-700 transition-all">Place Order</button>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════
     FACILITY WIZARD  (4 steps)  — all red theme
══════════════════════════════════════════════════ -->
<div id="facilityModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl max-h-[92vh] flex flex-col">
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl flex items-center justify-between">
            <div><h3 id="fTitle" class="text-lg font-bold">Select Test</h3><p class="text-xs text-white/70 mt-0.5">Step <span id="fStepNum">1</span> of 4</p></div>
            <button onclick="closeFacilityModal()" class="p-1.5 rounded-full hover:bg-white/20"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="h-1.5 bg-gray-200"><div id="fProgress" class="h-full bg-brand-red transition-all duration-500 rounded-r" style="width:25%"></div></div>
        <div class="flex-1 overflow-y-auto p-6">
            <!-- Step 1: Test name -->
            <div id="fStep1">
                <p class="text-sm text-gray-500 mb-4">Select the type of facility-based test you need.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="facilityTestCards"></div>
            </div>
            <!-- Step 2: District → Hospital -->
            <div id="fStep2" class="hidden">
                <p class="text-sm text-gray-500 mb-3">Select your district, then choose a clinic.</p>
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">District</label>
                    <select id="fDistrictSelect" onchange="fFilterFacilities(this.value)"
                        class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-red bg-white transition-colors">
                        <option value="">— Select a district —</option>
                        <option>Colombo</option><option>Gampaha</option><option>Kandy</option>
                        <option>Galle</option><option>Jaffna</option><option>Anuradhapura</option>
                        <option>Kurunegala</option><option>Batticaloa</option><option>Ratnapura</option>
                        <option>Badulla</option><option>Polonnaruwa</option><option>Hambantota</option>
                    </select>
                </div>
                <div id="fHospitalCards" class="grid grid-cols-1 gap-2 max-h-56 overflow-y-auto pr-1">
                    <p class="text-xs text-gray-400 text-center py-4">Select a district to see clinics.</p>
                </div>
            </div>
            <!-- Step 3: Date + Time -->
            <div id="fStep3" class="hidden">
                <p class="text-sm text-gray-500 mb-4">Choose your appointment date and time slot.</p>
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Appointment Date</label>
                    <input type="date" id="fDatePicker" onchange="fSetDate(this.value)"
                        class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-red transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Time Slot</label>
                    <div id="fTimeCards" class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                        <p class="col-span-4 text-xs text-gray-400 text-center py-2">Select a date first.</p>
                    </div>
                </div>
            </div>
            <!-- Step 4: Confirm -->
            <div id="fStep4" class="hidden">
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-5 flex items-start gap-3">
                    <div class="w-9 h-9 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-amber-600"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    </div>
                    <div>
                        <p class="font-bold text-amber-800 text-sm">Important Reminder</p>
                        <p class="text-xs text-amber-700 mt-0.5">Please arrive at least <strong>15 minutes prior</strong> to your appointment time to complete registration.</p>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-xl border border-gray-200 p-4 space-y-2.5 text-sm">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Booking Summary</p>
                    <div class="flex justify-between"><span class="text-gray-500">Test</span><span class="font-bold text-gray-900" id="fSumTest">—</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Hospital</span><span class="font-bold text-gray-900 text-right max-w-[60%]" id="fSumHospital">—</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">District</span><span class="font-bold text-gray-900" id="fSumDistrict">—</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Date</span><span class="font-bold text-gray-900" id="fSumDate">—</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Time</span><span class="font-bold text-gray-900" id="fSumTime">—</span></div>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-between">
            <button id="fPrevBtn" onclick="fGoPrev()" class="hidden px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-100">← Back</button>
            <div class="flex-1"></div>
            <button id="fNextBtn" onclick="fGoNext()" disabled class="px-7 py-2.5 rounded-xl bg-brand-red text-white text-sm font-bold opacity-50 cursor-not-allowed transition-all">Proceed →</button>
            <button id="fBookBtn" onclick="placeFacilityBooking()" class="hidden px-7 py-2.5 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-700 transition-all">Confirm Booking</button>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteSelfModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity opacity-0" id="deleteSelfBackdrop"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md pointer-events-auto transform scale-95 opacity-0 transition-all duration-300" id="deleteSelfContent">
        <!-- Red Header -->
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl">
            <h3 class="text-xl font-bold">Confirm Delete</h3>
            <p class="text-sm opacity-80">This action cannot be undone</p>
        </div>
        <div class="p-6">
            <p class="text-gray-700 mb-6">Are you sure you want to delete this test kit order? This will permanently remove it from the system.</p>
            <input type="hidden" id="deleteSelfOrderId">
            <div class="flex gap-3 justify-end">
                <button onclick="closeDeleteSelfModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">Cancel</button>
                <button onclick="confirmDeleteSelf()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">Delete Order</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Facility Booking Modal -->
<div id="deleteFacilityModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity opacity-0" id="deleteFacilityBackdrop"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md pointer-events-auto transform scale-95 opacity-0 transition-all duration-300" id="deleteFacilityContent">
        <!-- Red Header -->
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl">
            <h3 class="text-xl font-bold">Confirm Delete</h3>
            <p class="text-sm opacity-80">This action cannot be undone</p>
        </div>
        <div class="p-6">
            <p class="text-gray-700 mb-6">Are you sure you want to delete this facility booking? This will permanently remove it from the system.</p>
            <input type="hidden" id="deleteFacilityBookingId">
            <div class="flex gap-3 justify-end">
                <button onclick="closeDeleteFacilityModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">Cancel</button>
                <button onclick="confirmDeleteFacility()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">Delete Booking</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="toast" class="fixed bottom-6 right-6 z-[9999] hidden px-5 py-3.5 rounded-xl shadow-2xl text-sm font-semibold"></div>

<script>
const API = '/project/controllers/patient/testing.php';

/* ── Shared Data ── */
const SELF_TESTS     = ['Oral Fluid Based Test','Finger Prick Blood Based Self Test','Dried Blood Spot Test'];
const FACILITY_TESTS = ['Viral Load Testing','STI Testing','Hep C Testing','Hep B Testing'];
const FACILITIES     = [
    {name:'National Hospital of Sri Lanka (STD Clinic)',city:'Colombo'},
    {name:'Colombo South Teaching Hospital (Kalubowila STD Clinic)',city:'Colombo'},
    {name:'Infectious Disease Hospital (IDH)',city:'Colombo'},
    {name:'National STD/AIDS Control Programme',city:'Colombo'},
    {name:'Teaching Hospital Ragama (STD Clinic)',city:'Gampaha'},
    {name:'District General Hospital Negombo (STD Clinic)',city:'Gampaha'},
    {name:'Teaching Hospital Kandy (STD Clinic)',city:'Kandy'},
    {name:'Teaching Hospital Karapitiya (STD Clinic)',city:'Galle'},
    {name:'Teaching Hospital Jaffna (STD Clinic)',city:'Jaffna'},
    {name:'General Hospital Anuradhapura (STD Clinic)',city:'Anuradhapura'},
    {name:'General Hospital Kurunegala (STD Clinic)',city:'Kurunegala'},
    {name:'Teaching Hospital Batticaloa (STD Clinic)',city:'Batticaloa'},
    {name:'Teaching Hospital Ratnapura (STD Clinic)',city:'Ratnapura'},
    {name:'General Hospital Badulla (STD Clinic)',city:'Badulla'},
    {name:'General Hospital Polonnaruwa (STD Clinic)',city:'Polonnaruwa'},
    {name:'Base Hospital Hambantota (STD Clinic)',city:'Hambantota'},
];
const TIME_SLOTS = ['09:00','09:30','10:00','10:30','11:00','11:30','12:00','12:30','13:00','13:30','14:00','14:30','15:00','15:30','16:00','16:30','17:00'];
function fmt12(t){ const [h,m]=t.split(':').map(Number); return `${h===0?12:h>12?h-12:h}:${String(m).padStart(2,'0')} ${h>=12?'PM':'AM'}`; }

/* ── Card helpers ── */
const SYRINGESVG = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-brand-red"><path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L13 3"/><path d="m9 11 4 4"/><path d="m5 19-3 3"/><path d="m14 4 6 6"/></svg>`;

/* ══════════════════════════════════════════════════
    TABLE SWITCHING FUNCTIONS
══════════════════════════════════════════════════ */
function showSelfTable(){
    document.getElementById('selfTableSection').classList.remove('hidden');
    document.getElementById('facilityTableSection').classList.add('hidden');
    document.getElementById('btnSelfTable').classList.remove('bg-gray-100','text-gray-700','border-gray-200');
    document.getElementById('btnSelfTable').classList.add('bg-brand-red','text-white','shadow-md');
    document.getElementById('btnFacilityTable').classList.remove('bg-brand-red','text-white','shadow-md');
    document.getElementById('btnFacilityTable').classList.add('bg-gray-100','text-gray-700','border-2','border-gray-200');
}
function showFacilityTable(){
    document.getElementById('selfTableSection').classList.add('hidden');
    document.getElementById('facilityTableSection').classList.remove('hidden');
    document.getElementById('btnSelfTable').classList.remove('bg-brand-red','text-white','shadow-md');
    document.getElementById('btnSelfTable').classList.add('bg-gray-100','text-gray-700','border-2','border-gray-200');
    document.getElementById('btnFacilityTable').classList.remove('bg-gray-100','text-gray-700','border-gray-200');
    document.getElementById('btnFacilityTable').classList.add('bg-brand-red','text-white','shadow-md');
}

/* ══════════════════════════════════════════════════
    STATISTICS LOADER
══════════════════════════════════════════════════ */
async function loadTestingStats(){
    try{
        const res = await fetch(API,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'get_testing_stats'})});
        const data = await res.json();
        if(data.success && data.stats){
            document.getElementById('statSelfTotal').textContent = data.stats.self_total || 0;
            document.getElementById('statSelfPending').textContent = data.stats.self_pending || 0;
            document.getElementById('statFacilityTotal').textContent = data.stats.facility_total || 0;
            document.getElementById('statFacilityCompleted').textContent = data.stats.facility_completed || 0;
        }
    } catch(e){
        console.error('Stats load error',e);
    }
}

function makeTestCard(t, idPrefix, onclick) {
    return `<button onclick="${onclick}('${t.replace(/'/g,"\\'")}')\" id="${idPrefix}${t.replace(/\s+/g,'_')}"
        class="test-card-${idPrefix} text-left p-4 rounded-xl border-2 border-gray-200 hover:border-brand-red transition-all flex items-center gap-3 w-full">
        <div class="card-icon w-9 h-9 rounded-lg bg-brand-red/10 flex items-center justify-center flex-shrink-0">${SYRINGESVG}</div>
        <span class="font-semibold text-gray-800 text-sm">${t}</span>
    </button>`;
}
function makeHospitalCard(f, idPrefix, onclick) {
    const safeN = f.name.replace(/'/g,"\\'");
    return `<button onclick="${onclick}('${safeN}','${f.city}')" id="${idPrefix}${f.name.replace(/\W+/g,'_')}"
        class="hosp-card-${idPrefix} text-left px-4 py-3 rounded-xl border-2 border-gray-200 hover:border-brand-red transition-all flex items-center justify-between w-full">
        <div><p class="font-semibold text-gray-800 text-sm">${f.name}</p><p class="text-xs text-gray-400 mt-0.5">${f.city}</p></div>
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-300 flex-shrink-0"><path d="m9 18 6-6-6-6"/></svg>
    </button>`;
}
function selectCard(el, groupClass) {
    document.querySelectorAll('.'+groupClass).forEach(c => {
        c.classList.remove('border-red-600','border-2','bg-red-50');
        c.style.borderColor = '#dc2626';
        const icon = c.querySelector('.card-icon');
        if(icon) icon.classList.remove('bg-red-100');
    });
    if(el) {
        el.classList.add('border-red-600','border-2','bg-red-50');
        el.style.borderColor = '#dc2626';
        const icon = el.querySelector('.card-icon');
        if(icon) icon.classList.add('bg-red-100');
    }
}
function selectTimeCard(el) {
    document.querySelectorAll('.time-card').forEach(c => {
        c.classList.remove('border-red-600','bg-red-50','text-red-600','shadow-md');
        c.style.border = 'none';
        c.style.background = 'transparent';
    });
    if(el) {
        el.classList.add('border-red-600','bg-red-50','text-red-600','shadow-md');
        el.style.border = '2px solid #dc2626';
        el.style.background = '#fef2f2';
    }
}

/* ══════════════════════════════════════
   SELF-TEST WIZARD (4 steps)
═════════════════════════════════════ */
let sStep=1, sState={testName:null,hospital:null,district:null,count:1,delivery_address:''};

function openSelfWizard(){
    sStep=1; sState={testName:null,hospital:null,district:null,count:1,delivery_address:''};
    document.getElementById('sDistrictSelect').value='';
    document.getElementById('sHospitalCards').innerHTML='<p class="text-xs text-gray-400 text-center py-4">Select a district to see clinics.</p>';
    document.getElementById('sDeliveryAddress').value='';
    document.getElementById('selfTestCards').innerHTML = SELF_TESTS.map(t=>makeTestCard(t,'stc-','sSelectTest')).join('');
    sRender();
    document.getElementById('selfModal').classList.remove('hidden');
}
function closeSelfModal(){ document.getElementById('selfModal').classList.add('hidden'); }
document.getElementById('selfModal').addEventListener('click',e=>{ if(e.target===e.currentTarget) closeSelfModal(); });

function sRender(){
    document.getElementById('sStepNum').textContent=sStep;
    document.getElementById('sProgress').style.width=(sStep/4*100)+'%';
    const titles=['Select Test Name','Order From','Delivery Address','Confirm Order'];
    document.getElementById('sTitle').textContent=titles[sStep-1];
    [1,2,3,4].forEach(i=>document.getElementById('sStep'+i).classList.toggle('hidden',i!==sStep));
    document.getElementById('sPrevBtn').classList.toggle('hidden',sStep===1);
    document.getElementById('sNextBtn').classList.toggle('hidden',sStep===4);
    document.getElementById('sOrderBtn').classList.toggle('hidden',sStep!==4);
    if(sStep===2){
        // reset hospital when entering step 2
        sState.hospital=null; sState.district=null;
        document.getElementById('sDistrictSelect').value='';
        document.getElementById('sHospitalCards').innerHTML='<p class="text-xs text-gray-400 text-center py-4">Select a district to see clinics.</p>';
    }
    if(sStep===4){
        document.getElementById('sSumTest').textContent     = sState.testName;
        document.getElementById('sSumHospital').textContent = sState.hospital;
        document.getElementById('sSumDistrict').textContent = sState.district;
        document.getElementById('sCountDisplay').textContent= sState.count;
    }
    sBtnState();
}
function sBtnState(){
    const btn=document.getElementById('sNextBtn');
    let ok=false;
    if(sStep===1) ok=!!sState.testName;
    else if(sStep===2) ok=!!sState.hospital;
    else if(sStep===3) ok=!!sState.delivery_address && sState.delivery_address.trim().length>=5;
    btn.disabled=!ok;
    btn.classList.toggle('opacity-50',!ok); btn.classList.toggle('cursor-not-allowed',!ok);
}
function sSelectTest(name){
    sState.testName=name;
    selectCard(document.getElementById('stc-'+name.replace(/\s+/g,'_')),'test-card-stc-');
    sBtnState();
}
function sFilterHospitals(district){
    sState.hospital=null; sState.district=district||null; sBtnState();
    const c=document.getElementById('sHospitalCards');
    if(!district){ c.innerHTML='<p class="text-xs text-gray-400 text-center py-4">Select a district to see clinics.</p>'; return; }
    const filtered=FACILITIES.filter(f=>f.city===district);
    c.innerHTML=filtered.length ? filtered.map(f=>makeHospitalCard(f,'shc-','sSelectHospital')).join('') : '<p class="text-xs text-gray-400 text-center py-4">No clinics in this district.</p>';
}
function sSelectHospital(name,city){
    sState.hospital=name; sState.district=city;
    selectCard(document.getElementById('shc-'+name.replace(/\W+/g,'_')),'hosp-card-shc-');
    sBtnState();
}
function sSetDeliveryAddress(){
    sState.delivery_address=document.getElementById('sDeliveryAddress').value.trim();
    sBtnState();
}
function sChangeCount(d){ sState.count=Math.max(1,sState.count+d); document.getElementById('sCountDisplay').textContent=sState.count; }
function sGoNext(){ if(sStep<4){ sStep++; sRender(); } }
function sGoPrev(){ if(sStep>1){ sStep--; sRender(); } }

async function placeSelfOrder(){
    const btn=document.getElementById('sOrderBtn'); btn.disabled=true; btn.textContent='Placing…';
    try{
        const res=await fetch(API,{method:'POST',headers:{'Content-Type':'application/json'},
            body:JSON.stringify({
                action:'create_self_order',
                test_name:sState.testName,
                hospital:sState.hospital,
                district:sState.district,
                count:sState.count,
                delivery_address:sState.delivery_address
            })});
        const data=await res.json();
        if(data.success){ closeSelfModal(); loadSelfOrders(); loadTestingStats(); showToast('Order placed! Est. delivery: '+fmtDate(data.delivery_date)); }
        else showToast(data.message||'Failed','error');
    } catch(e){ showToast('Network error','error'); }
    finally{ btn.disabled=false; btn.textContent='Place Order'; }
}

/* ══════════════════════════════════════
   FACILITY WIZARD (4 steps)
══════════════════════════════════════ */
let fStep=1, fState={testName:null,hospital:null,district:null,date:null,time:null};

function openFacilityWizard(){
    fStep=1; fState={testName:null,hospital:null,district:null,date:null,time:null};
    document.getElementById('facilityTestCards').innerHTML = FACILITY_TESTS.map(t=>makeTestCard(t,'ftc-','fSelectTest')).join('');
    document.getElementById('fDistrictSelect').value='';
    document.getElementById('fHospitalCards').innerHTML='<p class="text-xs text-gray-400 text-center py-4">Select a district to see clinics.</p>';
    document.getElementById('fDatePicker').value=''; document.getElementById('fDatePicker').min=new Date().toISOString().split('T')[0];
    document.getElementById('fTimeCards').innerHTML='<p class="col-span-4 text-xs text-gray-400 text-center py-2">Select a date first.</p>';
    fRender();
    document.getElementById('facilityModal').classList.remove('hidden');
}
function closeFacilityModal(){ document.getElementById('facilityModal').classList.add('hidden'); }
document.getElementById('facilityModal').addEventListener('click',e=>{ if(e.target===e.currentTarget) closeFacilityModal(); });

function fRender(){
    document.getElementById('fStepNum').textContent=fStep;
    document.getElementById('fProgress').style.width=(fStep/4*100)+'%';
    const titles=['Select Test','Select Hospital','Date & Time','Confirm Booking'];
    document.getElementById('fTitle').textContent=titles[fStep-1];
    [1,2,3,4].forEach(i=>document.getElementById('fStep'+i).classList.toggle('hidden',i!==fStep));
    document.getElementById('fPrevBtn').classList.toggle('hidden',fStep===1);
    document.getElementById('fNextBtn').classList.toggle('hidden',fStep===4);
    document.getElementById('fBookBtn').classList.toggle('hidden',fStep!==4);
    if(fStep===4){
        document.getElementById('fSumTest').textContent     = fState.testName;
        document.getElementById('fSumHospital').textContent = fState.hospital;
        document.getElementById('fSumDistrict').textContent = fState.district;
        document.getElementById('fSumDate').textContent     = fmtDate(fState.date);
        document.getElementById('fSumTime').textContent     = fmt12(fState.time);
    }
    fBtnState();
}
function fBtnState(){
    const btn=document.getElementById('fNextBtn');
    let ok=false;
    if(fStep===1) ok=!!fState.testName;
    else if(fStep===2) ok=!!fState.hospital;
    else if(fStep===3) ok=!!fState.date&&!!fState.time;
    btn.disabled=!ok; btn.classList.toggle('opacity-50',!ok); btn.classList.toggle('cursor-not-allowed',!ok);
}
function fGoNext(){ if(fStep<4){ fStep++; fRender(); } }
function fGoPrev(){ if(fStep>1){ fStep--; fRender(); } }

function fSelectTest(name){
    fState.testName=name;
    selectCard(document.getElementById('ftc-'+name.replace(/\s+/g,'_')),'test-card-ftc-');
    fBtnState();
}
function fFilterFacilities(district){
    fState.hospital=null; fState.district=district||null; fBtnState();
    const c=document.getElementById('fHospitalCards');
    if(!district){ c.innerHTML='<p class="text-xs text-gray-400 text-center py-4">Select a district to see clinics.</p>'; return; }
    const filtered=FACILITIES.filter(f=>f.city===district);
    c.innerHTML=filtered.length ? filtered.map(f=>makeHospitalCard(f,'fhc-','fSelectHospital')).join('') : '<p class="text-xs text-gray-400 text-center py-4">No clinics in this district.</p>';
}
function fSelectHospital(name,city){
    fState.hospital=name; fState.district=city;
    selectCard(document.getElementById('fhc-'+name.replace(/\W+/g,'_')),'hosp-card-fhc-');
    fBtnState();
}
function fSetDate(val){
    fState.date=val; fState.time=null;
    if(!val){ document.getElementById('fTimeCards').innerHTML='<p class="col-span-4 text-xs text-gray-400 text-center py-2">Select a date first.</p>'; fBtnState(); return; }
    document.getElementById('fTimeCards').innerHTML=TIME_SLOTS.map(t=>`
        <button onclick="fSelectTime('${t}')" id="ftm-${t.replace(':','')}"
            class="time-card px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 transition-all" style="border:none;background:transparent;">
            ${fmt12(t)}
        </button>`).join('');
    fBtnState();
}
function fSelectTime(t){
    fState.time=t;
    selectTimeCard(document.getElementById('ftm-'+t.replace(':','')));
    fBtnState();
}

async function placeFacilityBooking(){
    const btn=document.getElementById('fBookBtn'); btn.disabled=true; btn.textContent='Booking…';
    try{
        const res=await fetch(API,{method:'POST',headers:{'Content-Type':'application/json'},
            body:JSON.stringify({action:'create_facility_booking',test_name:fState.testName,hospital:fState.hospital,district:fState.district,appointment_date:fState.date,appointment_time:fState.time+':00'})});
        const data=await res.json();
        if(data.success){ closeFacilityModal(); loadFacilityBookings(); loadTestingStats(); showToast('Booking confirmed! Remember to arrive 15 mins early.'); }
        else showToast(data.message||'Failed','error');
    } catch(e){ showToast('Network error','error'); }
    finally{ btn.disabled=false; btn.textContent='Confirm Booking'; }
}

/* ══════════════════════════════════════
   LOAD TABLES
══════════════════════════════════════ */
async function loadSelfOrders(){
    const tb=document.getElementById('selfOrdersBody');
    tb.innerHTML='<tr><td colspan="8" class="px-6 py-8 text-center"><div class="animate-spin rounded-full h-7 w-7 border-b-2 border-brand-red mx-auto"></div></td></tr>';
    try{
        const res=await fetch(API,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'get_self_orders'})});
        const data=await res.json();
        if(!data.success) throw Error(data.message);
        const orders=data.orders||[];
        if(!orders.length){ tb.innerHTML='<tr><td colspan="8" class="px-6 py-8 text-center text-gray-400 text-sm">No orders yet. Click "Request New Test Kit" to get started.</td></tr>'; return; }
        tb.innerHTML=orders.map(o=>`<tr class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">${o.test_name}</td>
            <td class="px-6 py-4 text-sm text-gray-700">${o.hospital||'—'}</td>
            <td class="px-6 py-4 text-sm text-gray-600">${o.district||'—'}</td>
            <td class="px-6 py-4 text-sm text-gray-600 text-center">${o.count}</td>
            <td class="px-6 py-4 text-sm text-gray-600">${fmtDate(o.ordered_date)}</td>
            <td class="px-6 py-4 text-sm text-gray-600">${fmtDate(o.delivery_date)}</td>
            <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs font-semibold ${statusCls(o.status)}">${cap(o.status)}</span></td>
            <td class="px-6 py-4">${o.status==='pending'
                ?`<button onclick="openDeleteSelfModal(${o.order_id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>Delete</button>`
                :'<span class="text-xs text-gray-400 italic">—</span>'
            }</td>
        </tr>`).join('');
    } catch(e){ tb.innerHTML=`<tr><td colspan="8" class="px-6 py-8 text-center text-red-500 text-sm">Error: ${e.message}</td></tr>`; }
}

async function loadFacilityBookings(){
    const tb=document.getElementById('facilityBookingsBody');
    tb.innerHTML='<tr><td colspan="7" class="px-6 py-8 text-center"><div class="animate-spin rounded-full h-7 w-7 border-b-2 border-brand-red mx-auto"></div></td></tr>';
    try{
        const res=await fetch(API,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'get_facility_bookings'})});
        const data=await res.json();
        if(!data.success) throw Error(data.message);
        const bk=data.bookings||[];
        if(!bk.length){ tb.innerHTML='<tr><td colspan="7" class="px-6 py-8 text-center text-gray-400 text-sm">No bookings yet. Click "Book a Test" to schedule one.</td></tr>'; return; }
        tb.innerHTML=bk.map(b=>`<tr class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">${b.test_name}</td>
            <td class="px-6 py-4 text-sm text-gray-700">${b.hospital}</td>
            <td class="px-6 py-4 text-sm text-gray-600">${b.district}</td>
            <td class="px-6 py-4 text-sm text-gray-600">${fmtDate(b.appointment_date)}</td>
            <td class="px-6 py-4 text-sm text-gray-600">${fmt12(b.appointment_time.slice(0,5))}</td>
            <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs font-semibold ${bkStatusCls(b.status)}">${cap(b.status)}</span></td>
            <td class="px-6 py-4">${b.status==='booked'
                ?`<button onclick="openDeleteFacilityModal(${b.booking_id})" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>Delete</button>`
                :'<span class="text-xs text-gray-400 italic">—</span>'
            }</td>
        </tr>`).join('');
    } catch(e){ tb.innerHTML=`<tr><td colspan="7" class="px-6 py-8 text-center text-red-500 text-sm">Error: ${e.message}</td></tr>`; }
}

async function cancelSelf(id){
    if(!confirm('Cancel this test kit order?')) return;
    const res=await fetch(API,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'cancel_self_order',order_id:id})});
    const d=await res.json();
    d.success?(loadSelfOrders(),loadTestingStats(),showToast('Order cancelled.')):showToast(d.message||'Failed','error');
}
async function cancelFacility(id){
    if(!confirm('Cancel this facility booking?')) return;
    const res=await fetch(API,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'cancel_facility_booking',booking_id:id})});
    const d=await res.json();
    d.success?(loadFacilityBookings(),loadTestingStats(),showToast('Booking cancelled.')):showToast(d.message||'Failed','error');
}

// ── Delete Self-Test Order Modal ──
function openDeleteSelfModal(orderId) {
    document.getElementById('deleteSelfOrderId').value = orderId;
    const modal = document.getElementById('deleteSelfModal');
    const content = document.getElementById('deleteSelfContent');
    const backdrop = document.getElementById('deleteSelfBackdrop');
    modal.classList.remove('hidden');
    setTimeout(() => {
        backdrop.classList.remove('opacity-0');
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}
function closeDeleteSelfModal() {
    const modal = document.getElementById('deleteSelfModal');
    const content = document.getElementById('deleteSelfContent');
    const backdrop = document.getElementById('deleteSelfBackdrop');
    backdrop.classList.add('opacity-0');
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    setTimeout(() => modal.classList.add('hidden'), 300);
}
async function confirmDeleteSelf() {
    const id = document.getElementById('deleteSelfOrderId').value;
    closeDeleteSelfModal();
    const res = await fetch(API, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'delete_self_order', order_id: id})
    });
    const d = await res.json();
    d.success ? (loadSelfOrders(), loadTestingStats(), showToast('Order deleted permanently.')) : showToast(d.message || 'Delete failed', 'error');
}
// Close modal on backdrop click
document.getElementById('deleteSelfBackdrop').addEventListener('click', closeDeleteSelfModal);

// ── Delete Facility Booking Modal ──
function openDeleteFacilityModal(bookingId) {
    document.getElementById('deleteFacilityBookingId').value = bookingId;
    const modal = document.getElementById('deleteFacilityModal');
    const content = document.getElementById('deleteFacilityContent');
    const backdrop = document.getElementById('deleteFacilityBackdrop');
    modal.classList.remove('hidden');
    setTimeout(() => {
        backdrop.classList.remove('opacity-0');
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}
function closeDeleteFacilityModal() {
    const modal = document.getElementById('deleteFacilityModal');
    const content = document.getElementById('deleteFacilityContent');
    const backdrop = document.getElementById('deleteFacilityBackdrop');
    backdrop.classList.add('opacity-0');
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    setTimeout(() => modal.classList.add('hidden'), 300);
}
async function confirmDeleteFacility() {
    const id = document.getElementById('deleteFacilityBookingId').value;
    closeDeleteFacilityModal();
    const res = await fetch(API, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'delete_facility_booking', booking_id: id})
    });
    const d = await res.json();
    d.success ? (loadFacilityBookings(), loadTestingStats(), showToast('Booking deleted permanently.')) : showToast(d.message || 'Delete failed', 'error');
}
// Close modal on backdrop click
document.getElementById('deleteFacilityBackdrop').addEventListener('click', closeDeleteFacilityModal);

function fmtDate(d){ if(!d) return '—'; return new Date(d+'T00:00:00').toLocaleDateString(undefined,{year:'numeric',month:'short',day:'numeric'}); }
function cap(s){ return s?s.charAt(0).toUpperCase()+s.slice(1):''; }
function statusCls(s){ return s==='pending'?'bg-amber-100 text-amber-700':s==='delivered'?'bg-green-100 text-green-700':'bg-gray-100 text-gray-500'; }
function bkStatusCls(s){ return s==='booked'?'bg-blue-100 text-blue-700':s==='completed'?'bg-green-100 text-green-700':'bg-gray-100 text-gray-500'; }
function showToast(msg,type='success'){
    const t=document.getElementById('toast');
    t.className=`fixed bottom-6 right-6 z-[9999] flex items-center px-5 py-3.5 rounded-xl shadow-2xl text-sm font-semibold ${type==='success'?'bg-green-600 text-white':'bg-red-600 text-white'}`;
    t.textContent=msg;
    requestAnimationFrame(()=>{t.style.opacity='1';t.style.transform='translateY(0)';});
    setTimeout(()=>{t.style.opacity='0';setTimeout(()=>t.className='fixed bottom-6 right-6 z-[9999] hidden',300);},4500);
}
function toggleSidebar(){
    document.querySelector('aside').classList.toggle('sidebar-collapsed');
    const ic=document.getElementById('sidebar-toggle-icon');
    ic.innerHTML=document.querySelector('aside').classList.contains('sidebar-collapsed')?'<path d="m9 18 6-6-6-6"></path>':'<path d="m15 18-6-6 6-6"></path>';
}

loadSelfOrders();
loadFacilityBookings();
loadTestingStats();
</script>
</body>
</html>