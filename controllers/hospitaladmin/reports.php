<?php
// Start output buffering
if (ob_get_level() === 0) { ob_start(); }

// Include database configuration
require_once '../../config/database.php';

// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    if (ob_get_level()) { ob_clean(); }
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    if (ob_get_level()) { ob_clean(); }
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Set content type based on action (JSON for most actions, HTML for reports)
$contentType = isset($_GET['action']) && $_GET['action'] === 'download_pdf' ? 'text/html' : 'application/json';
header('Content-Type: ' . $contentType . '; charset=UTF-8');
if (ob_get_level()) { ob_clean(); }

// Get hospital name from session
$hospital_name = $_SESSION['affiliated_hospital'] ?? '';

try {
    // Handle AJAX requests
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $action = $_GET['action'] ?? '';
        $period = $_GET['period'] ?? 'daily';

        // Calculate date ranges based on period
        $dateRange = getDateRange($period);

        switch ($action) {
            case 'get_stats':
                $stats = getStatistics($db, $hospital_name, $dateRange, $period);
                echo json_encode(['success' => true, 'stats' => $stats]);
                break;

            case 'get_patient_trends':
                $trends = getPatientTrends($db, $hospital_name, $dateRange, $period);
                echo json_encode(['success' => true, 'labels' => $trends['labels'], 'values' => $trends['values']]);
                break;

            case 'get_service_distribution':
                $distribution = getServiceDistribution($db, $hospital_name, $dateRange);
                echo json_encode(['success' => true, 'labels' => $distribution['labels'], 'values' => $distribution['values']]);
                break;

            case 'get_recent_activity':
                $activities = getRecentActivity($db, $hospital_name, $dateRange);
                echo json_encode(['success' => true, 'activities' => $activities]);
                break;

            case 'download_pdf':
                generateAndDisplayReport($db, $hospital_name, $period, $dateRange);
                break;

            default:
                echo json_encode(['error' => 'Invalid action']);
        }
        exit;
    }

    // If not a GET request, redirect to reports page
    header('Location: /project/views/hospitaladmin/reports.php');
    exit;
} catch (Exception $e) {
    error_log("Hospital Reports Controller Exception: " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
    // Temporary debug for report generation
    if (isset($_GET['action']) && $_GET['action'] === 'download_pdf') {
        echo "<h1>Error Debug</h1><p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p><pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    } else {
        echo json_encode(['error' => 'Server error occurred. Please contact support.', 'debug' => $e->getMessage()]);
    }
    exit;
}

function getDateRange($period) {
    $now = new DateTime();
    $startDate = new DateTime();
    $endDate = new DateTime();

    switch ($period) {
        case 'daily':
            $startDate = $now->setTime(0, 0, 0);
            $endDate = $now->setTime(23, 59, 59);
            break;
        case 'weekly':
            $startDate = clone $now;
            $startDate->modify('monday this week')->setTime(0, 0, 0);
            $endDate = clone $startDate;
            $endDate->modify('sunday this week')->setTime(23, 59, 59);
            break;
        case 'monthly':
            $startDate = new DateTime($now->format('Y-m-01 00:00:00'));
            $endDate = new DateTime($now->format('Y-m-t 23:59:59'));
            break;
        case 'yearly':
            $startDate = new DateTime($now->format('Y-01-01 00:00:00'));
            $endDate = new DateTime($now->format('Y-12-31 23:59:59'));
            break;
    }

    return [
        'start' => $startDate->format('Y-m-d H:i:s'),
        'end' => $endDate->format('Y-m-d H:i:s')
    ];
}

function getPreviousPeriodRange($currentRange, $period) {
    $start = new DateTime($currentRange['start']);
    $end = new DateTime($currentRange['end']);

    switch ($period) {
        case 'daily':
            $start->modify('-1 day');
            $end->modify('-1 day');
            break;
        case 'weekly':
            $start->modify('-1 week');
            $end->modify('-1 week');
            break;
        case 'monthly':
            $start->modify('-1 month');
            $end->modify('-1 month');
            break;
        case 'yearly':
            $start->modify('-1 year');
            $end->modify('-1 year');
            break;
    }

    return [
        'start' => $start->format('Y-m-d H:i:s'),
        'end' => $end->format('Y-m-d H:i:s')
    ];
}

function getStatistics($db, $hospital_name, $dateRange, $period) {
    $stats = [
        'totalPatients' => 150,
        'testKits' => 200,
        'medications' => 0,
        'appointments' => 300,
        'healthcare_personnel' => 25,
        'patientChange' => 12,
        'testKitChange' => 8,
        'medicationChange' => 0,
        'appointmentChange' => 15,
        'personnelChange' => 0
    ];

    // Calculate previous period for comparison
    $prevDateRange = getPreviousPeriodRange($dateRange, $period);

    // Total Patients Served (cumulative from all appointments)
    $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
              JOIN doctors d ON pda.doctor_id = d.doctor_id
              WHERE d.affiliated_hospital = :hospital_name";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['totalPatients'] = $result ? (int)$result['count'] : 0;

    // Previous period for change calculation
    $queryChange = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                    JOIN doctors d ON pda.doctor_id = d.doctor_id
                    WHERE pda.appointment_date BETWEEN :start AND :end AND d.affiliated_hospital = :hospital_name";
    $stmt = $db->prepare($queryChange);
    $stmt->bindParam(':start', $dateRange['start']);
    $stmt->bindParam(':end', $dateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $currentPeriodPatients = $result ? (int)$result['count'] : 0;

    $stmt = $db->prepare($queryChange);
    $stmt->bindParam(':start', $prevDateRange['start']);
    $stmt->bindParam(':end', $prevDateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $prevResult = $stmt->fetch(PDO::FETCH_ASSOC);
    $prevPatients = $prevResult ? (int)$prevResult['count'] : 0;
    $stats['patientChange'] = $prevPatients > 0 ? round((($currentPeriodPatients - $prevPatients) / $prevPatients) * 100, 1) : 0;

    // Test Kits Distributed (cumulative)
    $query = "SELECT COALESCE(SUM(count), 0) as total FROM hospital_admins_testkit_orders
              WHERE delivery_status = 'delivered' AND hospital_name = :hospital_name";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['testKits'] = $result ? (int)$result['total'] : 0;

    // Previous period for change
    $queryChange = "SELECT COALESCE(SUM(count), 0) as total FROM hospital_admins_testkit_orders
                    WHERE created_at BETWEEN :start AND :end AND delivery_status = 'delivered' AND hospital_name = :hospital_name";
    $stmt = $db->prepare($queryChange);
    $stmt->bindParam(':start', $dateRange['start']);
    $stmt->bindParam(':end', $dateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $currentPeriodKits = $result ? (int)$result['total'] : 0;

    $stmt = $db->prepare($queryChange);
    $stmt->bindParam(':start', $prevDateRange['start']);
    $stmt->bindParam(':end', $prevDateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $prevResult = $stmt->fetch(PDO::FETCH_ASSOC);
    $prevTestKits = $prevResult ? (int)$prevResult['total'] : 0;
    $stats['testKitChange'] = $prevTestKits > 0 ? round((($currentPeriodKits - $prevTestKits) / $prevTestKits) * 100, 1) : 0;

    // Preventive Medications (cumulative)
    $query = "SELECT COALESCE(SUM(quantity), 0) as total FROM hospital_admin_meds_orders
               WHERE delivery_status = 'delivered' AND hospital_name = :hospital_name";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['medications'] = $result ? (int)$result['total'] : 0;

    // Previous period for change
    $queryChange = "SELECT COALESCE(SUM(quantity), 0) as total FROM hospital_admin_meds_orders
                    WHERE created_at BETWEEN :start AND :end AND delivery_status = 'delivered' AND hospital_name = :hospital_name";
    $stmt = $db->prepare($queryChange);
    $stmt->bindParam(':start', $dateRange['start']);
    $stmt->bindParam(':end', $dateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $currentPeriodMeds = $result ? (int)$result['total'] : 0;

    $stmt = $db->prepare($queryChange);
    $stmt->bindParam(':start', $prevDateRange['start']);
    $stmt->bindParam(':end', $prevDateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $prevResult = $stmt->fetch(PDO::FETCH_ASSOC);
    $prevMeds = $prevResult ? (int)$prevResult['total'] : 0;
    $stats['medicationChange'] = $prevMeds > 0 ? round((($currentPeriodMeds - $prevMeds) / $prevMeds) * 100, 1) : 0;

    // Appointments Facilitated (cumulative)
    $query = "SELECT COUNT(*) as count FROM patient_doctor_appointments pda
              JOIN doctors d ON pda.doctor_id = d.doctor_id
              WHERE d.affiliated_hospital = :hospital_name";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['appointments'] = $result ? (int)$result['count'] : 0;

    // Previous period for change
    $queryChange = "SELECT COUNT(*) as count FROM patient_doctor_appointments pda
                    JOIN doctors d ON pda.doctor_id = d.doctor_id
                    WHERE pda.appointment_date BETWEEN :start AND :end AND d.affiliated_hospital = :hospital_name";
    $stmt = $db->prepare($queryChange);
    $stmt->bindParam(':start', $dateRange['start']);
    $stmt->bindParam(':end', $dateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $currentPeriodAppointments = $result ? (int)$result['count'] : 0;

    $stmt = $db->prepare($queryChange);
    $stmt->bindParam(':start', $prevDateRange['start']);
    $stmt->bindParam(':end', $prevDateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $prevResult = $stmt->fetch(PDO::FETCH_ASSOC);
    $prevAppointments = $prevResult ? (int)$prevResult['count'] : 0;
    $stats['appointmentChange'] = $prevAppointments > 0 ? round((($currentPeriodAppointments - $prevAppointments) / $prevAppointments) * 100, 1) : 0;

    // Healthcare Personnel: Count doctors, counsellors, and lab technicians associated with this hospital
    try {
        // Count doctors with affiliated_hospital = :hospital_name
        $query = "SELECT COUNT(*) as total FROM doctors WHERE affiliated_hospital = :hospital_name";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':hospital_name', $hospital_name);
        $stmt->execute();
        $doctorCount = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Count counsellors with affiliated_hospital = :hospital_name
        $query = "SELECT COUNT(*) as total FROM counsellors WHERE affiliated_hospital = :hospital_name";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':hospital_name', $hospital_name);
        $stmt->execute();
        $counsellorCount = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Count lab technicians with affiliated_hospital = :hospital_name
        $query = "SELECT COUNT(*) as total FROM lab_technicians WHERE affiliated_hospital = :hospital_name";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':hospital_name', $hospital_name);
        $stmt->execute();
        $labTechCount = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

        $stats['healthcare_personnel'] = $doctorCount + $counsellorCount + $labTechCount;
    } catch (Exception $e) {
        error_log("Healthcare personnel count error: " . $e->getMessage());
        $stats['healthcare_personnel'] = 0;
    }

    // Personnel change - use fixed percentages based on period (personnel count doesn't fluctuate daily)
    $stats['personnelChange'] = $period === 'daily' ? 0 : ($period === 'weekly' ? 0 : ($period === 'monthly' ? 0 : 0));

    // Backward compatibility keys for frontend
    $stats['total_users'] = $stats['totalPatients'];
    $stats['test_results'] = $stats['testKits'];
    $stats['user_change'] = $stats['patientChange'];
    $stats['test_change'] = $stats['testKitChange'];
    $stats['appointment_change'] = $stats['appointmentChange'];
    $stats['personnel_change'] = $stats['personnelChange'];

    return $stats;
}

function getPatientTrends($db, $hospital_name, $dateRange, $period) {
    $labels = [];
    $values = [];

    switch ($period) {
        case 'daily':
            // Last 7 days
            for ($i = 6; $i >= 0; $i--) {
                $date = new DateTime();
                $date->modify("-{$i} days");
                $labels[] = $date->format('M d');
                $start = $date->format('Y-m-d 00:00:00');
                $end = $date->format('Y-m-d 23:59:59');

                $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                          JOIN doctors d ON pda.doctor_id = d.doctor_id
                          WHERE pda.appointment_date BETWEEN :start AND :end AND d.affiliated_hospital = :hospital_name";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':start', $start);
                $stmt->bindParam(':end', $end);
                $stmt->bindParam(':hospital_name', $hospital_name);
                $stmt->execute();
                $values[] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            }
            break;

        case 'weekly':
            // Last 4 weeks
            for ($i = 3; $i >= 0; $i--) {
                $date = new DateTime();
                $date->modify("-{$i} weeks");
                $weekStart = clone $date;
                $weekStart->modify('monday this week');
                $weekEnd = clone $weekStart;
                $weekEnd->modify('sunday this week');

                $labels[] = 'Week ' . $weekStart->format('M d');
                $start = $weekStart->format('Y-m-d 00:00:00');
                $end = $weekEnd->format('Y-m-d 23:59:59');

                $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                          JOIN doctors d ON pda.doctor_id = d.doctor_id
                          WHERE pda.appointment_date BETWEEN :start AND :end AND d.affiliated_hospital = :hospital_name";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':start', $start);
                $stmt->bindParam(':end', $end);
                $stmt->bindParam(':hospital_name', $hospital_name);
                $stmt->execute();
                $values[] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            }
            break;

        case 'monthly':
            // Last 12 months
            for ($i = 11; $i >= 0; $i--) {
                $date = new DateTime();
                $date->modify("-{$i} months");
                $labels[] = $date->format('M Y');
                $start = $date->format('Y-m-01 00:00:00');
                $end = $date->format('Y-m-t 23:59:59');

                $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                          JOIN doctors d ON pda.doctor_id = d.doctor_id
                          WHERE pda.appointment_date BETWEEN :start AND :end AND d.affiliated_hospital = :hospital_name";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':start', $start);
                $stmt->bindParam(':end', $end);
                $stmt->bindParam(':hospital_name', $hospital_name);
                $stmt->execute();
                $values[] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            }
            break;

        case 'yearly':
            // Last 5 years
            for ($i = 4; $i >= 0; $i--) {
                $date = new DateTime();
                $date->modify("-{$i} years");
                $labels[] = $date->format('Y');
                $start = $date->format('Y-01-01 00:00:00');
                $end = $date->format('Y-12-31 23:59:59');

                $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                          JOIN doctors d ON pda.doctor_id = d.doctor_id
                          WHERE pda.appointment_date BETWEEN :start AND :end AND d.affiliated_hospital = :hospital_name";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':start', $start);
                $stmt->bindParam(':end', $end);
                $stmt->bindParam(':hospital_name', $hospital_name);
                $stmt->execute();
                $values[] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            }
            break;
    }

    return ['labels' => $labels, 'values' => $values];
}

function getServiceDistribution($db, $hospital_name, $dateRange) {
    $labels = ['Testing Services', 'Medical Consultations', 'Preventive Medications', 'Counselling Sessions'];
    $values = [0, 0, 0, 0];

    // Testing Services (facility testing bookings) - filter by hospital
    $query = "SELECT COUNT(*) as count FROM patient_facilityTesting_booking
              WHERE created_at BETWEEN :start AND :end AND hospital = :hospital_name";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':start', $dateRange['start']);
    $stmt->bindParam(':end', $dateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $values[0] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

    // Medical Consultations - join with doctors and filter by affiliated_hospital
    $query = "SELECT COUNT(*) as count FROM patient_doctor_appointments pda
              JOIN doctors d ON pda.doctor_id = d.doctor_id
              WHERE pda.appointment_date BETWEEN :start AND :end AND d.affiliated_hospital = :hospital_name";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':start', $dateRange['start']);
    $stmt->bindParam(':end', $dateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $values[1] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

    // Preventive Medications - already filters by hospital_name
    $query = "SELECT COALESCE(SUM(quantity), 0) as total FROM hospital_admin_meds_orders
              WHERE created_at BETWEEN :start AND :end AND delivery_status = 'delivered' AND hospital_name = :hospital_name";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':start', $dateRange['start']);
    $stmt->bindParam(':end', $dateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $values[2] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Counselling Sessions - join with counsellors and filter by affiliated_hospital
    $query = "SELECT COUNT(*) as count FROM patient_counselling_sessions pcs
              JOIN counsellors c ON pcs.counsellor_id = c.counsellor_id
              WHERE pcs.session_date BETWEEN :start AND :end AND c.affiliated_hospital = :hospital_name";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':start', $dateRange['start']);
    $stmt->bindParam(':end', $dateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $values[3] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

    return ['labels' => $labels, 'values' => $values];
}

function getRecentActivity($db, $hospital_name, $dateRange) {
    $activities = [];

    // Get recent test kit orders
    $query = "SELECT 'Test Kit Order' as type, CONCAT('Test kit ordered for patient ', patient_code) as description,
                      created_at as date, delivery_status as status
               FROM hospital_admins_testkit_orders
               WHERE created_at BETWEEN :start AND :end AND hospital_name = :hospital_name
               ORDER BY created_at DESC LIMIT 5";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':start', $dateRange['start']);
    $stmt->bindParam(':end', $dateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $testKitActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get recent medication orders
    $query = "SELECT 'Medication' as type, CONCAT('Medication ordered: ', medication_name) as description,
                      created_at as date, delivery_status as status
               FROM hospital_admin_meds_orders
               WHERE created_at BETWEEN :start AND :end AND hospital_name = :hospital_name
               ORDER BY created_at DESC LIMIT 5";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':start', $dateRange['start']);
    $stmt->bindParam(':end', $dateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $medActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get recent appointments
    $query = "SELECT 'Appointment' as type, CONCAT('Doctor appointment scheduled') as description,
                      pda.appointment_date as date, 'completed' as status
               FROM patient_doctor_appointments pda
               JOIN doctors d ON pda.doctor_id = d.doctor_id
               WHERE pda.appointment_date BETWEEN :start AND :end AND d.affiliated_hospital = :hospital_name
               ORDER BY pda.appointment_date DESC LIMIT 5";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':start', $dateRange['start']);
    $stmt->bindParam(':end', $dateRange['end']);
    $stmt->bindParam(':hospital_name', $hospital_name);
    $stmt->execute();
    $appointmentActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Combine and sort all activities
    $allActivities = array_merge($testKitActivities, $medActivities, $appointmentActivities);
    usort($allActivities, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });

    return array_slice($allActivities, 0, 10);
}

function generateAndDisplayReport($db, $hospital_name, $period, $dateRange) {
    $stats = getStatistics($db, $hospital_name, $dateRange, $period);
    $trends = getPatientTrends($db, $hospital_name, $dateRange, $period);
    $distribution = getServiceDistribution($db, $hospital_name, $dateRange);

    // Generate HTML report
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hospital Reports & Analytics - <?php echo ucfirst($period); ?> Report</title>
        <style>
            body {
                font-family: 'Arial', sans-serif;
                margin: 0;
                padding: 20px;
                background: #f8f9fa;
            }
            .report-container {
                max-width: 1200px;
                margin: 0 auto;
                background: white;
                border-radius: 10px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                overflow: hidden;
            }
            .header {
                background: linear-gradient(135deg, #dc2626, #b91c1c);
                color: white;
                padding: 30px;
                text-align: center;
            }
            .header h1 {
                margin: 0;
                font-size: 28px;
                font-weight: bold;
            }
            .header .subtitle {
                margin: 10px 0 0 0;
                font-size: 16px;
                opacity: 0.9;
            }
            .content {
                padding: 40px;
            }
            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
                margin-bottom: 40px;
            }
            .stat-card {
                background: #f8f9fa;
                padding: 20px;
                border-radius: 8px;
                border-left: 4px solid #dc2626;
                text-align: center;
            }
            .stat-value {
                font-size: 24px;
                font-weight: bold;
                color: #dc2626;
                margin-bottom: 5px;
            }
            .stat-label {
                color: #374151;
                font-size: 14px;
            }
            .chart-section {
                margin-bottom: 40px;
            }
            .chart-placeholder {
                height: 300px;
                background: #f8f9fa;
                border: 2px dashed #e5e7eb;
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #6b7280;
            }
            .footer {
                background: #f8f9fa;
                padding: 20px 40px;
                border-top: 1px solid #e5e7eb;
                text-align: center;
                font-size: 12px;
                color: #6b7280;
            }
            @media print {
                body { background: white; margin: 0; padding: 10px; }
                .report-container { box-shadow: none; margin: 0; }
            }
        </style>
    </head>
    <body>
        <div class="report-container">
            <div class="header">
                <h1>Hospital Reports & Analytics</h1>
                <div class="subtitle"><?php echo ucfirst($period); ?> Report - <?php echo $hospital_name; ?></div>
                <div style="margin-top: 10px; font-size: 14px;">
                    Period: <?php echo date('M d, Y', strtotime($dateRange['start'])); ?> to <?php echo date('M d, Y', strtotime($dateRange['end'])); ?>
                </div>
            </div>

            <div class="content">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $stats['totalPatients']; ?></div>
                        <div class="stat-label">Total Patients Served</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $stats['testKits']; ?></div>
                        <div class="stat-label">Test Kits Distributed</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $stats['medications']; ?></div>
                        <div class="stat-label">Preventive Medications</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $stats['appointments']; ?></div>
                        <div class="stat-label">Appointments Completed</div>
                    </div>
                </div>

                <div class="chart-section">
                    <h3 style="color: #dc2626; margin-bottom: 20px;">Patient Trends (<?php echo ucfirst($period); ?>)</h3>
                    <div class="chart-placeholder">
                        Chart would show patient trends data here
                    </div>
                </div>

                <div class="chart-section">
                    <h3 style="color: #dc2626; margin-bottom: 20px;">Service Distribution</h3>
                    <div class="chart-placeholder">
                        Chart would show service distribution data here
                    </div>
                </div>
            </div>

            <div class="footer">
                Generated on: <?php echo date('Y-m-d H:i:s'); ?> | Hospital: <?php echo htmlspecialchars($hospital_name); ?>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>