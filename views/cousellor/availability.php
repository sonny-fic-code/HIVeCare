<?php
session_start();

if (!isset($_SESSION['username']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'counsellor') {
    header('Location: /project/index/login.php');
    exit;
}

include 'header.php';
?>

<!-- Main Dashboard Content -->
<div class="flex min-h-screen pt-16">
    <!-- Sidebar -->
    <div class="hidden lg:block">
        <aside class="fixed left-0 top-14 sm:top-16 bottom-0 z-20 w-72 bg-brand-red text-white border-r border-brand-red-dark shadow-xl flex flex-col transition-all duration-300 ease-in-out">
            <button class="absolute -right-3 top-6 w-7 h-7 bg-brand-red-dark border border-brand-red-light rounded-full shadow-lg flex items-center justify-center text-gray-300 hover:text-brand-gold hover:scale-110 transition-all duration-200 z-50" title="Collapse sidebar" onclick="toggleSidebar()">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left w-4 h-4" id="sidebar-toggle-icon"><path d="m15 18-6-6 6-6"></path></svg>
            </button>

            <!-- User Profile Section -->
            <div class="p-3 sm:p-4 border-b border-white/10">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5">
                    <div class="relative">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-brand-gold to-yellow-600 p-[2px]">
                            <div class="w-full h-full rounded-full bg-brand-red overflow-hidden">
                                <img src="/project/assets/img/counsel.jpg" alt="User Profile" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 border-2 border-brand-red rounded-full"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate"><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?></p>
                        <p class="text-xs text-gray-400 truncate"><?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'user@example.com'; ?></p>
                        <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-brand-gold/20 text-brand-gold uppercase tracking-wide">COUNSELLOR</span>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-2 sm:p-3 space-y-1 overflow-y-auto scrollbar-thin scrollbar-thumb-white/10 hover:scrollbar-thumb-white/20">
                <!-- Dashboard -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/index.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width:180px;opacity:1;overflow:hidden;">Dashboard</span>
                    </a>
                </div>
                <!-- Counselling Sessions -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/sessions.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-check w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path><path d="m9 16 2 2 4-4"></path></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width:180px;opacity:1;overflow:hidden;">Counselling Sessions</span>
                    </a>
                </div>
                <!-- My Availability (ACTIVE) -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative bg-white/10 text-brand-gold font-bold transform scale-[1.02]" href="/project/views/cousellor/availability.php">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 rounded-r bg-brand-gold shadow-[0_0_10px_rgba(239,191,4,0.5)]"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock w-5 h-5 flex-shrink-0 transition-all duration-300 text-brand-gold scale-110"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-brand-gold" style="max-width:180px;opacity:1;overflow:hidden;">My Availability</span>
                    </a>
                </div>
                <!-- Consultation Notes -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/notes.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" x2="8" y1="13" y2="13"></line><line x1="16" x2="8" y1="17" y2="17"></line><line x1="10" x2="8" y1="9" y2="9"></line></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width:180px;opacity:1;overflow:hidden;">Consultation Notes</span>
                    </a>
                </div>
                <!-- Feedback -->
                <div class="relative">
                    <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl transition-all duration-300 ease-out group relative text-gray-300 hover:text-white hover:bg-white/5 hover:scale-[1.01]" href="/project/views/cousellor/feedback.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-5 h-5 flex-shrink-0 transition-all duration-300 text-gray-400 group-hover:text-brand-gold group-hover:scale-105"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                        <span class="ml-3 text-sm font-medium truncate whitespace-nowrap transition-all duration-300 text-gray-300 group-hover:text-white" style="max-width:180px;opacity:1;overflow:hidden;">Feedback</span>
                    </a>
                </div>
            </nav>

            <!-- Bottom -->
            <div class="border-t border-white/10 bg-black/20 p-2 sm:p-3 space-y-1">
                <a class="flex items-center min-h-[44px] px-3 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all" href="/project/index/help.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-help-circle w-5 h-5"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><path d="M12 17h.01"></path></svg>
                    <span class="ml-3 text-sm font-medium whitespace-nowrap" style="max-width:150px;opacity:1;overflow:hidden;transition:300ms;">Help &amp; Support</span>
                </a>
            </div>
        </aside>
    </div>

    <!-- Main Content -->
    <main class="flex-1 transition-all duration-300 ease-in-out min-h-[calc(100vh-4rem)] w-full lg:ml-72">
        <div class="max-w-10xl mx-auto">
            <!-- Fixed page header bar -->
            <div class="hidden sm:block fixed top-16 right-0 z-20 bg-white border-b border-gray-200 left-0 lg:left-72" style="transition:left 300ms cubic-bezier(0.4,0,0.2,1);">
                <div class="px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-1 h-8 rounded-full bg-gradient-to-b from-brand-red to-brand-red-light"></div>
                            <div>
                                <h1 class="text-xl sm:text-2xl font-bold text-red-600">My Availability</h1>
                                <p class="text-sm text-gray-500">Manage your weekly schedule</p>
                            </div>
                        </div>
                        <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-brand-red/10 text-brand-red border border-brand-red/20">COUNSELLOR Dashboard</span>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="relative p-3 sm:p-4 md:p-6 lg:p-8 min-h-[calc(100vh-4rem)]" style="margin-top:0px;">
                <div class="availability-container">

                    <div class="week-controls">
                        <div class="flex items-center gap-4">
                            <div class="current-week-label" id="currentWeekRange"><!-- JS fills this --></div>
                            <div class="flex gap-2">
                                <select id="yearSelect"  class="border rounded px-2 py-1 text-sm bg-white" onchange="updateDateFromSelectors()"><!-- JS fills --></select>
                                <select id="monthSelect" class="border rounded px-2 py-1 text-sm bg-white" onchange="updateDateFromSelectors()"><!-- JS fills --></select>
                                <select id="weekSelect"  class="border rounded px-2 py-1 text-sm bg-white" onchange="updateWeekFromSelector()"><!-- JS fills --></select>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="changeWeek(-1)" class="px-3 py-1 border rounded hover:bg-gray-50">Prev Week</button>
                            <button onclick="changeWeek(1)"  class="px-3 py-1 border rounded hover:bg-gray-50">Next Week</button>
                            <button onclick="goToThisWeek()" class="px-3 py-1 bg-brand-red text-white rounded hover:bg-brand-red-dark">This Week</button>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button class="btn-mark-available"   onclick="setSelectionStatus('available')">Mark As Available</button>
                        <button class="btn-mark-unavailable" onclick="setSelectionStatus('unavailable')">Mark As Unavailable</button>
                    </div>

                    <div class="availability-grid" id="availabilityGrid">
                        <!-- Header Row -->
                        <div class="grid-header-cell">Time</div>
                        <div class="grid-header-cell">Monday</div>
                        <div class="grid-header-cell">Tuesday</div>
                        <div class="grid-header-cell">Wednesday</div>
                        <div class="grid-header-cell">Thursday</div>
                        <div class="grid-header-cell">Friday</div>
                        <div class="grid-header-cell">Saturday</div>
                        <div class="grid-header-cell">Sunday</div>
                        <!-- Grid cells generated by JS -->
                    </div>

                    <div class="bottom-actions">
                        <button class="px-4 py-2 text-red-600 border border-red-200 rounded-lg hover:bg-red-50" onclick="markWholeDayUnavailable()">Mark Day as Unavailable</button>
                        <button class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="clearAllSelections()">Clear All</button>
                        <button class="btn-save" onclick="saveAvailability()">Save Availability</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.querySelector('aside');
        const icon    = document.getElementById('sidebar-toggle-icon');
        if (sidebar.classList.contains('sidebar-collapsed')) {
            sidebar.classList.remove('sidebar-collapsed');
            icon.innerHTML = '<path d="m15 18-6-6 6-6"></path>';
        } else {
            sidebar.classList.add('sidebar-collapsed');
            icon.innerHTML = '<path d="m9 18 6-6-6-6"></path>';
        }
    }

    // ── Availability Logic (mirrors doctor availability.php) ──────────────

    let currentWeekStart = getMonday(new Date());
    let isMouseDown      = false;
    let selectedCells    = new Set();
    let isDragging       = false;
    let availabilityData  = new Map();

    document.addEventListener('DOMContentLoaded', () => {
        setupGridInteraction();
        setupDropdowns();
        renderGrid();
        loadWeeklyData();
        syncDropdownsToCurrentDate();
    });

    const months = ["January","February","March","April","May","June","July","August","September","October","November","December"];

    function setupDropdowns() {
        const yearSelect  = document.getElementById('yearSelect');
        const monthSelect = document.getElementById('monthSelect');
        const currentYear = new Date().getFullYear();
        for (let y = currentYear - 1; y <= currentYear + 2; y++) {
            const opt = document.createElement('option');
            opt.value = y; opt.innerText = y;
            yearSelect.appendChild(opt);
        }
        months.forEach((m, i) => {
            const opt = document.createElement('option');
            opt.value = i; opt.innerText = m;
            monthSelect.appendChild(opt);
        });
        populateWeeks(currentYear, new Date().getMonth());
    }

    function populateWeeks(year, monthIndex) {
        const weekSelect = document.getElementById('weekSelect');
        weekSelect.innerHTML = '';
        const firstDay = new Date(year, monthIndex, 1);
        const lastDay  = new Date(year, monthIndex + 1, 0);
        let current    = getMonday(firstDay);
        let weekCount  = 1;
        while (current <= lastDay) {
            const weekEnd = addDays(current, 6);
            const opt = document.createElement('option');
            opt.value   = formatDate(current);
            opt.innerText = `Week ${weekCount} (${formatDisplayDate(current)} - ${formatDisplayDate(weekEnd)})`;
            weekSelect.appendChild(opt);
            current = addDays(current, 7);
            weekCount++;
        }
    }

    function updateDateFromSelectors() {
        const year  = parseInt(document.getElementById('yearSelect').value);
        const month = parseInt(document.getElementById('monthSelect').value);
        populateWeeks(year, month);
        const weekSelect = document.getElementById('weekSelect');
        if (weekSelect.options.length > 0) {
            weekSelect.selectedIndex = 0;
            currentWeekStart = new Date(weekSelect.value);
            renderGrid(); loadWeeklyData();
        }
    }

    function updateWeekFromSelector() {
        const val = document.getElementById('weekSelect').value;
        if (val) { currentWeekStart = new Date(val); renderGrid(); loadWeeklyData(); }
    }

    function syncDropdownsToCurrentDate() {
        const year  = currentWeekStart.getFullYear();
        const month = currentWeekStart.getMonth();
        document.getElementById('yearSelect').value  = year;
        document.getElementById('monthSelect').value = month;
        populateWeeks(year, month);
        const currentStr  = formatDate(currentWeekStart);
        const weekSelect  = document.getElementById('weekSelect');
        for (let i = 0; i < weekSelect.options.length; i++) {
            if (weekSelect.options[i].value === currentStr) { weekSelect.selectedIndex = i; break; }
        }
    }

    function getMonday(d) {
        d = new Date(d);
        const day  = d.getDay();
        const diff = d.getDate() - day + (day === 0 ? -6 : 1);
        return new Date(d.setDate(diff));
    }

    function addDays(date, days) {
        const r = new Date(date);
        r.setDate(r.getDate() + days);
        return r;
    }

    function formatDate(date)        { return date.toISOString().split('T')[0]; }
    function formatDisplayDate(date) { return date.toLocaleDateString('en-US', { month:'short', day:'numeric' }); }

    function changeWeek(offset) {
        currentWeekStart = addDays(currentWeekStart, offset * 7);
        renderGrid(); loadWeeklyData(); syncDropdownsToCurrentDate();
    }

    function goToThisWeek() {
        currentWeekStart = getMonday(new Date());
        renderGrid(); loadWeeklyData(); syncDropdownsToCurrentDate();
    }

    function renderGrid() {
        const weekEnd = addDays(currentWeekStart, 6);
        document.getElementById('currentWeekRange').textContent =
            `${formatDisplayDate(currentWeekStart)} - ${formatDisplayDate(weekEnd)}, ${currentWeekStart.getFullYear()}`;

        const grid    = document.getElementById('availabilityGrid');
        const headers = grid.querySelectorAll('.grid-header-cell');
        grid.innerHTML = '';
        headers.forEach(h => grid.appendChild(h));

        for (let hour = 9; hour < 20; hour++) {
            const timeLabel = document.createElement('div');
            timeLabel.className   = 'time-label-cell';
            timeLabel.textContent = `${hour}:00 - ${hour + 1}:00`;
            grid.appendChild(timeLabel);

            for (let i = 0; i < 7; i++) {
                const dayDate  = addDays(currentWeekStart, i);
                const dateStr  = formatDate(dayDate);
                const startTime = `${String(hour).padStart(2,'0')}:00:00`;
                const endTime   = `${String(hour+1).padStart(2,'0')}:00:00`;
                const cellKey   = `${dateStr}|${startTime}`;

                const cell = document.createElement('div');
                cell.className       = 'grid-cell';
                cell.dataset.date      = dateStr;
                cell.dataset.startTime = startTime;
                cell.dataset.endTime   = endTime;
                cell.dataset.key       = cellKey;

                const state = availabilityData.get(cellKey);
                if (state) {
                    cell.classList.add(state);
                    cell.textContent = state === 'available' ? 'Available' : 'Unavailable';
                }
                grid.appendChild(cell);
            }
        }
    }

    function setupGridInteraction() {
        const grid = document.getElementById('availabilityGrid');
        grid.addEventListener('mousedown', e => {
            if (e.target.classList.contains('grid-cell')) {
                isMouseDown = true; isDragging = false; toggleSelection(e.target);
            }
        });
        grid.addEventListener('mouseover', e => {
            if (isMouseDown && e.target.classList.contains('grid-cell')) {
                isDragging = true; toggleSelection(e.target, true);
            }
        });
        document.addEventListener('mouseup', () => { isMouseDown = false; });
    }

    function toggleSelection(cell, forceAdd = false) {
        if (cell.classList.contains('selected') && !forceAdd && !isDragging) {
            cell.classList.remove('selected'); selectedCells.delete(cell);
        } else {
            cell.classList.add('selected'); selectedCells.add(cell);
        }
    }

    function setSelectionStatus(status) {
        if (selectedCells.size === 0) { alert('Please select cells first.'); return; }
        selectedCells.forEach(cell => {
            cell.classList.remove('available','unavailable');
            cell.textContent = '';
            cell.classList.add(status);
            cell.textContent = status === 'available' ? 'Available' : 'Unavailable';
            cell.classList.remove('selected');
            availabilityData.set(cell.dataset.key, status);
        });
        selectedCells.clear();
    }

    function clearAllSelections() {
        if (!confirm('Are you sure you want to clear all marked slots for this week?')) return;
        document.querySelectorAll('.grid-cell').forEach(cell => {
            cell.classList.remove('available','unavailable');
            cell.textContent = '';
            availabilityData.delete(cell.dataset.key);
        });
        availabilityData.clear();
    }

    function markWholeDayUnavailable() {
        if (selectedCells.size > 0) {
            const days = new Set();
            selectedCells.forEach(cell => days.add(cell.dataset.date));
            days.forEach(date => {
                document.querySelectorAll(`.grid-cell[data-date="${date}"]`).forEach(cell => {
                    cell.classList.remove('available','unavailable','selected');
                    cell.classList.add('unavailable');
                    cell.textContent = 'Unavailable';
                    availabilityData.set(cell.dataset.key, 'unavailable');
                    selectedCells.delete(cell);
                });
            });
        } else {
            alert('Please select at least one cell in the day you want to mark unavailable.');
        }
    }

    async function loadWeeklyData() {
        const startDate = formatDate(currentWeekStart);
        const endDate   = formatDate(addDays(currentWeekStart, 6));
        try {
            const res    = await fetch('/project/controllers/cousellor/availability.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_weekly_availability', start_date: startDate, end_date: endDate })
            });
            const result = await res.json();
            if (result.success) {
                result.data.forEach(item => {
                    const key  = `${item.availability_date}|${item.start_time}`;
                    availabilityData.set(key, item.status);
                    const cell = document.querySelector(`.grid-cell[data-key="${key}"]`);
                    if (cell) {
                        cell.classList.remove('available','unavailable');
                        cell.classList.add(item.status);
                        cell.textContent = item.status === 'available' ? 'Available' : 'Unavailable';
                    }
                });
            }
        } catch(e) { console.error('Error loading availability:', e); }
    }

    async function saveAvailability() {
        const slots = [];
        availabilityData.forEach((status, key) => {
            const [date, startTime] = key.split('|');
            const startHour = parseInt(startTime.split(':')[0]);
            const endTime   = `${String(startHour + 1).padStart(2,'0')}:00:00`;
            slots.push({ date, start_time: startTime, end_time: endTime, status });
        });

        const startDate = formatDate(currentWeekStart);
        const endDate   = formatDate(addDays(currentWeekStart, 6));

        try {
            const res    = await fetch('/project/controllers/cousellor/availability.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'save_weekly_availability', start_date: startDate, end_date: endDate, slots })
            });
            const result = await res.json();
            if (result.success) {
                alert('Availability saved successfully!');
            } else {
                alert('Error saving: ' + result.message);
            }
        } catch(e) {
            console.error('Error saving:', e);
            alert('An error occurred while saving.');
        }
    }
</script>

</body>
</html>
