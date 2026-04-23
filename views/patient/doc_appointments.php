<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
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
        <div class="max-w-10xl mx-auto">
            <!-- Header Section -->
            <div class="hidden sm:block fixed top-16 right-0 z-20 bg-white border-b border-gray-200 left-0 lg:left-72" style="transition: left 300ms cubic-bezier(0.4, 0, 0.2, 1);">
                <div class="px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-1 h-8 rounded-full bg-gradient-to-b from-brand-red to-brand-red-light"></div>
                            <div>
                                <h1 class="text-xl sm:text-2xl font-bold text-brand-red">My Doctor Appointments</h1>
                                <p class="text-sm text-gray-500">Manage your doctor appointments</p>
                            </div>
                        </div>
                        <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-brand-red/10 text-brand-red border border-brand-red/20">PATIENT Dashboard</span>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="relative p-3 sm:p-4 md:p-6 lg:p-8 min-h-[calc(100vh-4rem)]" style="margin-top: 100px;">
                <div class="w-full" style="opacity: 1;">
                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <!-- Upcoming Appointments -->
                        <div class="bg-brand-red text-white rounded-lg p-4 shadow-sm">
                            <div class="text-2xl font-bold" id="upcomingAppointments">0</div>
                            <div class="text-sm opacity-90">Upcoming Appointments</div>
                        </div>

                        <!-- Completed Appointments -->
                        <div class="bg-brand-red text-white rounded-lg p-4 shadow-sm">
                            <div class="text-2xl font-bold" id="completedAppointments">0</div>
                            <div class="text-sm opacity-90">Completed Appointments</div>
                        </div>

                        <!-- Cancelled Appointments -->
                        <div class="bg-brand-red text-white rounded-lg p-4 shadow-sm">
                            <div class="text-2xl font-bold" id="cancelledAppointments">0</div>
                            <div class="text-sm opacity-90">Cancelled Appointments</div>
                        </div>

                        <!-- No-Show Count -->
                        <div class="bg-brand-red text-white rounded-lg p-4 shadow-sm">
                            <div class="text-2xl font-bold" id="noShowAppointments">0</div>
                            <div class="text-sm opacity-90">No-Show Count</div>
                        </div>
                    </div>

                    <!-- Appointments Table -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-brand-red">Doctor Appointments</h3>
                            <div class="flex gap-2">
                                <button class="bg-brand-red text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-brand-red-dark transition-colors" onclick="openNewAppointmentModal()">
                                    + New Appointment
                                </button>
                            </div>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-brand-red text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Doctor Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Time</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Mode</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="appointmentsTableBody" class="bg-white divide-y divide-gray-200">
                                    <!-- Appointments will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- New Appointment Modal -->
<div id="newAppointmentModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl shadow-xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto flex flex-col">
        <!-- Header -->
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-xl flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold">Book New Appointment</h3>
                <p class="text-sm opacity-80 mt-1">Step <span id="currentStepNum">1</span> of 4</p>
            </div>
            <button onclick="closeNewAppointmentModal()" class="text-white/70 hover:text-white hover:bg-white/20 transition-colors p-2 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <!-- Progress Bar -->
        <div class="w-full bg-gray-100 h-1.5">
            <div id="progressBar" class="bg-brand-red h-1.5 transition-all duration-300 ease-out" style="width: 25%"></div>
        </div>

        <form id="newAppointmentForm" class="flex-1 flex flex-col overflow-hidden">
            <div class="p-6 overflow-y-auto flex-1 custom-scrollbar">
                
                <!-- Step 1: Problem Area Selection -->
                <div id="step1" class="step-content">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Select Problem Area</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        <button type="button" class="problem-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-specialty="infectious">
                            <div class="flex-1">
                                <span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Infectious Disease</span>
                            </div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 group-hover:border-brand-red flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-brand-red opacity-0 group-[.selected]:opacity-100 transition-opacity"></div>
                            </div>
                        </button>
                        <button type="button" class="problem-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-specialty="internal">
                            <div class="flex-1">
                                <span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Internal Medicine</span>
                            </div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 group-hover:border-brand-red flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-brand-red opacity-0 group-[.selected]:opacity-100 transition-opacity"></div>
                            </div>
                        </button>
                        <button type="button" class="problem-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-specialty="sexual">
                            <div class="flex-1">
                                <span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Sexual Health</span>
                            </div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 group-hover:border-brand-red flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-brand-red opacity-0 group-[.selected]:opacity-100 transition-opacity"></div>
                            </div>
                        </button>
                        <button type="button" class="problem-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-specialty="immunology">
                            <div class="flex-1">
                                <span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Immunology</span>
                            </div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 group-hover:border-brand-red flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-brand-red opacity-0 group-[.selected]:opacity-100 transition-opacity"></div>
                            </div>
                        </button>
                        <button type="button" class="problem-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-specialty="hepatology">
                            <div class="flex-1">
                                <span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Hepatology</span>
                            </div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 group-hover:border-brand-red flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-brand-red opacity-0 group-[.selected]:opacity-100 transition-opacity"></div>
                            </div>
                        </button>
                        <button type="button" class="problem-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-specialty="neurology">
                            <div class="flex-1">
                                <span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Neurology</span>
                            </div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 group-hover:border-brand-red flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-brand-red opacity-0 group-[.selected]:opacity-100 transition-opacity"></div>
                            </div>
                        </button>
                        <button type="button" class="problem-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-specialty="dermatology">
                            <div class="flex-1">
                                <span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Dermatology</span>
                            </div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 group-hover:border-brand-red flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-brand-red opacity-0 group-[.selected]:opacity-100 transition-opacity"></div>
                            </div>
                        </button>
                        <button type="button" class="problem-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-specialty="psychiatry">
                            <div class="flex-1">
                                <span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Psychiatry</span>
                            </div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 group-hover:border-brand-red flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-brand-red opacity-0 group-[.selected]:opacity-100 transition-opacity"></div>
                            </div>
                        </button>
                        <button type="button" class="problem-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-specialty="obstetrics">
                            <div class="flex-1">
                                <span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Obstetrics</span>
                            </div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 group-hover:border-brand-red flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-brand-red opacity-0 group-[.selected]:opacity-100 transition-opacity"></div>
                            </div>
                        </button>
                        <button type="button" class="problem-area-btn group relative flex items-center p-4 bg-gray-50 border-2 border-transparent rounded-xl hover:border-brand-red/50 hover:bg-white hover:shadow-md transition-all duration-200 text-left" data-specialty="pediatrics">
                            <div class="flex-1">
                                <span class="font-semibold text-gray-700 group-hover:text-brand-red transition-colors block">Pediatrics</span>
                            </div>
                            <div class="w-4 h-4 rounded-full border-2 border-gray-300 group-hover:border-brand-red flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-brand-red opacity-0 group-[.selected]:opacity-100 transition-opacity"></div>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Doctor Selection -->
                <div id="step2" class="step-content hidden">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Select Doctor</h4>
                    <div id="doctorsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Doctor cards will be loaded here -->
                    </div>
                    <div id="noDoctorsMessage" class="hidden text-center py-8 text-gray-500 bg-gray-50 rounded-lg">
                        <p>No doctors found for this specialty.</p>
                    </div>
                </div>

                <!-- Step 3: Date and Time Selection -->
                <div id="step3" class="step-content hidden">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Select Date & Time</h4>
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Date</label>
                            <input type="date" id="appointmentDate" name="appointment_date" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent transition-all" required>
                            <p class="text-xs text-gray-500 mt-2">Please select a future date to see available time slots.</p>
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Available Time Slots</label>
                            <div id="timeSlots" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3">
                                <!-- Time slots will be loaded here -->
                            </div>
                            <div id="noSlotsMessage" class="hidden mt-4 text-center py-6 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                                <p class="text-gray-500 text-sm">Please select a date to view available time slots.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Mode Selection -->
                <div id="step4" class="step-content hidden">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Consultation Mode</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <button type="button" class="mode-card group p-6 bg-white border-2 border-gray-100 rounded-xl hover:border-brand-red hover:shadow-lg transition-all duration-200 text-center" data-mode="online">
                            <div class="w-16 h-16 mx-auto bg-blue-50 rounded-full flex items-center justify-center mb-4 group-hover:bg-brand-red/10 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600 group-hover:text-brand-red transition-colors">
                                    <path d="M15.9 11.15 21 15"></path>
                                    <path d="M15.9 12.85 21 9"></path>
                                    <rect width="18" height="18" x="3" y="21" rx="2" transform="rotate(-90 3 21)"></rect>
                                </svg>
                            </div>
                            <h5 class="font-bold text-gray-900 text-lg mb-1">Video Call</h5>
                            <p class="text-sm text-gray-500">Connect with doctor via secure video link</p>
                        </button>
                        
                        <button type="button" class="mode-card group p-6 bg-white border-2 border-gray-100 rounded-xl hover:border-brand-red hover:shadow-lg transition-all duration-200 text-center" data-mode="in-person">
                            <div class="w-16 h-16 mx-auto bg-green-50 rounded-full flex items-center justify-center mb-4 group-hover:bg-brand-red/10 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600 group-hover:text-brand-red transition-colors">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                            </div>
                            <h5 class="font-bold text-gray-900 text-lg mb-1">Call Back</h5>
                            <p class="text-sm text-gray-500">Request a phone call from the doctor</p>
                        </button>
                    </div>

                    <!-- Dynamic Fields -->
                    <div id="videoCallField" class="hidden animate-fade-in-up">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Video Call Link <span class="text-red-500">*</span></label>
                        <input type="url" id="videoCallLink" name="video_link" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent" placeholder="https://meet.google.com/..." required>
                        <p class="text-xs text-gray-500 mt-2">Paste the meeting link where you want to connect.</p>
                    </div>

                    <div id="doctorPhoneField" class="hidden animate-fade-in-up">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Your Phone Number <span class="text-red-500">*</span></label>
                        <input type="tel" id="doctorPhone" name="callback_number" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent" placeholder="+1234567890" required>
                        <p class="text-xs text-gray-500 mt-2">Enter the number you want the doctor to call.</p>
                    </div>
                </div>

                <input type="hidden" id="selectedSpecialty" name="specialty">
                <input type="hidden" id="selectedDoctorId" name="doctor_id">
                <input type="hidden" id="selectedTime" name="appointment_time">
                <input type="hidden" id="selectedMode" name="mode">

            </div>

            <!-- Footer / Navigation -->
            <div class="p-6 border-t border-gray-100 flex justify-between items-center bg-gray-50 rounded-b-xl">
                <button type="button" id="prevBtn" class="hidden px-6 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-medium hover:bg-gray-100 transition-colors" onclick="prevStep()">
                    Previous
                </button>
                <div class="flex-1"></div> <!-- Spacer -->
                <button type="button" id="nextBtn" class="px-8 py-2.5 rounded-xl bg-brand-red text-white font-bold hover:bg-brand-red/90 transition-all shadow-lg hover:shadow-brand-red/30 disabled:opacity-50 disabled:cursor-not-allowed" onclick="nextStep()" disabled>
                    Proceed
                </button>
                <button type="submit" id="submitBtn" class="hidden px-8 py-2.5 rounded-xl bg-brand-red text-white font-bold hover:bg-brand-red/90 transition-all shadow-lg hover:shadow-brand-red/30">
                    Book Appointment
                </button>
            </div>
        </form>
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
            <h3 class="text-xl font-bold text-gray-900 text-center">Cancel Appointment?</h3>
            <p class="text-sm text-gray-500 text-center mt-2 leading-relaxed">
                Are you sure you want to cancel this appointment?<br>
                <span class="font-semibold text-brand-red">This action cannot be undone.</span>
            </p>
        </div>
        <!-- Action Buttons -->
        <div class="flex items-center gap-3 px-6 pb-6 pt-2">
            <button
                id="deleteConfirmNo"
                class="flex-1 px-5 py-3 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition-colors">
                No, Keep It
            </button>
            <button
                id="deleteConfirmYes"
                class="flex-1 px-5 py-3 rounded-xl bg-brand-red text-white text-sm font-bold hover:bg-brand-red/90 transition-all shadow-lg hover:shadow-brand-red/30 disabled:opacity-50 disabled:cursor-not-allowed">
                Yes, Cancel It
            </button>
        </div>
    </div>
</div>

<!-- Edit Appointment Modal -->
<div id="editAppointmentModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 max-h-[90vh] overflow-y-auto">
        <!-- Header -->
        <div class="bg-brand-red text-white px-6 py-4 rounded-t-2xl flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold">Edit Appointment</h3>
                <p class="text-sm opacity-80 mt-0.5">Only scheduled appointments can be edited</p>
            </div>
            <button onclick="closeEditModal()" class="text-white/70 hover:text-white hover:bg-white/20 transition-colors p-2 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>

        <form id="editAppointmentForm" class="p-6 space-y-6">

            <!-- Date -->
            <div>
                <label for="editDate" class="block text-sm font-semibold text-gray-700 mb-1.5">Appointment Date</label>
                <input type="date" id="editDate" name="appointment_date"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent transition-all"
                    required>
            </div>

            <!-- Time Slots -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Available Time Slots</label>
                <div id="editTimeSlots" class="flex flex-wrap gap-2 min-h-[40px]">
                    <p class="text-sm text-gray-400 italic">Select a date to see slots</p>
                </div>
                <input type="hidden" id="editSelectedTime" name="appointment_time">
            </div>

            <!-- Mode -->
            <div>
                <label for="editMode" class="block text-sm font-semibold text-gray-700 mb-1.5">Consultation Mode</label>
                <select id="editMode" name="mode"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent transition-all">
                    <option value="online">Video Call</option>
                    <option value="in-person">Call Back</option>
                </select>
            </div>

            <!-- Video Call Link (conditional) -->
            <div id="editVideoCallField">
                <label for="editVideoLink" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Video Call Link <span class="text-red-500">*</span>
                </label>
                <input type="url" id="editVideoLink" name="video_link"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent transition-all"
                    placeholder="https://meet.google.com/...">
                <p class="text-xs text-gray-500 mt-1.5">Paste the meeting link where you want to connect.</p>
            </div>

            <!-- Callback Number (conditional) -->
            <div id="editCallbackField" class="hidden">
                <label for="editCallbackNumber" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Your Phone Number <span class="text-red-500">*</span>
                </label>
                <input type="tel" id="editCallbackNumber" name="callback_number"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent transition-all"
                    placeholder="+1234567890">
                <p class="text-xs text-gray-500 mt-1.5">Enter the number you want the doctor to call.</p>
            </div>

            <!-- Footer Buttons -->
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100">
                <button type="button" onclick="closeEditModal()"
                    class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                <button type="submit" id="editSaveBtn"
                    class="px-7 py-2.5 rounded-xl bg-brand-red text-white text-sm font-bold hover:bg-brand-red/90 transition-all shadow-lg hover:shadow-brand-red/30 disabled:opacity-50 disabled:cursor-not-allowed">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentStep = 1;
    const totalSteps = 4;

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

    // Modal Management
    function openNewAppointmentModal() {
        document.getElementById('newAppointmentModal').classList.remove('hidden');
        resetModal();
    }

    function closeNewAppointmentModal() {
        document.getElementById('newAppointmentModal').classList.add('hidden');
    }

    function resetModal() {
        currentStep = 1;
        
        // Reset Inputs
        document.getElementById('newAppointmentForm').reset();
        ['selectedSpecialty', 'selectedDoctorId', 'selectedTime', 'selectedMode'].forEach(id => {
            document.getElementById(id).value = '';
        });

        // Reset UI States
        document.querySelectorAll('.problem-area-btn').forEach(btn => {
            btn.classList.remove('border-brand-red', 'bg-white', 'shadow-md', 'selected');
            btn.classList.add('border-transparent');
            btn.querySelector('div.bg-brand-red').classList.remove('opacity-100');
            btn.querySelector('div.bg-brand-red').classList.add('opacity-0');
        });

        document.getElementById('doctorsGrid').innerHTML = '';
        
        // Clear Date/Time
        document.getElementById('appointmentDate').value = '';
        document.getElementById('timeSlots').innerHTML = '';
        document.getElementById('noSlotsMessage').classList.remove('hidden');

        // Reset Mode
        document.querySelectorAll('.mode-card').forEach(card => {
            card.classList.remove('border-brand-red', 'bg-brand-red/5', 'shadow-md');
            card.classList.add('border-gray-100');
        });
        document.getElementById('videoCallField').classList.add('hidden');
        document.getElementById('doctorPhoneField').classList.add('hidden');

        updateStepVisibility();
    }

    // Navigation Logic
    function updateStepVisibility() {
        // Hide all steps
        for(let i = 1; i <= totalSteps; i++) {
            document.getElementById(`step${i}`).classList.add('hidden');
        }
        
        // Show current step
        document.getElementById(`step${currentStep}`).classList.remove('hidden');
        
        // Update Header & Progress
        document.getElementById('currentStepNum').textContent = currentStep;
        document.getElementById('progressBar').style.width = `${(currentStep / totalSteps) * 100}%`;

        // Update Buttons
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');

        if (currentStep === 1) {
            prevBtn.classList.add('hidden');
        } else {
            prevBtn.classList.remove('hidden');
        }

        if (currentStep === totalSteps) {
            nextBtn.classList.add('hidden');
            submitBtn.classList.remove('hidden');
        } else {
            nextBtn.classList.remove('hidden');
            nextBtn.textContent = 'Proceed';
            submitBtn.classList.add('hidden');
        }

        validateStep();
    }

    function nextStep() {
        if (currentStep < totalSteps) {
            currentStep++;
            updateStepVisibility();
        }
    }

    function prevStep() {
        if (currentStep > 1) {
            currentStep--;
            updateStepVisibility();
        }
    }

    // Validation
    function validateStep() {
        let isValid = false;
        const nextBtn = document.getElementById('nextBtn');
        
        switch(currentStep) {
            case 1:
                isValid = !!document.getElementById('selectedSpecialty').value;
                break;
            case 2:
                isValid = !!document.getElementById('selectedDoctorId').value;
                break;
            case 3:
                isValid = !!document.getElementById('selectedTime').value && !!document.getElementById('appointmentDate').value;
                break;
            case 4:
                const mode = document.getElementById('selectedMode').value;
                if (!mode) break;
                
                if (mode === 'online') {
                    isValid = !!document.getElementById('videoCallLink').value;
                } else if (mode === 'in-person') { // Callback
                    isValid = !!document.getElementById('doctorPhone').value;
                }
                break;
        }

        nextBtn.disabled = !isValid;
        // Submit button validation is handled by form required attributes, but we can double check
        // if we were not using a form submit. Since we use form submit, it's safer.
    }

    // Step 1: Specialty Selection
    document.querySelectorAll('.problem-area-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Reset selection style
            document.querySelectorAll('.problem-area-btn').forEach(b => {
                b.classList.remove('border-brand-red', 'bg-white', 'shadow-md', 'selected');
                b.classList.add('border-transparent');
                b.querySelector('div.bg-brand-red').classList.remove('opacity-100');
                b.querySelector('div.bg-brand-red').classList.add('opacity-0');
            });

            // Apply selected style
            this.classList.add('border-brand-red', 'bg-white', 'shadow-md', 'selected');
            this.classList.remove('border-transparent');
            this.querySelector('div.bg-brand-red').classList.remove('opacity-0');
            this.querySelector('div.bg-brand-red').classList.add('opacity-100');

            // Set value
            const specialty = this.dataset.specialty;
            document.getElementById('selectedSpecialty').value = specialty;

            // Load doctors
            loadDoctorsBySpecialty(specialty);
            validateStep();
        });
    });

    // Step 2: Load Doctors
    async function loadDoctorsBySpecialty(specialty) {
        const container = document.getElementById('doctorsGrid');
        container.innerHTML = '<div class="col-span-full py-8 text-center"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-brand-red mx-auto"></div></div>';
        
        try {
            const response = await fetch('/project/controllers/patient/doc_appointments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_doctors_by_specialty', specialty: specialty })
            });

            const result = await response.json();
            container.innerHTML = '';

            if (result.success && result.doctors.length > 0) {
                document.getElementById('noDoctorsMessage').classList.add('hidden');
                result.doctors.forEach(doctor => {
                    const card = document.createElement('div');
                    card.className = 'doctor-card bg-white border-2 border-transparent rounded-2xl p-4 cursor-pointer hover:shadow-xl transition-all duration-300 hover:border-brand-red/50';
                    card.innerHTML = `
                        <div class="text-center">
                            <h4 class="font-bold text-gray-900 text-lg mb-1">${doctor.first_name} ${doctor.last_name}</h4>
                            <p class="text-sm text-brand-red font-medium mb-2">${doctor.specialization}</p>
                            <div class="bg-gray-50 rounded-lg p-2 mb-2">
                                <p class="text-xs text-gray-600 font-medium">Hospital</p>
                                <p class="text-sm text-gray-800 truncate">${doctor.hospital_name || 'General Hospital'}</p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-2">
                                <p class="text-xs text-gray-600 font-medium">Mode</p>
                                <p class="text-sm text-gray-800">Video Call, Call Back</p>
                            </div>
                        </div>
                    `;
                    card.addEventListener('click', () => selectDoctor(card, doctor.doctor_id));
                    container.appendChild(card);
                });
            } else {
                document.getElementById('noDoctorsMessage').classList.remove('hidden');
            }
        } catch (error) {
            console.error(error);
            container.innerHTML = '<p class="col-span-full text-center text-red-500">Error loading doctors</p>';
        }
    }

    function selectDoctor(card, id) {
        document.querySelectorAll('.doctor-card').forEach(c => {
            c.classList.remove('ring-2', 'ring-brand-red', 'ring-offset-2', 'bg-brand-red/5', 'border-brand-red');
            c.classList.add('border-transparent');
        });
        
        card.classList.remove('border-transparent');
        card.classList.add('ring-2', 'ring-brand-red', 'ring-offset-2', 'bg-brand-red/5', 'border-brand-red');
        
        document.getElementById('selectedDoctorId').value = id;
        validateStep();
    }

    // Step 3: Date & Time
    document.getElementById('appointmentDate').addEventListener('change', function() {
        const doctorId = document.getElementById('selectedDoctorId').value;
        const date = this.value;
        if (doctorId && date) loadAvailableTimeSlots(doctorId, date);
        validateStep();
    });

    async function loadAvailableTimeSlots(doctorId, date) {
        const container = document.getElementById('timeSlots');
        container.innerHTML = '<div class="col-span-full text-center py-4 text-gray-400">Loading availability...</div>';
        document.getElementById('noSlotsMessage').classList.add('hidden');

        try {
            const response = await fetch('/project/controllers/patient/doc_appointments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_available_time_slots', doctor_id: doctorId, appointment_date: date })
            });

            const result = await response.json();
            container.innerHTML = '';

            if (result.success && result.time_slots.length > 0) {
                result.time_slots.forEach(time => {
                    const displayTime = new Date(`2000-01-01T${time}`).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'time-slot-btn px-4 py-2 rounded-lg border border-gray-200 text-sm font-medium hover:border-brand-red hover:text-brand-red transition-all';
                    btn.textContent = displayTime;
                    btn.onclick = () => selectTime(btn, time);
                    container.appendChild(btn);
                });
            } else {
                container.innerHTML = '<p class="col-span-full text-center text-gray-500 py-4">No slots available for this date.</p>';
            }
        } catch (error) {
            console.error(error);
            container.innerHTML = '<p class="col-span-full text-center text-red-500">Error loading slots</p>';
        }
    }

    function selectTime(btn, time) {
        document.querySelectorAll('.time-slot-btn').forEach(b => {
            b.classList.remove('bg-brand-red', 'text-white', 'border-brand-red');
            b.classList.add('border-gray-200', 'text-gray-700');
        });
        
        btn.classList.remove('border-gray-200', 'text-gray-700');
        btn.classList.add('bg-brand-red', 'text-white', 'border-brand-red');
        
        document.getElementById('selectedTime').value = time;
        validateStep();
    }

    // Step 4: Mode
    document.querySelectorAll('.mode-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.mode-card').forEach(c => {
                c.classList.remove('border-brand-red', 'bg-brand-red/5', 'shadow-md');
                c.classList.add('border-gray-100');
            });
            
            this.classList.remove('border-gray-100');
            this.classList.add('border-brand-red', 'bg-brand-red/5', 'shadow-md');

            const mode = this.dataset.mode;
            document.getElementById('selectedMode').value = mode;

            // Toggle Fields
            if (mode === 'online') {
                document.getElementById('videoCallField').classList.remove('hidden');
                document.getElementById('doctorPhoneField').classList.add('hidden');
                document.getElementById('videoCallLink').required = true;
                document.getElementById('doctorPhone').required = false;
            } else {
                document.getElementById('videoCallField').classList.add('hidden');
                document.getElementById('doctorPhoneField').classList.remove('hidden');
                document.getElementById('videoCallLink').required = false;
                document.getElementById('doctorPhone').required = true;
            }
            validateStep();
        });
    });

    // Validate on Input (Step 4 fields)
    document.getElementById('videoCallLink').addEventListener('input', validateStep);
    document.getElementById('doctorPhone').addEventListener('input', validateStep);

    // ── Initial Load ──────────────────────────────────────────────────────────
    // Script is at bottom of <body>, so DOMContentLoaded has already fired.
    // Call directly instead of using addEventListener.
    (function initDashboard() {
        // Show a loading skeleton while data fetches
        const tbody = document.getElementById('appointmentsTableBody');
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="px-6 py-8 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-brand-red"></div>
                        <p class="text-sm text-gray-400">Loading appointments...</p>
                    </div>
                </td>
            </tr>`;
        loadAppointments();
    })();

    // ── Load Appointments List ────────────────────────────────────────────────
    async function loadAppointments() {
        try {
            const response = await fetch('/project/controllers/patient/doc_appointments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_appointments' })
            });
            const result = await response.json();
            if (result.success) {
                updateStatistics(result.statistics);
                updateAppointmentsTable(result.appointments);
            } else {
                const tbody = document.getElementById('appointmentsTableBody');
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Failed to load appointments. Please refresh the page.</td></tr>';
            }
        } catch (e) {
            console.error("Error loading appointments", e);
            const tbody = document.getElementById('appointmentsTableBody');
            tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Network error. Please refresh the page.</td></tr>';
        }
    }

    function updateStatistics(stats) {
        if(!stats) return;
        document.getElementById('upcomingAppointments').textContent = stats.upcoming || 0;
        document.getElementById('completedAppointments').textContent = stats.completed || 0;
        document.getElementById('cancelledAppointments').textContent = stats.cancelled || 0;
        document.getElementById('noShowAppointments').textContent = stats.no_show || 0;
    }

    function updateAppointmentsTable(appointments) {
        const tbody = document.getElementById('appointmentsTableBody');
        if (!appointments || appointments.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No appointments found</td></tr>';
            return;
        }

        tbody.innerHTML = appointments.map(appt => {
            const isScheduled = appt.status === 'scheduled';
            const rawTime = appt.appointment_time_raw || appt.appointment_time;
            // Escape data values for HTML attributes (single-quote safe)
            const esc = v => String(v || '').replace(/&/g,'&amp;').replace(/"/g,'&quot;');
            const actionBtns = isScheduled ? `
                <div class="flex gap-2">
                    <button
                        class="edit-appt-btn inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors"
                        data-appt-id="${appt.patient_appointment_id}"
                        data-date="${esc(appt.appointment_date)}"
                        data-time="${esc(rawTime)}"
                        data-mode="${esc(appt.mode)}"
                        data-video="${esc(appt.video_link)}"
                        data-callback="${esc(appt.callback_number)}"
                        title="Edit appointment">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                    </button>
                    <button
                        id="del-btn-${appt.patient_appointment_id}"
                        onclick="deleteAppointment(${appt.patient_appointment_id})"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-50 text-brand-red border border-red-200 text-xs font-semibold hover:bg-red-100 transition-colors"
                        title="Delete appointment">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                        Delete
                    </button>
                </div>` : `<span class="text-xs text-gray-400 italic">—</span>`;

            return `
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 text-sm font-medium text-gray-900">${appt.doctor_first_name} ${appt.doctor_last_name}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${new Date(appt.appointment_date + 'T00:00:00').toLocaleDateString()}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${appt.appointment_time}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${formatMode(appt.mode)}</td>
                <td class="px-6 py-4"><span class="px-2 py-1 text-xs font-semibold rounded-full ${getStatusClass(appt.status)}">${appt.status}</span></td>
                <td class="px-6 py-4">${actionBtns}</td>
            </tr>`;
        }).join('');
    }

    // Event delegation: handle edit button clicks using data-* attributes
    // (avoids HTML attribute quoting issues with JSON.stringify inside onclick="...")
    document.getElementById('appointmentsTableBody').addEventListener('click', function(e) {
        const btn = e.target.closest('.edit-appt-btn');
        if (!btn) return;
        openEditModal(
            btn.dataset.apptId,
            btn.dataset.date,
            btn.dataset.time,
            btn.dataset.mode,
            btn.dataset.video   || '',
            btn.dataset.callback || ''
        );
    });

    function getStatusClass(status) {
        switch (status) {
            case 'scheduled': return 'bg-green-100 text-green-800';
            case 'completed': return 'bg-blue-100 text-blue-800';
            case 'cancelled': return 'bg-red-100 text-red-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    }

    function formatMode(mode) {
        if (mode === 'online') return 'Video Call';
        if (mode === 'in-person') return 'Call Back';
        return mode; // fallback for any unexpected value
    }

    // ── Toast Notification ───────────────────────────────────────────────────
    function showToast(message, type = 'success') {
        const existing = document.getElementById('apptToast');
        if (existing) existing.remove();

        const colors = type === 'success'
            ? 'bg-green-600 text-white'
            : 'bg-red-600 text-white';
        const icon = type === 'success'
            ? '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>'
            : '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';

        const toast = document.createElement('div');
        toast.id = 'apptToast';
        toast.className = `fixed bottom-6 right-6 z-[9999] flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-2xl ${colors} text-sm font-semibold transition-all duration-300 opacity-0 translate-y-4`;
        toast.innerHTML = `${icon}<span>${message}</span>`;
        document.body.appendChild(toast);

        // Animate in
        requestAnimationFrame(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateY(0)';
        });

        // Auto-dismiss after 3.5 s
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(1rem)';
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    }

    // ── Submit New Appointment Form ──────────────────────────────────────────
    document.getElementById('newAppointmentForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const data = {
            action: 'create_appointment',
            doctor_id: document.getElementById('selectedDoctorId').value,
            appointment_date: document.getElementById('appointmentDate').value,
            appointment_time: document.getElementById('selectedTime').value,
            mode: document.getElementById('selectedMode').value,
            specialty: document.getElementById('selectedSpecialty').value,
            video_link: document.getElementById('videoCallLink').value,
            callback_number: document.getElementById('doctorPhone').value
        };

        try {
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Booking...';

            const response = await fetch('/project/controllers/patient/doc_appointments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            const result = await response.json();
            if (result.success) {
                closeNewAppointmentModal();
                await loadAppointments(); // await so table + stats refresh before toast
                showToast('Appointment booked successfully! Your appointment is now listed below.');
            } else {
                showToast(result.message || 'Failed to book appointment', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Network error occurred', 'error');
        } finally {
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Book Appointment';
        }
    });

    // ── Edit Appointment Modal ───────────────────────────────────────────────
    let editApptId = null;
    let editDoctorId = null;

    function openEditModal(apptId, date, time, mode, videoLink, callbackNumber) {
        editApptId = apptId;

        // Pre-fill date
        document.getElementById('editDate').value = date;

        // Pre-fill mode and toggle fields
        const editModeSelect = document.getElementById('editMode');
        editModeSelect.value = mode;
        toggleEditModeFields(mode);

        // Pre-fill link / phone
        document.getElementById('editVideoLink').value = videoLink || '';
        document.getElementById('editCallbackNumber').value = callbackNumber || '';

        // Store raw time for pre-selection after slots load
        document.getElementById('editSelectedTime').value = time;

        // Load time slots for the stored doctor
        // We need the doctor_id — grab it from the row's edit button data attribute via dataset or re-fetch via appointment_id
        loadEditTimeSlots(apptId, date, time);

        document.getElementById('editAppointmentModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editAppointmentModal').classList.add('hidden');
        editApptId = null;
    }

    function toggleEditModeFields(mode) {
        const videoField    = document.getElementById('editVideoCallField');
        const callbackField = document.getElementById('editCallbackField');
        if (mode === 'online') {
            videoField.classList.remove('hidden');
            callbackField.classList.add('hidden');
        } else {
            videoField.classList.add('hidden');
            callbackField.classList.remove('hidden');
        }
    }

    document.getElementById('editMode').addEventListener('change', function() {
        toggleEditModeFields(this.value);
    });

    async function loadEditTimeSlots(apptId, date, selectedTime) {
        const container = document.getElementById('editTimeSlots');
        container.innerHTML = '<p class="text-sm text-gray-400">Loading slots...</p>';

        // Fetch the appointment to get doctor_id
        try {
            const apptRes = await fetch('/project/controllers/patient/doc_appointments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_appointment_by_id', appointment_id: apptId })
            });
            const apptData = await apptRes.json();
            if (!apptData.success) {
                container.innerHTML = '<p class="text-sm text-red-500">Could not load appointment</p>';
                return;
            }
            editDoctorId = apptData.appointment.doctor_id;

            // Now load available slots
            const slotsRes = await fetch('/project/controllers/patient/doc_appointments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_available_time_slots', doctor_id: editDoctorId, appointment_date: date })
            });
            const slotsData = await slotsRes.json();
            container.innerHTML = '';

            // Always include the currently selected time (it's already "booked" by this appt)
            let slots = slotsData.success ? slotsData.time_slots : [];
            if (!slots.includes(selectedTime)) slots = [selectedTime, ...slots].sort();

            if (slots.length === 0) {
                container.innerHTML = '<p class="text-sm text-gray-500">No available slots for this date.</p>';
                return;
            }

            slots.forEach(t => {
                const display = new Date('2000-01-01T' + t).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'edit-time-slot-btn px-3 py-2 rounded-lg border text-xs font-medium transition-all ' +
                    (t === selectedTime ? 'bg-brand-red text-white border-brand-red' : 'border-gray-200 text-gray-700 hover:border-brand-red hover:text-brand-red');
                btn.textContent = display;
                btn.onclick = () => selectEditTime(btn, t);
                container.appendChild(btn);
            });
        } catch (err) {
            console.error(err);
            container.innerHTML = '<p class="text-sm text-red-500">Error loading slots</p>';
        }
    }

    function selectEditTime(btn, time) {
        document.querySelectorAll('.edit-time-slot-btn').forEach(b => {
            b.classList.remove('bg-brand-red', 'text-white', 'border-brand-red');
            b.classList.add('border-gray-200', 'text-gray-700');
        });
        btn.classList.remove('border-gray-200', 'text-gray-700');
        btn.classList.add('bg-brand-red', 'text-white', 'border-brand-red');
        document.getElementById('editSelectedTime').value = time;
    }

    document.getElementById('editDate').addEventListener('change', function() {
        const currentTime = document.getElementById('editSelectedTime').value;
        if (editApptId) loadEditTimeSlots(editApptId, this.value, currentTime);
    });

    document.getElementById('editAppointmentForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        if (!editApptId) return;

        const data = {
            action:           'update_appointment',
            appointment_id:   editApptId,
            appointment_date: document.getElementById('editDate').value,
            appointment_time: document.getElementById('editSelectedTime').value,
            mode:             document.getElementById('editMode').value,
            video_link:       document.getElementById('editVideoLink').value,
            callback_number:  document.getElementById('editCallbackNumber').value
        };

        const saveBtn = document.getElementById('editSaveBtn');
        saveBtn.disabled = true;
        saveBtn.textContent = 'Saving...';

        try {
            const response = await fetch('/project/controllers/patient/doc_appointments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.success) {
                closeEditModal();
                await loadAppointments(); // await so table + stats refresh before toast
                showToast('Appointment updated successfully!');
            } else {
                showToast(result.message || 'Failed to update appointment', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('Network error occurred', 'error');
        } finally {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Save Changes';
        }
    });

    // ── Delete Appointment ───────────────────────────────────────────────────
    let pendingDeleteId = null;

    function deleteAppointment(apptId) {
        pendingDeleteId = apptId;
        document.getElementById('deleteConfirmModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        pendingDeleteId = null;
        document.getElementById('deleteConfirmModal').classList.add('hidden');
    }

    document.getElementById('deleteConfirmYes').addEventListener('click', async function() {
        if (!pendingDeleteId) return;
        const apptId = pendingDeleteId;
        closeDeleteModal();

        this.disabled = true;
        try {
            const response = await fetch('/project/controllers/patient/doc_appointments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'delete_appointment', appointment_id: apptId })
            });
            const result = await response.json();
            if (result.success) {
                await loadAppointments();
                showToast('Appointment cancelled successfully.');
            } else {
                showToast(result.message || 'Failed to cancel appointment', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('Network error occurred', 'error');
        } finally {
            this.disabled = false;
        }
    });

    document.getElementById('deleteConfirmNo').addEventListener('click', closeDeleteModal);

    // Close on overlay click
    document.getElementById('newAppointmentModal').addEventListener('click', function(e) {
        if (e.target === this) closeNewAppointmentModal();
    });
    document.getElementById('editAppointmentModal').addEventListener('click', function(e) {
        if (e.target === this) closeEditModal();
    });
    document.getElementById('deleteConfirmModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

</script>


</body>
</html>