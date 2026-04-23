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
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Set content type based on action (JSON for most actions, HTML for reports)
$contentType = isset($_GET['action']) && $_GET['action'] === 'download_pdf' ? 'text/html' : 'application/json';
header('Content-Type: ' . $contentType . '; charset=UTF-8');
if (ob_get_level()) { ob_clean(); }

try {
    // Get NGO ID from session (like chart_data.php)
    $ngoId = $_SESSION['ngoadmin_id'] ?? null;
    if (!$ngoId) {
        throw new Exception('NGO ID not found in session');
    }

    // Get NGO name from ngo_admins table
    $ngoNameQuery = "SELECT ngo_name FROM ngo_admins WHERE admin_id = :ngo_id";
    $ngoNameStmt = $db->prepare($ngoNameQuery);
    $ngoNameStmt->execute(['ngo_id' => $ngoId]);
    $ngo_name = $ngoNameStmt->fetchColumn();
    if (!$ngo_name) {
        throw new Exception('NGO name not found for admin ID: ' . $ngoId);
    }

    // Handle AJAX requests
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $action = $_GET['action'] ?? '';
        $period = $_GET['period'] ?? 'daily';

        // Calculate date ranges based on period
        $dateRange = getDateRange($period);

        switch ($action) {
            case 'get_stats':
                $stats = getStatistics($db, $ngo_name, $dateRange, $period);
                echo json_encode(['success' => true, 'stats' => $stats]);
                break;

            case 'get_user_trends':
                $trends = getUserTrends($db, $ngo_name, $dateRange, $period);
                echo json_encode(['success' => true, 'labels' => $trends['labels'], 'values' => $trends['values']]);
                break;

            case 'get_system_distribution':
                $distribution = getSystemDistribution($db, $ngo_name, $dateRange);
                echo json_encode(['success' => true, 'labels' => $distribution['labels'], 'values' => $distribution['values']]);
                break;

            case 'get_recent_activity':
                $activities = getRecentActivity($db, $ngo_name, $dateRange);
                echo json_encode(['success' => true, 'activities' => $activities]);
                break;

            case 'download_pdf':
                generateAndDisplayReport($db, $ngo_name, $period, $dateRange);
                break;

            default:
                echo json_encode(['error' => 'Invalid action']);
        }
        exit;
    }

    // If not a GET request, redirect to reports page
    header('Location: /project/views/ngoadmin/reports.php');
    exit;
} catch (Exception $e) {
    error_log("NGO Reports Controller Exception: " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
    // Temporary debug for report generation
    if (isset($_GET['action']) && $_GET['action'] === 'download_pdf') {
        echo "<h1>Error Debug</h1><p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p><pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    } else {
        echo json_encode(['success' => false, 'message' => 'Server error occurred. Please contact support.', 'debug' => $e->getMessage()]);
    }
    exit;
}

function getDateRange($period) {
    $now = new DateTime();
    $startDate = new DateTime();
    $endDate = new DateTime();

    switch ($period) {
        case 'daily':
            $startDate = clone $now;
            $startDate->setTime(0, 0, 0);
            $endDate = clone $now;
            $endDate->setTime(23, 59, 59);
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

function getStatistics($db, $ngo_name, $dateRange, $period) {
    $stats = [
        'totalPatients' => 0,
        'testKits' => 0,
        'medications' => 0,
        'appointments' => 0,
        'healthcare_personnel' => 0,
        'patientChange' => 0,
        'testKitChange' => 0,
        'medicationChange' => 0,
        'appointmentChange' => 0,
        'personnelChange' => 0
    ];

    // Calculate previous period for comparison
    $prevDateRange = getPreviousPeriodRange($dateRange, $period);

    // Total Patients Served (cumulative from all appointments)
    $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
              JOIN doctors d ON pda.doctor_id = d.doctor_id
              WHERE d.workplace = :ngo_name";

    $stmt = $db->prepare($query);
    $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['totalPatients'] = $result ? (int)$result['count'] : 0;

    // Previous period for change calculation
    $queryChange = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                    JOIN doctors d ON pda.doctor_id = d.doctor_id
                    WHERE pda.appointment_date BETWEEN :start AND :end AND d.workplace = :ngo_name";
    $stmt = $db->prepare($queryChange);
    $stmt->bindValue(':start', $dateRange['start']);
    $stmt->bindValue(':end', $dateRange['end']);
    $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $currentPeriodPatients = $result ? (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'] : 0;

    $stmt = $db->prepare($queryChange);
    $stmt->bindValue(':start', $prevDateRange['start']);
    $stmt->bindValue(':end', $prevDateRange['end']);
    $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $prevResult = $stmt->fetch(PDO::FETCH_ASSOC);
    $prevPatients = $prevResult ? (int)$prevResult['count'] : 0;
    $stats['patientChange'] = $prevPatients > 0 ? round((($currentPeriodPatients - $prevPatients) / $prevPatients) * 100, 1) : 0;

    // Test Kits Distributed (cumulative)
    $query = "SELECT COALESCE(SUM(count), 0) as total FROM ngo_admins_testkit_orders";
    if ($ngo_name) {
        $query .= " WHERE hospital_name = :ngo_name";
    }
    $stmt = $db->prepare($query);
    if ($ngo_name) $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['testKits'] = $result ? (int)$result['total'] : 0;

    // Previous period for change
    $queryChange = "SELECT COALESCE(SUM(count), 0) as total FROM ngo_admins_testkit_orders
                    WHERE created_at BETWEEN :start AND :end";
    if ($ngo_name) {
        $queryChange .= " AND hospital_name = :ngo_name";
    }
    $stmt = $db->prepare($queryChange);
    $stmt->bindValue(':start', $dateRange['start']);
    $stmt->bindValue(':end', $dateRange['end']);
    if ($ngo_name) $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $currentPeriodKits = $result ? (int)$result['total'] : 0;

    $stmt = $db->prepare($queryChange);
    $stmt->bindValue(':start', $prevDateRange['start']);
    $stmt->bindValue(':end', $prevDateRange['end']);
    if ($ngo_name) $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $prevResult = $stmt->fetch(PDO::FETCH_ASSOC);
    $prevTestKits = $prevResult ? (int)$prevResult['total'] : 0;
    $stats['testKitChange'] = $prevTestKits > 0 ? round((($currentPeriodKits - $prevTestKits) / $prevTestKits) * 100, 1) : 0;

    // Preventive Medications (cumulative)
    $query = "SELECT COALESCE(SUM(quantity), 0) as total FROM ngo_admin_meds_orders";
    if ($ngo_name) {
        $query .= " WHERE hospital_name = :ngo_name";
    }
    $stmt = $db->prepare($query);
    if ($ngo_name) $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['medications'] = $result ? (int)$result['total'] : 0;

    // Previous period for change
    $queryChange = "SELECT COALESCE(SUM(quantity), 0) as total FROM ngo_admin_meds_orders
                    WHERE created_at BETWEEN :start AND :end";
    if ($ngo_name) {
        $queryChange .= " AND hospital_name = :ngo_name";
    }
    $stmt = $db->prepare($queryChange);
    $stmt->bindValue(':start', $dateRange['start']);
    $stmt->bindValue(':end', $dateRange['end']);
    if ($ngo_name) $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $currentPeriodMeds = $result ? (int)$result['total'] : 0;

    $stmt = $db->prepare($queryChange);
    $stmt->bindValue(':start', $prevDateRange['start']);
    $stmt->bindValue(':end', $prevDateRange['end']);
    if ($ngo_name) $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $prevResult = $stmt->fetch(PDO::FETCH_ASSOC);
    $prevMeds = $prevResult ? (int)$prevResult['total'] : 0;
    $stats['medicationChange'] = $prevMeds > 0 ? round((($currentPeriodMeds - $prevMeds) / $prevMeds) * 100, 1) : 0;

    // Appointments Facilitated (cumulative)
    $query = "SELECT COUNT(*) as count FROM patient_doctor_appointments pda
              JOIN doctors d ON pda.doctor_id = d.doctor_id
              WHERE d.workplace = :ngo_name";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['appointments'] = $result ? (int)$result['count'] : 0;

    // Previous period for change
    $queryChange = "SELECT COUNT(*) as count FROM patient_doctor_appointments pda
                    JOIN doctors d ON pda.doctor_id = d.doctor_id
                    WHERE pda.appointment_date BETWEEN :start AND :end AND d.workplace = :ngo_name";
    $stmt = $db->prepare($queryChange);
    $stmt->bindValue(':start', $dateRange['start']);
    $stmt->bindValue(':end', $dateRange['end']);
    $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $currentPeriodAppointments = $result ? (int)$result['count'] : 0;

    $stmt = $db->prepare($queryChange);
    $stmt->bindValue(':start', $prevDateRange['start']);
    $stmt->bindValue(':end', $prevDateRange['end']);
    $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $prevResult = $stmt->fetch(PDO::FETCH_ASSOC);
    $prevAppointments = $prevResult ? (int)$prevResult['count'] : 0;
    $stats['appointmentChange'] = $prevAppointments > 0 ? round((($currentPeriodAppointments - $prevAppointments) / $prevAppointments) * 100, 1) : 0;

    // Healthcare Personnel: Count doctors, counsellors, and lab technicians associated with this NGO
    try {
        // Count doctors with workplace = :ngo_name
        $query = "SELECT COUNT(*) as total FROM doctors WHERE workplace = :ngo_name";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':ngo_name', $ngo_name);
        $stmt->execute();
        $doctorCount = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Count counsellors with workplace = :ngo_name
        $query = "SELECT COUNT(*) as total FROM counsellors WHERE workplace = :ngo_name";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':ngo_name', $ngo_name);
        $stmt->execute();
        $counsellorCount = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Count lab technicians with workplace = :ngo_name
        $query = "SELECT COUNT(*) as total FROM lab_technicians WHERE workplace = :ngo_name";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':ngo_name', $ngo_name);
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

function getUserTrends($db, $ngo_name, $dateRange, $period) {
    $labels = [];
    $userData = [];
    $testData = [];
    $appointmentData = [];
    $currentDate = new DateTime();

    try {
        switch ($period) {
            case 'daily':
                // Last 7 days
                for ($i = 6; $i >= 0; $i--) {
                    $date = clone $currentDate;
                    $date->modify("-{$i} days");
                    $labels[] = $date->format('M d');

                    $start = $date->format('Y-m-d 00:00:00');
                    $end = $date->format('Y-m-d 23:59:59');

                    // Test kits delivered for this day
                    try {
                        $query = "SELECT COALESCE(SUM(count), 0) as total FROM ngo_admins_testkit_orders
                                  WHERE created_at BETWEEN :start AND :end AND delivery_status = 'delivered'
                                  AND hospital_name = :ngo_name";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':start', $start);
                        $stmt->bindValue(':end', $end);
                        $stmt->bindValue(':ngo_name', $ngo_name);
                        $stmt->execute();
                        $testData[] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
                    } catch (Exception $e) {
                        $testData[] = 0;
                    }

                    // Appointments for this day (completed)
                    try {
                        $query = "SELECT COUNT(*) as appointments FROM patient_doctor_appointments pda
                                  JOIN doctors d ON pda.doctor_id = d.doctor_id
                                  WHERE pda.appointment_date = :date AND pda.status = 'completed' AND d.workplace = :ngo_name";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':date', $date->format('Y-m-d'));
                        $stmt->bindValue(':ngo_name', $ngo_name);
                        $stmt->execute();
                        $appointmentData[] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['appointments'];
                    } catch (Exception $e) {
                        $appointmentData[] = 0;
                    }

                    // Users (patients served) - distinct patients for this day
                    try {
                        $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                                  JOIN doctors d ON pda.doctor_id = d.doctor_id
                                  WHERE pda.appointment_date = :date AND d.workplace = :ngo_name";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':date', $date->format('Y-m-d'));
                        $stmt->bindValue(':ngo_name', $ngo_name);
                        $stmt->execute();
                        $userData[] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];
                    } catch (Exception $e) {
                        $userData[] = 0;
                    }
                }
                break;

            case 'weekly':
                // Last 4 weeks
                $labels = ['4 weeks ago', '3 weeks ago', '2 weeks ago', 'Last week'];
                for ($i = 3; $i >= 0; $i--) {
                    $weekStart = clone $currentDate;
                    $weekStart->modify("-{$i} weeks")->modify('monday this week');
                    $weekEnd = clone $weekStart;
                    $weekEnd->modify('sunday this week');

                    $startStr = $weekStart->format('Y-m-d 00:00:00');
                    $endStr = $weekEnd->format('Y-m-d 23:59:59');

                    // Test kits delivered this week
                    try {
                        $query = "SELECT COALESCE(SUM(count), 0) as total FROM ngo_admins_testkit_orders
                                  WHERE created_at BETWEEN :start AND :end AND delivery_status = 'delivered'
                                  AND hospital_name = :ngo_name";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':start', $startStr);
                        $stmt->bindValue(':end', $endStr);
                        $stmt->bindValue(':ngo_name', $ngo_name);
                        $stmt->execute();
                        $testData[] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
                    } catch (Exception $e) {
                        $testData[] = 0;
                    }

                    // Appointments this week (completed)
                    try {
                        $query = "SELECT COUNT(*) as appointments FROM patient_doctor_appointments pda
                                  JOIN doctors d ON pda.doctor_id = d.doctor_id
                                  WHERE pda.appointment_date BETWEEN :start AND :end AND pda.status = 'completed' AND d.workplace = :ngo_name";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':start', $weekStart->format('Y-m-d'));
                        $stmt->bindValue(':end', $weekEnd->format('Y-m-d'));
                        $stmt->bindValue(':ngo_name', $ngo_name);
                        $stmt->execute();
                        $appointmentData[] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['appointments'];
                    } catch (Exception $e) {
                        $appointmentData[] = 0;
                    }

                    // Patients served this week
                    try {
                        $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                                  JOIN doctors d ON pda.doctor_id = d.doctor_id
                                  WHERE pda.appointment_date BETWEEN :start AND :end AND d.workplace = :ngo_name";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':start', $startStr);
                        $stmt->bindValue(':end', $endStr);
                        $stmt->bindValue(':ngo_name', $ngo_name);
                        $stmt->execute();
                        $userData[] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];
                    } catch (Exception $e) {
                        $userData[] = 0;
                    }
                }
                break;

            case 'monthly':
                // Last 12 months
                for ($i = 11; $i >= 0; $i--) {
                    $date = clone $currentDate;
                    $date->modify("-{$i} months");
                    $labels[] = $date->format('M Y');

                    $start = $date->format('Y-m-01 00:00:00');
                    $end = $date->format('Y-m-t 23:59:59');

                    // Test kits delivered this month
                    try {
                        $query = "SELECT COALESCE(SUM(count), 0) as total FROM ngo_admins_testkit_orders
                                  WHERE created_at BETWEEN :start AND :end AND delivery_status = 'delivered'
                                  AND hospital_name = :ngo_name";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':start', $start);
                        $stmt->bindValue(':end', $end);
                        $stmt->bindValue(':ngo_name', $ngo_name);
                        $stmt->execute();
                        $testData[] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
                    } catch (Exception $e) {
                        $testData[] = 0;
                    }

                    // Appointments this month (completed)
                    try {
                        $query = "SELECT COUNT(*) as appointments FROM patient_doctor_appointments pda
                                  JOIN doctors d ON pda.doctor_id = d.doctor_id
                                  WHERE pda.appointment_date BETWEEN :start AND :end AND pda.status = 'completed' AND d.workplace = :ngo_name";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':start', $start);
                        $stmt->bindValue(':end', $end);
                        $stmt->bindValue(':ngo_name', $ngo_name);
                        $stmt->execute();
                        $appointmentData[] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['appointments'];
                    } catch (Exception $e) {
                        $appointmentData[] = 0;
                    }

                    // Patients served this month
                    try {
                        $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                                  JOIN doctors d ON pda.doctor_id = d.doctor_id
                                  WHERE pda.appointment_date BETWEEN :start AND :end AND d.workplace = :ngo_name";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':start', $start);
                        $stmt->bindValue(':end', $end);
                        $stmt->bindValue(':ngo_name', $ngo_name);
                        $stmt->execute();
                        $userData[] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];
                    } catch (Exception $e) {
                        $userData[] = 0;
                    }
                }
                break;

            case 'yearly':
                // Last 5 years
                for ($i = 4; $i >= 0; $i--) {
                    $year = $currentDate->format('Y') - $i;
                    $labels[] = $year;

                    $start = "{$year}-01-01 00:00:00";
                    $end = "{$year}-12-31 23:59:59";

                    // Test kits delivered this year
                    try {
                        $query = "SELECT COALESCE(SUM(count), 0) as total FROM ngo_admins_testkit_orders
                                  WHERE created_at BETWEEN :start AND :end AND delivery_status = 'delivered'
                                  AND hospital_name = :ngo_name";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':start', $start);
                        $stmt->bindValue(':end', $end);
                        $stmt->bindValue(':ngo_name', $ngo_name);
                        $stmt->execute();
                        $testData[] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
                    } catch (Exception $e) {
                        $testData[] = 0;
                    }

                    // Appointments this year (completed)
                    try {
                        $query = "SELECT COUNT(*) as appointments FROM patient_doctor_appointments pda
                                  JOIN doctors d ON pda.doctor_id = d.doctor_id
                                  WHERE pda.appointment_date BETWEEN :start AND :end AND pda.status = 'completed' AND d.workplace = :ngo_name";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':start', $start);
                        $stmt->bindValue(':end', $end);
                        $stmt->bindValue(':ngo_name', $ngo_name);
                        $stmt->execute();
                        $appointmentData[] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['appointments'];
                    } catch (Exception $e) {
                        $appointmentData[] = 0;
                    }

                    // Patients served this year
                    try {
                        $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                                  JOIN doctors d ON pda.doctor_id = d.doctor_id
                                  WHERE pda.appointment_date BETWEEN :start AND :end AND d.workplace = :ngo_name";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':start', $start);
                        $stmt->bindValue(':end', $end);
                        $stmt->bindValue(':ngo_name', $ngo_name);
                        $stmt->execute();
                        $userData[] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];
                    } catch (Exception $e) {
                        $userData[] = 0;
                    }
                }
                break;
        }

        return [
            'labels' => $labels,
            'values' => [
                'users' => $userData,
                'tests' => $testData,
                'appointments' => $appointmentData
            ]
        ];
    } catch (Exception $e) {
        error_log("getUserTrends error: " . $e->getMessage());
        // Return fallback data
        return [
            'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            'values' => [
                'users' => [0, 0, 0, 0, 0, 0, 0],
                'tests' => [0, 0, 0, 0, 0, 0, 0],
                'appointments' => [0, 0, 0, 0, 0, 0, 0]
            ]
        ];
    }
}

function getSystemDistribution($db, $ngo_name, $dateRange) {
    try {
        // Labels matching system admin: Test Results, Appointments, Events? But for NGO, maybe different.
        // System admin uses: ['Test Results', 'Appointments', 'Events']
        // For NGO, we can use: Test Kits, Medications, Appointments (or keep same as system admin?)
        // The chart in system admin shows distribution of activities. For NGO, let's use:
        // Test Kits Distributed, Medications Delivered, Appointments Completed
        $labels = ['Test Kits', 'Medications', 'Appointments'];

        // Test Kits
        $query = "SELECT COALESCE(SUM(count), 0) as total FROM ngo_admins_testkit_orders
                  WHERE created_at BETWEEN :start AND :end AND delivery_status = 'delivered'
                  AND hospital_name = :ngo_name";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':start', $dateRange['start']);
        $stmt->bindValue(':end', $dateRange['end']);
        $stmt->bindValue(':ngo_name', $ngo_name);
        $stmt->execute();
        $tests = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Medications
        $query = "SELECT COALESCE(SUM(quantity), 0) as total FROM ngo_admin_meds_orders
                  WHERE created_at BETWEEN :start AND :end AND delivery_status = 'delivered'
                  AND hospital_name = :ngo_name";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':start', $dateRange['start']);
        $stmt->bindValue(':end', $dateRange['end']);
        $stmt->bindValue(':ngo_name', $ngo_name);
        $stmt->execute();
        $medications = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Appointments (completed)
        $query = "SELECT COUNT(*) as total FROM patient_doctor_appointments pda
                  JOIN doctors d ON pda.doctor_id = d.doctor_id
                  WHERE pda.appointment_date BETWEEN :start AND :end AND pda.status = 'completed' AND d.workplace = :ngo_name";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':start', $dateRange['start']);
        $stmt->bindValue(':end', $dateRange['end']);
        $stmt->bindValue(':ngo_name', $ngo_name);
        $stmt->execute();
        $appointments = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

        return [
            'labels' => $labels,
            'values' => [$tests, $medications, $appointments]
        ];
    } catch (Exception $e) {
        error_log("getSystemDistribution error: " . $e->getMessage());
        return [
            'labels' => ['Test Kits', 'Medications', 'Appointments'],
            'values' => [0, 0, 0]
        ];
    }
}

function getPatientTrends($db, $ngo_name, $dateRange, $period) {
    $labels = [];
    $values = [];

    // Generate labels based on period
    $start = new DateTime($dateRange['start']);
    $end = new DateTime($dateRange['end']);

    switch ($period) {
        case 'daily':
            // Last 7 days
            for ($i = 6; $i >= 0; $i--) {
                $date = clone $start;
                $date->modify("-$i days");
                $labels[] = $date->format('M d');
                $dayStart = $date->format('Y-m-d 00:00:00');
                $dayEnd = $date->format('Y-m-d 23:59:59');

                $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                          JOIN doctors d ON pda.doctor_id = d.doctor_id
                          WHERE pda.appointment_date BETWEEN :start AND :end AND d.workplace = :ngo_name";

                $stmt = $db->prepare($query);
                $stmt->bindValue(':start', $dayStart);
                $stmt->bindValue(':end', $dayEnd);
                $stmt->bindValue(':ngo_name', $ngo_name);
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $values[] = $result ? (int)$result['count'] : 0;
            }
            break;

        case 'weekly':
            // Last 4 weeks
            for ($i = 3; $i >= 0; $i--) {
                $weekStart = clone $start;
                $weekStart->modify("-$i weeks");
                $weekEnd = clone $weekStart;
                $weekEnd->modify('+6 days');

                $labels[] = 'Week of ' . $weekStart->format('M d');
                $weekStartStr = $weekStart->format('Y-m-d 00:00:00');
                $weekEndStr = $weekEnd->format('Y-m-d 23:59:59');

                $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                          JOIN doctors d ON pda.doctor_id = d.doctor_id
                          WHERE pda.appointment_date BETWEEN :start AND :end AND d.workplace = :ngo_name";

                $stmt = $db->prepare($query);
                $stmt->bindValue(':start', $weekStartStr);
                $stmt->bindValue(':end', $weekEndStr);
                $stmt->bindValue(':ngo_name', $ngo_name);
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $values[] = $result ? (int)$result['count'] : 0;
            }
            break;

        case 'monthly':
            // Last 12 months
            for ($i = 11; $i >= 0; $i--) {
                $monthStart = clone $start;
                $monthStart->modify("-$i months");
                $monthEnd = clone $monthStart;
                $monthEnd->modify('last day of this month');

                $labels[] = $monthStart->format('M Y');
                $monthStartStr = $monthStart->format('Y-m-01 00:00:00');
                $monthEndStr = $monthEnd->format('Y-m-d 23:59:59');

                $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                          JOIN doctors d ON pda.doctor_id = d.doctor_id
                          WHERE pda.appointment_date BETWEEN :start AND :end AND d.workplace = :ngo_name";

                $stmt = $db->prepare($query);
                $stmt->bindValue(':start', $monthStartStr);
                $stmt->bindValue(':end', $monthEndStr);
                $stmt->bindValue(':ngo_name', $ngo_name);
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $values[] = $result ? (int)$result['count'] : 0;
            }
            break;

        case 'yearly':
            // Last 5 years
            for ($i = 4; $i >= 0; $i--) {
                $yearStart = clone $start;
                $yearStart->modify("-$i years");
                $yearEnd = clone $yearStart;
                $yearEnd->modify('last day of december');

                $labels[] = $yearStart->format('Y');
                $yearStartStr = $yearStart->format('Y-01-01 00:00:00');
                $yearEndStr = $yearEnd->format('Y-12-31 23:59:59');

                $query = "SELECT COUNT(DISTINCT pda.patient_id) as count FROM patient_doctor_appointments pda
                          JOIN doctors d ON pda.doctor_id = d.doctor_id
                          WHERE pda.appointment_date BETWEEN :start AND :end AND d.workplace = :ngo_name";

                $stmt = $db->prepare($query);
                $stmt->bindValue(':start', $yearStartStr);
                $stmt->bindValue(':end', $yearEndStr);
                $stmt->bindValue(':ngo_name', $ngo_name);
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $values[] = $result ? (int)$result['count'] : 0;
            }
            break;
    }

    return ['labels' => $labels, 'values' => $values];
}

function getServiceDistribution($db, $ngo_name, $dateRange) {
    $labels = ['Testing Services', 'Medical Consultations', 'Preventive Medications', 'Counselling Sessions'];
    $values = [0, 0, 0, 0];

    // Testing Services (facility testing bookings) - filter by hospital (NGO name)
    $query = "SELECT COUNT(*) as count FROM patient_facilityTesting_booking
              WHERE created_at BETWEEN :start AND :end AND hospital = :ngo_name";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':start', $dateRange['start']);
    $stmt->bindValue(':end', $dateRange['end']);
    $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $values[0] = $result ? (int)$result['count'] : 0;

    // Medical Consultations - join with doctors and filter by workplace
    $query = "SELECT COUNT(*) as count FROM patient_doctor_appointments pda
              JOIN doctors d ON pda.doctor_id = d.doctor_id
              WHERE pda.appointment_date BETWEEN :start AND :end AND d.workplace = :ngo_name";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':start', $dateRange['start']);
    $stmt->bindValue(':end', $dateRange['end']);
    $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $values[1] = $result ? (int)$result['count'] : 0;

    // Preventive Medications - already filters by hospital_name
    $query = "SELECT COALESCE(SUM(quantity), 0) as total FROM ngo_admin_meds_orders
              WHERE created_at BETWEEN :start AND :end AND hospital_name = :ngo_name";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':start', $dateRange['start']);
    $stmt->bindValue(':end', $dateRange['end']);
    $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $values[2] = $result ? (int)$result['total'] : 0;

    // Counselling Sessions - join with counsellors and filter by workplace
    $query = "SELECT COUNT(*) as count FROM patient_counselling_sessions pcs
              JOIN counsellors c ON pcs.counsellor_id = c.counsellor_id
              WHERE pcs.session_date BETWEEN :start AND :end AND c.workplace = :ngo_name";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':start', $dateRange['start']);
    $stmt->bindValue(':end', $dateRange['end']);
    $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $values[3] = $result ? (int)$result['count'] : 0;

    return ['labels' => $labels, 'values' => $values];
}

function getRecentActivity($db, $ngo_name, $dateRange) {
    $activities = [];

    // Get recent test kit orders
    $query = "SELECT 'Test Kit Order' as type, CONCAT('Ordered ', count, ' test kits') as description,
                     created_at as date, delivery_status as status
              FROM ngo_admins_testkit_orders
              WHERE created_at BETWEEN :start AND :end";
    if ($ngo_name) $query .= " AND hospital_name = :ngo_name";
    $query .= " ORDER BY created_at DESC LIMIT 5";

    $stmt = $db->prepare($query);
    $stmt->bindValue(':start', $dateRange['start']);
    $stmt->bindValue(':end', $dateRange['end']);
    if ($ngo_name) $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $testKitActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $activities = array_merge($activities, $testKitActivities);

    // Get recent medication orders
    $query = "SELECT 'Medication Order' as type, CONCAT('Ordered ', quantity, ' medication units') as description,
                     created_at as date, delivery_status as status
              FROM ngo_admin_meds_orders
              WHERE created_at BETWEEN :start AND :end";
    if ($ngo_name) $query .= " AND hospital_name = :ngo_name";
    $query .= " ORDER BY created_at DESC LIMIT 5";

    $stmt = $db->prepare($query);
    $stmt->bindValue(':start', $dateRange['start']);
    $stmt->bindValue(':end', $dateRange['end']);
    if ($ngo_name) $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $medActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $activities = array_merge($activities, $medActivities);

    // Get recent appointments (join with doctors to filter by NGO)
    $query = "SELECT 'Appointment' as type, CONCAT('Doctor appointment scheduled') as description,
                 pda.appointment_date as date, pda.status
           FROM patient_doctor_appointments pda
           JOIN doctors d ON pda.doctor_id = d.doctor_id
           WHERE pda.appointment_date BETWEEN :start AND :end AND d.workplace = :ngo_name
           ORDER BY pda.appointment_date DESC LIMIT 5";

    $stmt = $db->prepare($query);
    $stmt->bindValue(':start', $dateRange['start']);
    $stmt->bindValue(':end', $dateRange['end']);
    if ($ngo_name) $stmt->bindValue(':ngo_name', $ngo_name);
    $stmt->execute();
    $appointmentActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $activities = array_merge($activities, $appointmentActivities);

    // Sort by date and limit to 10 most recent
    usort($activities, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });

    return array_slice($activities, 0, 10);
}

function generateAndDisplayReport($db, $ngo_name, $period, $dateRange) {
    // Get all the data
    $stats = getStatistics($db, $ngo_name, $dateRange, $period);
    $trends = getPatientTrends($db, $ngo_name, $dateRange, $period);
    $distribution = getServiceDistribution($db, $ngo_name, $dateRange);
    $activities = getRecentActivity($db, $ngo_name, $dateRange);

    // Generate detailed HTML optimized for PDF printing
    $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGO ' . ucfirst($period) . ' Report - ' . date('M d, Y') . '</title>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
            @page { margin: 1cm; size: A4; }
            .page-break { page-break-before: always; }
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
            background: white;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #dc2626;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #dc2626;
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .header p {
            margin: 8px 0 0 0;
            color: #666;
            font-size: 14px;
        }
        .executive-summary {
            background: #f8f9fa;
            border-left: 4px solid #dc2626;
            padding: 15px;
            margin-bottom: 25px;
        }
        .executive-summary h3 {
            color: #dc2626;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .section h2 {
            color: #dc2626;
            font-size: 18px;
            border-bottom: 2px solid #eee;
            padding-bottom: 8px;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .stat-row {
            display: table-row;
        }
        .stat-row:nth-child(even) {
            background: #f8f9fa;
        }
        .stat-label {
            display: table-cell;
            width: 250px;
            font-weight: bold;
            padding: 8px 12px;
            border: 1px solid #e9ecef;
        }
        .stat-value {
            display: table-cell;
            padding: 8px 12px;
            border: 1px solid #e9ecef;
            text-align: right;
            font-weight: bold;
        }
        .trend-up { color: #28a745; }
        .trend-down { color: #dc3545; }
        .trend-neutral { color: #6c757d; }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 10px;
        }
        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }
        .data-table th {
            background-color: #dc2626;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .chart-placeholder {
            border: 2px dashed #dee2e6;
            padding: 40px;
            text-align: center;
            color: #6c757d;
            margin: 20px 0;
            background: #f8f9fa;
        }

        .insights {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            margin-top: 20px;
        }
        .insights h4 {
            color: #1976d2;
            margin: 0 0 10px 0;
            font-size: 14px;
        }
        .insights ul {
            margin: 0;
            padding-left: 20px;
        }
        .insights li {
            margin-bottom: 5px;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        .print-button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .print-button:hover {
            background: #b91c1c;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .metric-card {
            display: inline-block;
            width: 23%;
            margin: 1%;
            padding: 15px;
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .metric-card h3 {
            margin: 0;
            font-size: 24px;
            color: #dc2626;
        }
        .metric-card p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 30px;">
        <button onclick="window.print()" class="print-button">🖨️ Print / Save as PDF</button>
    </div>

    <div class="header">
        <h1>NGO Comprehensive ' . ucfirst($period) . ' Report</h1>
        <p>Report Period: ' . date('M d, Y', strtotime($dateRange['start'])) . ' to ' . date('M d, Y', strtotime($dateRange['end'])) . ' | Generated on: ' . date('M d, Y H:i') . '</p>
    </div>

    <div class="executive-summary">
        <h3>📊 Executive Summary</h3>
        <p>This report provides a comprehensive overview of NGO healthcare service delivery for the ' . ucfirst($period) . ' period. Key highlights include ' . $stats['totalPatients'] . ' patients served, ' . $stats['testKits'] . ' test kits distributed, and ' . $stats['medications'] . ' preventive medication units delivered. The organization shows ' . ($stats['patientChange'] >= 0 ? 'growth' : 'decline') . ' in patient engagement with a ' . abs($stats['patientChange']) . '% change from the previous period.</p>
    </div>

    <div class="section">
        <h2>📈 Key Performance Indicators</h2>
        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px;">
            <div class="metric-card">
                <h3>' . $stats['totalPatients'] . '</h3>
                <p>Patients Served</p>
                <small class="' . ($stats['patientChange'] >= 0 ? 'trend-up' : 'trend-down') . '">' . ($stats['patientChange'] > 0 ? '+' : '') . $stats['patientChange'] . '% vs last ' . $period . '</small>
            </div>
            <div class="metric-card">
                <h3>' . $stats['testKits'] . '</h3>
                <p>Test Kits</p>
                <small class="' . ($stats['testKitChange'] >= 0 ? 'trend-up' : 'trend-down') . '">' . ($stats['testKitChange'] > 0 ? '+' : '') . $stats['testKitChange'] . '% vs last ' . $period . '</small>
            </div>
            <div class="metric-card">
                <h3>' . $stats['medications'] . '</h3>
                <p>Medications</p>
                <small class="' . ($stats['medicationChange'] >= 0 ? 'trend-up' : 'trend-down') . '">' . ($stats['medicationChange'] > 0 ? '+' : '') . $stats['medicationChange'] . '% vs last ' . $period . '</small>
            </div>
            <div class="metric-card">
                <h3>' . $stats['appointments'] . '</h3>
                <p>Appointments</p>
                <small class="' . ($stats['appointmentChange'] >= 0 ? 'trend-up' : 'trend-down') . '">' . ($stats['appointmentChange'] > 0 ? '+' : '') . $stats['appointmentChange'] . '% vs last ' . $period . '</small>
            </div>
        </div>
    </div>

    <div class="section">
        <h2>📋 Detailed Statistics</h2>
        <div class="stats-grid">';

    $html .= '<div class="stat-row"><div class="stat-label">Total Patients Served:</div><div class="stat-value">' . number_format($stats['totalPatients']) . ' patients</div></div>';

    $html .= '<div class="stat-row"><div class="stat-label">Test Kits Distributed:</div><div class="stat-value">' . number_format($stats['testKits']) . ' units</div></div>';

    $html .= '<div class="stat-row"><div class="stat-label">Preventive Medications:</div><div class="stat-value">' . number_format($stats['medications']) . ' units</div></div>';

    $html .= '<div class="stat-row"><div class="stat-label">Doctor Appointments Completed:</div><div class="stat-value">' . number_format($stats['appointments']) . ' sessions</div></div>';

    // Calculate additional metrics
    $totalItems = $stats['testKits'] + $stats['medications'];
    $avgItemsPerPatient = $stats['totalPatients'] > 0 ? round($totalItems / $stats['totalPatients'], 1) : 0;
    $html .= '<div class="stat-row"><div class="stat-label">Average Items per Patient:</div><div class="stat-value">' . $avgItemsPerPatient . ' units</div></div>';

    $html .= '<div class="stat-row"><div class="stat-label">Report Period:</div><div class="stat-value">' . date('M d, Y', strtotime($dateRange['start'])) . ' - ' . date('M d, Y', strtotime($dateRange['end'])) . '</div></div>';

    $html .= '</div>
    </div>

    <div class="section">
        <h2>📈 Patient Trends Analysis</h2>
        <p style="margin-bottom: 15px; color: #666;">Patient engagement patterns over the reporting period:</p>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Time Period</th>
                    <th>Patients Served</th>
                    <th>Trend</th>
                </tr>
            </thead>
            <tbody>';

    foreach ($trends['labels'] as $index => $label) {
        $value = $trends['values'][$index];
        $prevValue = $index > 0 ? $trends['values'][$index - 1] : $value;
        $trend = $prevValue > 0 ? round((($value - $prevValue) / $prevValue) * 100, 1) : 0;
        $trendClass = $trend > 0 ? 'trend-up' : ($trend < 0 ? 'trend-down' : 'trend-neutral');
        $trendSymbol = $trend > 0 ? '↗️' : ($trend < 0 ? '↘️' : '➡️');

        $html .= '<tr>
            <td>' . $label . '</td>
            <td>' . number_format($value) . '</td>
            <td class="' . $trendClass . '">' . $trendSymbol . ' ' . ($trend > 0 ? '+' : '') . $trend . '%</td>
        </tr>';
    }

    $html .= '</tbody>
        </table>
    </div>

    <div class="section">
        <h2>🔍 Service Distribution Analysis</h2>
        <p style="margin-bottom: 15px; color: #666;">Breakdown of healthcare services provided:</p>
        <div class="stats-grid">';

    $totalServices = array_sum($distribution['values']);
    foreach ($distribution['labels'] as $index => $label) {
        $percentage = $totalServices > 0 ? round(($distribution['values'][$index] / $totalServices) * 100, 1) : 0;
        $html .= '<div class="stat-row"><div class="stat-label">' . $label . ':</div><div class="stat-value">' . number_format($distribution['values'][$index]) . ' (' . $percentage . '% of total)</div></div>';
    }

    if ($totalServices == 0) {
        $html .= '<div class="stat-row"><div class="stat-label" style="color: #dc3545;">Note:</div><div class="stat-value" style="color: #dc3545;">No service data available for this period</div></div>';
    }

    $html .= '</div>

        <div class="chart-placeholder">
            <strong>📊 Service Distribution Chart</strong><br>
            <span style="font-size: 12px;">[Interactive chart would be displayed here showing proportional service utilization]</span>
        </div>
    </div>

    <div class="section">
        <h2>📝 Detailed Activity Log</h2>
        <p style="margin-bottom: 15px; color: #666;">Recent operational activities and status updates:</p>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>Activity Type</th>
                    <th>Description</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>';

    foreach ($activities as $activity) {
        $html .= '<tr>
            <td>' . date('M d, Y H:i', strtotime($activity['date'])) . '</td>
            <td>' . htmlspecialchars($activity['type']) . '</td>
            <td>' . htmlspecialchars($activity['description']) . '</td>
            <td>' . htmlspecialchars($activity['status']) . '</td>
        </tr>';
    }

    $html .= '</tbody>
        </table>
    </div>

    <div class="insights">
        <h4>💡 Key Insights & Recommendations</h4>
        <ul>';

    // Generate insights based on the data
    if ($stats['patientChange'] > 10) {
        $html .= '<li><strong>📈 Strong Growth:</strong> Patient engagement increased by ' . $stats['patientChange'] . '%. Consider scaling up service capacity.</li>';
    } elseif ($stats['patientChange'] < -10) {
        $html .= '<li><strong>📉 Declining Trend:</strong> Patient numbers decreased by ' . abs($stats['patientChange']) . '%. Investigate potential barriers to access.</li>';
    }

    $maxService = '';
    $maxValue = 0;
    $totalServices = array_sum($distribution['values']);
    foreach ($distribution['labels'] as $index => $label) {
        if ($distribution['values'][$index] > $maxValue) {
            $maxValue = $distribution['values'][$index];
            $maxService = $label;
        }
    }
    if ($totalServices > 0) {
        $html .= '<li><strong>🎯 Service Focus:</strong> ' . $maxService . ' is the most utilized service (' . round(($maxValue / $totalServices) * 100, 1) . '% of total services).</li>';
    } else {
        $html .= '<li><strong>🎯 Service Focus:</strong> No services recorded in this period.</li>';
    }

    if ($avgItemsPerPatient > 2) {
        $html .= '<li><strong>📦 High Utilization:</strong> Average of ' . $avgItemsPerPatient . ' items per patient indicates strong preventive care engagement.</li>';
    }

    $html .= '<li><strong>🔄 Next Steps:</strong> Review inventory levels and staff allocation based on service demand patterns.</li>';

    $html .= '</ul>
    </div>

    <div class="footer">
        <p><strong>NGO Healthcare Management System Report</strong></p>
        <p>Generated: ' . date('M d, Y H:i:s') . ' | Period: ' . ucfirst($period) . ' | System Version: 1.0</p>
        <p style="margin-top: 10px; font-style: italic;">Confidential - For internal NGO use only</p>
    </div>
</body>
</html>';

    // Output the HTML directly for display/printing
    echo $html;
    exit;
}

// Keep the old HTML generation function for backward compatibility (renamed)
function generateAndDisplayReportHTML($db, $ngo_name, $period, $dateRange) {
    // Get all the data
    $stats = getStatistics($db, $ngo_name, $dateRange, $period);
    $trends = getPatientTrends($db, $ngo_name, $dateRange, $period);
    $distribution = getServiceDistribution($db, $ngo_name, $dateRange);
    $activities = getRecentActivity($db, $ngo_name, $dateRange);

    // Generate HTML content for display in new window
    $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGO ' . ucfirst($period) . ' Report - ' . date('M d, Y') . '</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            color: #2d3748;
            background: #f7fafc;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        /* Header Section */
        .header {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .header .subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 20px;
        }
        .header-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .header-info div {
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        .header-info strong {
            display: block;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        /* Content */
        .content { padding: 40px; }

        /* Executive Summary */
        .executive-summary {
            background: #f8fafc;
            border-left: 4px solid #dc2626;
            padding: 25px;
            margin-bottom: 40px;
            border-radius: 0 8px 8px 0;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }
        .stat-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #dc2626, #ef4444);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 24px;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #dc2626;
            margin: 10px 0;
        }
        .stat-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #4a5568;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 15px;
        }
        .stat-change {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 20px;
        }
        .stat-change.positive { background: #dcfce7; color: #166534; }
        .stat-change.negative { background: #fef2f2; color: #dc2626; }

        /* Section Headers */
        .section-header {
            font-size: 1.8rem;
            font-weight: 700;
            color: #dc2626;
            margin: 50px 0 25px 0;
            padding-bottom: 10px;
            border-bottom: 3px solid #dc2626;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-header::before {
            content: "📊";
        }

        /* Charts */
        .chart-container {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 40px;
            margin: 30px 0;
            text-align: center;
        }
        .chart-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 15px;
        }
        .chart-description {
            color: #718096;
            margin-bottom: 20px;
        }
        .chart-data {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }
        .data-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }
        .data-item {
            background: #f7fafc;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .data-label {
            font-size: 0.9rem;
            color: #718096;
            margin-bottom: 5px;
        }
        .data-value {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2d3748;
        }

        /* Tables */
        .table-container {
            overflow-x: auto;
            margin: 30px 0;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th {
            background: #dc2626;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.9rem;
        }
        tr:nth-child(even) {
            background: #f8fafc;
        }
        tr:hover {
            background: #f1f5f9;
        }

        /* Footer */
        .footer {
            background: #2d3748;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .footer h4 {
            font-size: 1.2rem;
            margin-bottom: 15px;
        }
        .footer-notes {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .footer-notes div {
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 8px;
        }

        /* Print Styles */
        @media print {
            body { background: white; padding: 0; }
            .container { box-shadow: none; }
            .stat-card:hover { transform: none; box-shadow: none; }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header { padding: 30px 20px; }
            .header h1 { font-size: 2rem; }
            .content { padding: 20px; }
            .stats-grid { grid-template-columns: 1fr; }
            .stat-number { font-size: 2rem; }
            .section-header { font-size: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>NGO Healthcare Services</h1>
            <div class="subtitle">' . ucfirst($period) . ' Performance Report</div>
            <div class="header-info">
                <div>
                    <strong>Report Period</strong>
                    ' . date('M d, Y', strtotime($dateRange['start'])) . ' - ' . date('M d, Y', strtotime($dateRange['end'])) . '
                </div>
                <div>
                    <strong>Generated On</strong>
                    ' . date('M d, Y H:i') . '
                </div>
                <div>
                    <strong>NGO Affiliation</strong>
                    ' . ($ngo_name ?: 'All NGOs') . '
                </div>
                <div>
                    <strong>Report ID</strong>
                    RPT-' . date('Ymd') . '-' . substr(md5(uniqid()), 0, 6) . '
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Executive Summary -->
            <div class="executive-summary">
                <h2 style="color: #dc2626; margin-bottom: 15px;">Executive Summary</h2>
                <p>This comprehensive report provides detailed insights into NGO healthcare service delivery performance for the ' . ucfirst($period) . ' period. The data covers patient interactions, resource distribution, service utilization, and operational efficiency metrics.</p>
                <br>
                <p><strong>Key Highlights:</strong></p>
                <ul style="margin-left: 20px; margin-top: 10px;">
                    <li>Total patients served: <strong>' . number_format($stats['totalPatients']) . '</strong></li>
                    <li>Test kits distributed: <strong>' . number_format($stats['testKits']) . '</strong></li>
                    <li>Preventive medications provided: <strong>' . number_format($stats['medications']) . '</strong></li>
                    <li>Medical appointments completed: <strong>' . number_format($stats['appointments']) . '</strong></li>
                </ul>
            </div>

            <!-- Key Performance Indicators -->
            <h2 class="section-header">Key Performance Indicators</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-label">Total Patients Served</div>
                    <div class="stat-number">' . number_format($stats['totalPatients']) . '</div>
                    <div class="stat-change ' . ($stats['patientChange'] >= 0 ? 'positive' : 'negative') . '">
                        ' . ($stats['patientChange'] >= 0 ? '↗' : '↘') . ' ' . abs($stats['patientChange']) . '% vs last period
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">🧪</div>
                    <div class="stat-label">Test Kits Distributed</div>
                    <div class="stat-number">' . number_format($stats['testKits']) . '</div>
                    <div class="stat-change ' . ($stats['testKitChange'] >= 0 ? 'positive' : 'negative') . '">
                        ' . ($stats['testKitChange'] >= 0 ? '↗' : '↘') . ' ' . abs($stats['testKitChange']) . '% vs last period
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">💊</div>
                    <div class="stat-label">Preventive Medications</div>
                    <div class="stat-number">' . number_format($stats['medications']) . '</div>
                    <div class="stat-change ' . ($stats['medicationChange'] >= 0 ? 'positive' : 'negative') . '">
                        ' . ($stats['medicationChange'] >= 0 ? '↗' : '↘') . ' ' . abs($stats['medicationChange']) . '% vs last period
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📅</div>
                    <div class="stat-label">Appointments Completed</div>
                    <div class="stat-number">' . number_format($stats['appointments']) . '</div>
                    <div class="stat-change ' . ($stats['appointmentChange'] >= 0 ? 'positive' : 'negative') . '">
                        ' . ($stats['appointmentChange'] >= 0 ? '↗' : '↘') . ' ' . abs($stats['appointmentChange']) . '% vs last period
                    </div>
                </div>
            </div>

            <!-- Patient Trends Analysis -->
            <h2 class="section-header">Patient Trends Analysis</h2>
            <div class="chart-container">
                <div class="chart-title">Patient Registration Trends</div>
                <div class="chart-description">
                    This analysis shows patient registration patterns and healthcare service utilization over the reporting period.
                </div>
                <div class="chart-data">
                    <div class="data-grid">';

    foreach ($trends['labels'] as $index => $label) {
        $html .= '
                        <div class="data-item">
                            <div class="data-label">' . htmlspecialchars($label) . '</div>
                            <div class="data-value">' . number_format($trends['values'][$index]) . '</div>
                        </div>';
    }

    $html .= '
                    </div>
                </div>
            </div>

            <!-- Service Distribution -->
            <h2 class="section-header">Service Distribution Breakdown</h2>
            <div class="chart-container">
                <div class="chart-title">Healthcare Services Distribution</div>
                <div class="chart-description">
                    Distribution of healthcare services provided during the reporting period, showing service utilization patterns.
                </div>
                <div class="chart-data">
                    <div class="data-grid">';

    foreach ($distribution['labels'] as $index => $label) {
        $html .= '
                        <div class="data-item">
                            <div class="data-label">' . htmlspecialchars($label) . '</div>
                            <div class="data-value">' . number_format($distribution['values'][$index]) . '</div>
                        </div>';
    }

    $html .= '
                    </div>
                </div>
            </div>

            <!-- Recent Activity Log -->
            <h2 class="section-header">Recent Activity Log</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Activity Type</th>
                            <th>Description</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>';

    foreach ($activities as $activity) {
        $statusClass = '';
        switch (strtolower($activity['status'])) {
            case 'completed':
                $statusClass = 'style="color: #166534; font-weight: 600;"';
                break;
            case 'pending':
                $statusClass = 'style="color: #d97706; font-weight: 600;"';
                break;
            case 'cancelled':
                $statusClass = 'style="color: #dc2626; font-weight: 600;"';
                break;
        }

        $html .= '
                        <tr>
                            <td><strong>' . htmlspecialchars($activity['type']) . '</strong></td>
                            <td>' . htmlspecialchars($activity['description']) . '</td>
                            <td>' . date('M d, Y H:i', strtotime($activity['date'])) . '</td>
                            <td ' . $statusClass . '>' . htmlspecialchars($activity['status']) . '</td>
                        </tr>';
    }

    $html .= '
                    </tbody>
                </table>
            </div>

            <!-- Detailed Performance Metrics -->
            <h2 class="section-header">Detailed Performance Metrics</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Performance Metric</th>
                            <th>Current Period</th>
                            <th>Previous Period</th>
                            <th>Change</th>
                            <th>Trend</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Patients Served</strong></td>
                            <td>' . number_format($stats['totalPatients']) . '</td>
                            <td>' . number_format(max(0, $stats['totalPatients'] - ($stats['patientChange'] * $stats['totalPatients'] / 100))) . '</td>
                            <td ' . ($stats['patientChange'] >= 0 ? 'style="color: #166534; font-weight: 600;"' : 'style="color: #dc2626; font-weight: 600;"') . '>' . ($stats['patientChange'] >= 0 ? '+' : '') . $stats['patientChange'] . '%</td>
                            <td>' . ($stats['patientChange'] >= 0 ? '📈 Improving' : '📉 Declining') . '</td>
                        </tr>
                        <tr>
                            <td><strong>Test Kits Distributed</strong></td>
                            <td>' . number_format($stats['testKits']) . '</td>
                            <td>' . number_format(max(0, $stats['testKits'] - ($stats['testKitChange'] * $stats['testKits'] / 100))) . '</td>
                            <td ' . ($stats['testKitChange'] >= 0 ? 'style="color: #166534; font-weight: 600;"' : 'style="color: #dc2626; font-weight: 600;"') . '>' . ($stats['testKitChange'] >= 0 ? '+' : '') . $stats['testKitChange'] . '%</td>
                            <td>' . ($stats['testKitChange'] >= 0 ? '📈 Improving' : '📉 Declining') . '</td>
                        </tr>
                        <tr>
                            <td><strong>Preventive Medications</strong></td>
                            <td>' . number_format($stats['medications']) . '</td>
                            <td>' . number_format(max(0, $stats['medications'] - ($stats['medicationChange'] * $stats['medications'] / 100))) . '</td>
                            <td ' . ($stats['medicationChange'] >= 0 ? 'style="color: #166534; font-weight: 600;"' : 'style="color: #dc2626; font-weight: 600;"') . '>' . ($stats['medicationChange'] >= 0 ? '+' : '') . $stats['medicationChange'] . '%</td>
                            <td>' . ($stats['medicationChange'] >= 0 ? '📈 Improving' : '📉 Declining') . '</td>
                        </tr>
                        <tr>
                            <td><strong>Appointments Completed</strong></td>
                            <td>' . number_format($stats['appointments']) . '</td>
                            <td>' . number_format(max(0, $stats['appointments'] - ($stats['appointmentChange'] * $stats['appointments'] / 100))) . '</td>
                            <td ' . ($stats['appointmentChange'] >= 0 ? 'style="color: #166534; font-weight: 600;"' : 'style="color: #dc2626; font-weight: 600;"') . '>' . ($stats['appointmentChange'] >= 0 ? '+' : '') . $stats['appointmentChange'] . '%</td>
                            <td>' . ($stats['appointmentChange'] >= 0 ? '📈 Improving' : '📉 Declining') . '</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <h4>Report Confidentiality & Notes</h4>
            <div class="footer-notes">
                <div>
                    <strong>Data Source</strong><br>
                    All metrics are derived from verified healthcare service transactions and patient interactions.
                </div>
                <div>
                    <strong>Report Period</strong><br>
                    ' . date('M d, Y', strtotime($dateRange['start'])) . ' - ' . date('M d, Y', strtotime($dateRange['end'])) . '
                </div>
                <div>
                    <strong>Confidentiality</strong><br>
                    This document contains sensitive healthcare data and is intended for authorized NGO personnel only.
                </div>
                <div>
                    <strong>Generated By</strong><br>
                    NGO Administration System - ' . date('M d, Y H:i:s') . '
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-print functionality (optional)
        window.onload = function() {
            // Uncomment the line below if you want automatic printing
            // window.print();
        };
    </script>
</body>
</html>';

    // Output the HTML directly for display in new window
    echo $html;
    exit;
}
?>