<?php
class PatientTestingOrders {
    private $pdo;
    private $table = 'patient_testing_orders';

    public function __construct($pdo) { $this->pdo = $pdo; }

    public function getOrdersByPatient($patient_id) {
        try {
            $s = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE patient_id = ? ORDER BY ordered_date DESC, order_id DESC");
            $s->execute([$patient_id]);
            return $s->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { error_log($e->getMessage()); return []; }
    }

    public function createOrder($patient_id, $data) {
        try {
            $ordered  = date('Y-m-d');
            $maxDays  = rand(2,3);
            $delivery = date('Y-m-d', strtotime("+{$maxDays} days"));
            $s = $this->pdo->prepare("INSERT INTO {$this->table}
                (patient_id, testing_type, test_name, facility_name, facility_city, count, ordered_date, delivery_date, status)
                VALUES (?,?,?,?,?,?,?,?,'pending')");
            $s->execute([
                $patient_id,
                $data['testing_type'],
                $data['test_name'],
                $data['facility_name'] ?? null,
                $data['facility_city'] ?? null,
                max(1,(int)($data['count'] ?? 1)),
                $ordered,
                $delivery,
            ]);
            return ['success'=>true,'order_id'=>(int)$this->pdo->lastInsertId(),'delivery_date'=>$delivery,'ordered_date'=>$ordered];
        } catch(PDOException $e) { error_log($e->getMessage()); return ['success'=>false,'message'=>$e->getMessage()]; }
    }

    public function cancelOrder($order_id, $patient_id) {
        try {
            $s = $this->pdo->prepare("UPDATE {$this->table} SET status='cancelled', updated_at=NOW() WHERE order_id=? AND patient_id=? AND status='pending'");
            $s->execute([$order_id,$patient_id]);
            return $s->rowCount()>0 ? ['success'=>true] : ['success'=>false,'message'=>'Order not found or already processed'];
        } catch(PDOException $e) { error_log($e->getMessage()); return ['success'=>false,'message'=>$e->getMessage()]; }
    }
}
?>
