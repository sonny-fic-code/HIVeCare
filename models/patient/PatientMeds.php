<?php
class PatientMeds {
    private $pdo;
    private $table = 'patient_meds';

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->createTable();
    }

    private function createTable() {
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS patient_meds (
                order_id INT AUTO_INCREMENT PRIMARY KEY,
                patient_id INT NOT NULL,
                medicine_type VARCHAR(50) NOT NULL,
                hospital VARCHAR(255) NOT NULL,
                district VARCHAR(100) NOT NULL,
                delivery_address TEXT,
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
            $this->pdo->exec("ALTER TABLE patient_meds ADD COLUMN IF NOT EXISTS max_count INT DEFAULT 4");
        } catch(PDOException $e) { error_log($e->getMessage()); }
    }

    public function getOrders($patient_id) {
        try {
            $s = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE patient_id=? ORDER BY ordered_date DESC, order_id DESC");
            $s->execute([$patient_id]);
            return $s->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { error_log($e->getMessage()); return []; }
    }

    public function getOrdersByStatus($patient_id, $status) {
        try {
            $s = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE patient_id=? AND status=? ORDER BY ordered_date DESC");
            $s->execute([$patient_id, $status]);
            return $s->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { error_log($e->getMessage()); return []; }
    }

    public function createOrder($patient_id, $medicine_type, $hospital, $district, $delivery_address, $count = 1, $max_count = 4) {
        try {
            if ($count > $max_count) {
                return ['success' => false, 'message' => 'Order count exceeds maximum allowed (' . $max_count . ')'];
            }
            $ordered  = date('Y-m-d');
            $days     = rand(0, 2); // 0 = same day, 1 = next day, 2 = 2-3 days
            $delivery = $days == 0 ? $ordered : date('Y-m-d', strtotime("+{$days} days"));
            $s = $this->pdo->prepare("INSERT INTO {$this->table}
                (patient_id, medicine_type, hospital, district, delivery_address, count,max_count, ordered_date, delivery_date, status)
                VALUES (?,?,?,?,?,?,?,?,?, 'pending')");
            $s->execute([$patient_id, $medicine_type, $hospital, $district, $delivery_address, max(1,(int)$count),$max_count, $ordered, $delivery]);
            $order_id = (int)$this->pdo->lastInsertId();

            // Fetch patient_code for admin table
            $p = $this->pdo->prepare("SELECT patient_code FROM patients WHERE patient_id = ?");
            $p->execute([$patient_id]);
            $patient_code = $p->fetchColumn();
            if (!$patient_code) $patient_code = 'N/A';

            // Determine if a matching Hospital Admin exists (compare base hospital name)
            $baseHospital = trim(explode('(', $hospital, 2)[0]);
            error_log("PatientMeds: Base hospital='$baseHospital'");

            $stmtHospital = $this->pdo->prepare("SELECT COUNT(*) FROM hospital_admins WHERE TRIM(SUBSTRING_INDEX(affiliated_hospital, '(', 1)) = ?");
            $stmtHospital->execute([$baseHospital]);
            $hospitalMatches = (int)$stmtHospital->fetchColumn();
            error_log("PatientMeds: Hospital matches count = $hospitalMatches");

            if ($hospitalMatches > 0) {
                error_log("PatientMeds: Attempting to insert into hospital_admin_meds_orders for order_id=$order_id");
                // Insert into Hospital Admin medication orders table
                $insertHospital = $this->pdo->prepare("INSERT INTO hospital_admin_meds_orders
                    (patient_code, order_id, medication_name, quantity, delivery_address, order_date, delivery_date, delivery_status, hospital_name)
                    VALUES (?,?,?,?,?,?,?,?,?)");
                $insertHospital->execute([
                    $patient_code,
                    $order_id,
                    $medicine_type,
                    max(1,(int)$count),
                    $delivery_address,
                    $ordered,
                    $delivery,
                    'pending',
                    $hospital
                ]);
                error_log("PatientMeds: Successfully inserted into Hospital Admin meds table. Rows affected: " . $insertHospital->rowCount());
            } else {
                error_log("PatientMeds: No Hospital Admin match found - order NOT inserted into Hospital Admin meds table");
            }

            return ['success'=>true,'order_id'=>$order_id,'delivery_date'=>$delivery,'ordered_date'=>$ordered,'hospital_match_count'=>$hospitalMatches];
        } catch(PDOException $e) { error_log($e->getMessage()); return ['success'=>false,'message'=>$e->getMessage()]; }
    }

    public function cancelOrder($order_id, $patient_id) {
        try {
            $this->pdo->beginTransaction();

            // Cancel in Hospital Admin table
            $stmtHospital = $this->pdo->prepare("UPDATE hospital_admin_meds_orders SET delivery_status='cancelled', updated_at=NOW()
                WHERE order_id=? AND delivery_status IN ('pending', 'started_delivery')");
            $stmtHospital->execute([$order_id]);
            $hospitalUpdated = $stmtHospital->rowCount();

            // Cancel in patient table
            $stmtPatient = $this->pdo->prepare("UPDATE {$this->table} SET status='cancelled', updated_at=NOW()
                WHERE order_id=? AND patient_id=? AND status='pending'");
            $stmtPatient->execute([$order_id, $patient_id]);
            $patientUpdated = $stmtPatient->rowCount();

            $this->pdo->commit();

            return $patientUpdated > 0
                ? ['success'=>true]
                : ['success'=>false,'message'=>'Order not found or already processed'];
        } catch(PDOException $e) {
            $this->pdo->rollBack();
            error_log($e->getMessage());
            return ['success'=>false,'message'=>$e->getMessage()];
        }
    }

    public function deleteOrder($order_id, $patient_id) {
        try {
            $this->pdo->beginTransaction();

            // Delete from Hospital Admin table (if exists, regardless of status)
            $stmtHospital = $this->pdo->prepare("DELETE FROM hospital_admin_meds_orders WHERE order_id = ?");
            $stmtHospital->execute([$order_id]);
            $hospitalDeleted = $stmtHospital->rowCount();

            // Delete from patient table only if still pending (can't delete delivered/cancelled)
            $stmtPatient = $this->pdo->prepare("DELETE FROM {$this->table} WHERE order_id = ? AND patient_id = ? AND status = 'pending'");
            $stmtPatient->execute([$order_id, $patient_id]);
            $patientDeleted = $stmtPatient->rowCount();

            $this->pdo->commit();

            if ($patientDeleted > 0) {
                error_log("PatientMeds: Deleted order_id=$order_id (patient rows: $patientDeleted, hospital admin rows: $hospitalDeleted)");
                return ['success'=>true,'message'=>'Order deleted permanently'];
            } else {
                // Check if order exists but not pending
                $check = $this->pdo->prepare("SELECT status FROM {$this->table} WHERE order_id = ? AND patient_id = ?");
                $check->execute([$order_id, $patient_id]);
                $existing = $check->fetchColumn();
                if ($existing) {
                    return ['success'=>false,'message'=>'Only pending orders can be deleted. Current status: ' . $existing];
                }
                return ['success'=>false,'message'=>'Order not found or already deleted'];
            }
        } catch(PDOException $e) {
            $this->pdo->rollBack();
            error_log("PatientMeds deleteOrder error: " . $e->getMessage());
            return ['success'=>false,'message'=>$e->getMessage()];
        }
    }

    public function getStats($patient_id) {
        try {
            $orders = $this->getOrders($patient_id);
            $total = count($orders);
            $pending = count(array_filter($orders, fn($o) => $o['status'] === 'pending'));
            $delivered = count(array_filter($orders, fn($o) => $o['status'] === 'delivered'));
            $cancelled = count(array_filter($orders, fn($o) => $o['status'] === 'cancelled'));
            return ['total'=>$total,'pending'=>$pending,'delivered'=>$delivered,'cancelled'=>$cancelled];
        } catch(PDOException $e) { error_log($e->getMessage()); return ['total'=>0,'pending'=>0,'delivered'=>0,'cancelled'=>0]; }
    }

    /**
     * Get total medication order count for a patient
     */
    public function getMedicationCount($patientId)
    {
        try {
            $s = $this->pdo->prepare("SELECT COUNT(*) as count FROM {$this->table} WHERE patient_id=?");
            $s->execute([$patientId]);
            $result = $s->fetch(PDO::FETCH_ASSOC);
            return $result['count'];
        } catch(PDOException $e) {
            error_log('Passed the Maximum medication count: ' . $e->getMessage());
            return 0;
        }
    }
}
?>