<?php
session_start();
if (!isset($_SESSION['username'])) { header('Content-Type:application/json'); echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit; }

require_once '../../config/database.php';
require_once '../../models/patient/PatientSelfTestingOrders.php';
require_once '../../models/patient/PatientFacilityTestingBooking.php';

header('Content-Type: application/json');
$input  = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $input['action'] ?? '';

try {
    $pdo = (new Database())->getConnection();

    // Resolve patient_id
    $patient_id = $_SESSION['patient_id'] ?? null;
    if (!$patient_id) {
        $s = $pdo->prepare("SELECT patient_id FROM patients WHERE username=? OR email=? LIMIT 1");
        $s->execute([$_SESSION['username'], $_SESSION['email'] ?? '']);
        $row = $s->fetch(PDO::FETCH_ASSOC);
        if (!$row) { echo json_encode(['success'=>false,'message'=>'Patient not found']); exit; }
        $patient_id = $row['patient_id'];
    }

    $selfModel     = new PatientSelfTestingOrders($pdo);
    $facilityModel = new PatientFacilityTestingBooking($pdo);

    switch($action) {
        // ── Self Testing ──
        case 'get_self_orders':
            echo json_encode(['success'=>true,'orders'=>$selfModel->getOrders($patient_id)]);
            break;
        case 'create_self_order':
            if(empty($input['test_name'])) { echo json_encode(['success'=>false,'message'=>'test_name required']); exit; }
            if(empty($input['hospital']))  { echo json_encode(['success'=>false,'message'=>'hospital required']);  exit; }
            if(empty($input['district']))  { echo json_encode(['success'=>false,'message'=>'district required']);  exit; }
            if(empty($input['delivery_address']))  { echo json_encode(['success'=>false,'message'=>'delivery_address required']);  exit; }
            echo json_encode($selfModel->createOrder(
                $patient_id,
                $input['test_name'],
                $input['hospital'],
                $input['district'],
                $input['count'] ?? 1,
                $input['delivery_address']
            ));
            break;
        case 'cancel_self_order':
            $id = (int)($input['order_id'] ?? 0);
            if(!$id) { echo json_encode(['success'=>false,'message'=>'order_id required']); exit; }
            echo json_encode($selfModel->cancelOrder($id, $patient_id));
            break;

        case 'delete_self_order':
            $id = (int)($input['order_id'] ?? 0);
            if(!$id) { echo json_encode(['success'=>false,'message'=>'order_id required']); exit; }
            echo json_encode($selfModel->deleteOrder($id, $patient_id));
            break;

        // ── Facility Testing ──
        case 'get_facility_bookings':
            echo json_encode(['success'=>true,'bookings'=>$facilityModel->getBookings($patient_id)]);
            break;
        case 'create_facility_booking':
            $req = ['test_name','hospital','district','appointment_date','appointment_time'];
            foreach($req as $f) { if(empty($input[$f])) { echo json_encode(['success'=>false,'message'=>"$f required"]); exit; } }
            echo json_encode($facilityModel->createBooking($patient_id, $input));
            break;
        case 'cancel_facility_booking':
            $id = (int)($input['booking_id'] ?? 0);
            if(!$id) { echo json_encode(['success'=>false,'message'=>'booking_id required']); exit; }
            echo json_encode($facilityModel->cancelBooking($id, $patient_id));
            break;

        // ── Statistics ──
        case 'get_testing_stats':
            $selfOrders = $selfModel->getOrders($patient_id);
            $facilityBookings = $facilityModel->getBookings($patient_id);
            
            $selfTotal = count($selfOrders);
            $selfPending = count(array_filter($selfOrders, fn($o) => $o['status'] === 'pending'));
            $selfDelivered = count(array_filter($selfOrders, fn($o) => $o['status'] === 'delivered'));
            
            $facilityTotal = count($facilityBookings);
            $facilityBooked = count(array_filter($facilityBookings, fn($b) => $b['status'] === 'booked'));
            $facilityCompleted = count(array_filter($facilityBookings, fn($b) => $b['status'] === 'completed'));
            
            echo json_encode(['success'=>true,'stats'=>[
                'self_total'=>$selfTotal,
                'self_pending'=>$selfPending,
                'facility_total'=>$facilityTotal,
                'facility_completed'=>$facilityCompleted
            ]]);
            break;

        default:
            echo json_encode(['success'=>false,'message'=>'Invalid action']);
    }
} catch(Exception $e) {
    echo json_encode(['success'=>false,'message'=>'Server error: '.$e->getMessage()]);
}
?>
