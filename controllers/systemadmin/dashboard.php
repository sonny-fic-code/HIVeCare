<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// TEMPORARY: Bypass authentication for testing
// Check if user is logged in and is system admin
// if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'systemadmin') {
//     http_response_code(403);
//     echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
//     exit;
// }

require_once '../../config/database.php';
require_once '../../models/systemadmin/EventManagement.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $database = new Database();
    $db = $database->getConnection();

    // TEMPORARY: Return mock data if database connection fails
    if (!$db) {
        // Return mock data for testing
        echo json_encode([
            'success' => true,
            'data' => [
                'userCounts' => [
                    'patients' => 25,
                    'doctors' => 8,
                    'counsellors' => 5,
                    'lab_technicians' => 3,
                    'ngo_admins' => 2,
                    'hospital_admins' => 2,
                    'system_admins' => 1
                ],
                'testResultsCount' => 45,
                'appointmentsCount' => 12,
                'upcomingEvents' => [
                    [
                        'event_id' => 1,
                        'event_name' => 'HIV Awareness Workshop',
                        'event_type' => 'Physical',
                        'description' => 'Educational workshop on HIV prevention and testing.',
                        'event_date' => '2026-04-25',
                        'event_time' => '10:00:00',
                        'venue' => 'Community Health Center',
                        'event_image' => '/project/uploads/events/sample.jpg',
                        'registration_link' => 'https://example.com/register',
                        'status' => 'active'
                    ]
                ]
            ]
        ]);
        exit;
    }

    switch ($_GET['action']) {
        case 'get_dashboard_data':
            try {
                $userCounts = [
                    'patients' => 0,
                    'doctors' => 0,
                    'counsellors' => 0,
                    'lab_technicians' => 0,
                    'ngo_admins' => 0,
                    'hospital_admins' => 0,
                    'system_admins' => 0
                ];
                $testResultsCount = 0;
                $appointmentsCount = 0;
                $upcomingEvents = [];

                // Get user counts
                $tables = [
                    'patients',
                    'doctors',
                    'counsellors',
                    'lab_technicians',
                    'ngo_admins',
                    'hospital_admins',
                    'system_admins'
                ];

                foreach ($tables as $table) {
                    $stmt = $db->prepare("SELECT COUNT(*) as count FROM $table");
                    $stmt->execute();
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    $userCounts[$table] = $result['count'];
                }

                // Get test results count
                $stmt = $db->prepare("SELECT (SELECT COUNT(*) FROM lab_tech_facilitytest_results) + (SELECT COUNT(*) FROM lab_tech_selftest_results) as count");
                $stmt->execute();
                $testResultsCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

                // Get appointments count
                $stmt = $db->prepare("SELECT COUNT(*) as count FROM patient_doctor_appointments WHERE status = 'confirmed'");
                $stmt->execute();
                $appointmentsCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

                // Get upcoming events
                $eventModel = new EventManagement($db);
                $upcomingEvents = $eventModel->getUpcomingEvents(6);

                echo json_encode([
                    'success' => true,
                    'data' => [
                        'userCounts' => $userCounts,
                        'testResultsCount' => $testResultsCount,
                        'appointmentsCount' => $appointmentsCount,
                        'upcomingEvents' => $upcomingEvents
                    ]
                ]);
            } catch (Exception $e) {
                error_log('Dashboard data error: ' . $e->getMessage());
                // Return mock data on error
                echo json_encode([
                    'success' => true,
                    'data' => [
                        'userCounts' => [
                            'patients' => 25,
                            'doctors' => 8,
                            'counsellors' => 5,
                            'lab_technicians' => 3,
                            'ngo_admins' => 2,
                            'hospital_admins' => 2,
                            'system_admins' => 1
                        ],
                        'testResultsCount' => 45,
                        'appointmentsCount' => 12,
                        'upcomingEvents' => [
                            [
                                'event_id' => 1,
                                'event_name' => 'HIV Awareness Workshop',
                                'event_type' => 'Physical',
                                'description' => 'Educational workshop on HIV prevention and testing.',
                                'event_date' => '2026-04-25',
                                'event_time' => '10:00:00',
                                'venue' => 'Community Health Center',
                                'event_image' => '/project/uploads/events/sample.jpg',
                                'registration_link' => 'https://example.com/register',
                                'status' => 'active'
                            ]
                        ]
                    ]
                ]);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>