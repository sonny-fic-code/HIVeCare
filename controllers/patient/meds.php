<?php
session_start();
if (!isset($_SESSION['username'])) { header('Content-Type:application/json'); echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit; }

require_once '../../config/database.php';
require_once '../../models/patient/PatientMeds.php';

header('Content-Type: application/json');
$input  = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $input['action'] ?? '';

try {
    $pdo = (new Database())->getConnection();

    // Create table if not exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS patient_meds (
        order_id INT AUTO_INCREMENT PRIMARY KEY,
        patient_id INT NOT NULL,
        medicine_type VARCHAR(50) NOT NULL,
        hospital VARCHAR(255) NOT NULL,
        district VARCHAR(100) NOT NULL,
        count INT DEFAULT 1,
        ordered_date DATE NOT NULL,
        delivery_date DATE,
        status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_patient (patient_id),
        INDEX idx_status (status),
        INDEX idx_ordered (ordered_date)
    )");
    // Add max_count column if it doesn't exist
    $pdo->exec("ALTER TABLE patient_meds ADD COLUMN IF NOT EXISTS max_count INT DEFAULT 4");

    // Resolve patient_id
    $patient_id = $_SESSION['patient_id'] ?? null;
    if (!$patient_id) {
        $s = $pdo->prepare("SELECT patient_id FROM patients WHERE username=? OR email=? LIMIT 1");
        $s->execute([$_SESSION['username'], $_SESSION['email'] ?? '']);
        $row = $s->fetch(PDO::FETCH_ASSOC);
        if (!$row) { echo json_encode(['success'=>false,'message'=>'Patient not found']); exit; }
        $patient_id = $row['patient_id'];
    }

    $medsModel = new PatientMeds($pdo);

    switch($action) {
        case 'get_med_orders':
            echo json_encode(['success'=>true,'orders'=>$medsModel->getOrders($patient_id)]);
            break;
        case 'create_med_order':
            if(empty($input['medicine_type'])) { echo json_encode(['success'=>false,'message'=>'medicine_type required']); exit; }
            if(empty($input['hospital']))  { echo json_encode(['success'=>false,'message'=>'hospital required']);  exit; }
            if(empty($input['district']))  { echo json_encode(['success'=>false,'message'=>'district required']);  exit; }
            if(empty($input['delivery_address'])) { echo json_encode(['success'=>false,'message'=>'delivery_address required']); exit; }
            echo json_encode($medsModel->createOrder($patient_id, $input['medicine_type'], $input['hospital'], $input['district'], $input['delivery_address'], $input['count'] ?? 1));
            break;
        case 'cancel_med_order':
            $id = (int)($input['order_id'] ?? 0);
            if(!$id) { echo json_encode(['success'=>false,'message'=>'order_id required']); exit; }
            echo json_encode($medsModel->cancelOrder($id, $patient_id));
            break;
        case 'delete_med_order':
            $id = (int)($input['order_id'] ?? 0);
            if(!$id) { echo json_encode(['success'=>false,'message'=>'order_id required']); exit; }
            echo json_encode($medsModel->deleteOrder($id, $patient_id));
            break;
        case 'get_med_stats':
            $orders = $medsModel->getOrders($patient_id);
            // Since cancelled orders are deleted, they won't appear in stats
            $total = count($orders);
            $pending = count(array_filter($orders, fn($o) => $o['status'] === 'pending'));
            $delivered = count(array_filter($orders, fn($o) => $o['status'] === 'delivered'));
            echo json_encode(['success'=>true,'stats'=>['total'=>$total,'pending'=>$pending,'delivered'=>$delivered,'cancelled'=>0]]);
            break;
        default:
            echo json_encode(['success'=>false,'message'=>'Invalid action']);
    }
} catch(Exception $e) {
    echo json_encode(['success'=>false,'message'=>'Server error: '.$e->getMessage()]);
}
?>