<?php
class PatientSelfTestingOrders {
    private $pdo;
    private $table = 'patient_selfTesting_orders';

    public function __construct($pdo) { $this->pdo = $pdo; }

    public function getOrders($patient_id) {
        try {
            $s = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE patient_id=? ORDER BY ordered_date DESC, order_id DESC");
            $s->execute([$patient_id]);
            return $s->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { error_log($e->getMessage()); return []; }
    }

    public function createOrder($patient_id, $test_name, $hospital, $district, $count = 1, $delivery_address = '') {
        try {
            $ordered  = date('Y-m-d');
            $days     = rand(2, 3);
            $delivery = date('Y-m-d', strtotime("+{$days} days"));
            $s = $this->pdo->prepare("INSERT INTO {$this->table}
                (patient_id, test_name, hospital, district, count, ordered_date, delivery_date, delivery_address, status)
                VALUES (?,?,?,?,?,?,?,?,'pending')");
            $s->execute([$patient_id, $test_name, $hospital, $district, max(1,(int)$count), $ordered, $delivery, $delivery_address]);
            $order_id = $this->pdo->lastInsertId();

            error_log("PatientSelfTestingOrders: Order created - order_id=$order_id, patient_id=$patient_id, hospital='$hospital'");

            // Fetch patient_code for NGO table
            $p = $this->pdo->prepare("SELECT patient_code FROM patients WHERE patient_id = ?");
            $p->execute([$patient_id]);
            $patient_code = $p->fetchColumn();
            if (!$patient_code) $patient_code = 'N/A';

            // Determine if a matching NGO exists (compare base hospital name)
            $baseHospital = trim(explode('(', $hospital, 2)[0]);
            error_log("PatientSelfTestingOrders: Base hospital='$baseHospital'");

            $stmtNgo = $this->pdo->prepare("SELECT COUNT(*) FROM ngo_admins WHERE TRIM(SUBSTRING_INDEX(ngo_name, '(', 1)) = ?");
            $stmtNgo->execute([$baseHospital]);
            $ngoMatches = (int)$stmtNgo->fetchColumn();
            error_log("PatientSelfTestingOrders: NGO matches count = $ngoMatches");

            // Determine if a matching Hospital Admin exists
            $stmtHospital = $this->pdo->prepare("SELECT COUNT(*) FROM hospital_admins WHERE TRIM(SUBSTRING_INDEX(affiliated_hospital, '(', 1)) = ?");
            $stmtHospital->execute([$baseHospital]);
            $hospitalMatches = (int)$stmtHospital->fetchColumn();
            error_log("PatientSelfTestingOrders: Hospital matches count = $hospitalMatches");

            if ($ngoMatches > 0) {
                error_log("PatientSelfTestingOrders: Attempting to insert into ngo_admins_testkit_orders for order_id=$order_id");
                // Insert into NGO orders table
                $insertNgo = $this->pdo->prepare("INSERT INTO ngo_admins_testkit_orders
                    (patient_code, order_id, test_type, count, delivery_address, order_date, delivery_date, delivery_status, hospital_name)
                    VALUES (?,?,?,?,?,?,?,?,?)");
                $insertNgo->execute([
                    $patient_code,
                    $order_id,
                    $test_name,
                    max(1,(int)$count),
                    $delivery_address,
                    $ordered,
                    $delivery,
                    'pending',
                    $hospital
                ]);
                error_log("PatientSelfTestingOrders: Successfully inserted into NGO table. Rows affected: " . $insertNgo->rowCount());
            } else {
                error_log("PatientSelfTestingOrders: No NGO match found - order NOT inserted into NGO table");
            }

            if ($hospitalMatches > 0) {
                error_log("PatientSelfTestingOrders: Attempting to insert into hospital_admins_testkit_orders for order_id=$order_id");
                // Insert into Hospital Admin orders table
                $insertHospital = $this->pdo->prepare("INSERT INTO hospital_admins_testkit_orders
                    (patient_code, order_id, test_type, count, delivery_address, order_date, delivery_date, delivery_status, hospital_name)
                    VALUES (?,?,?,?,?,?,?,?,?)");
                $insertHospital->execute([
                    $patient_code,
                    $order_id,
                    $test_name,
                    max(1,(int)$count),
                    $delivery_address,
                    $ordered,
                    $delivery,
                    'pending',
                    $hospital
                ]);
                error_log("PatientSelfTestingOrders: Successfully inserted into Hospital Admin table. Rows affected: " . $insertHospital->rowCount());
            } else {
                error_log("PatientSelfTestingOrders: No Hospital Admin match found - order NOT inserted into Hospital Admin table");
            }

            return ['success'=>true,'order_id'=>(int)$order_id,'delivery_date'=>$delivery,'ordered_date'=>$ordered,'ngo_match_count'=>$ngoMatches,'hospital_match_count'=>$hospitalMatches];
        } catch(PDOException $e) {
            error_log("PatientSelfTestingOrders CREATE EXCEPTION: " . $e->getMessage());
            return ['success'=>false,'message'=>$e->getMessage()];
        }
    }

    public function cancelOrder($order_id, $patient_id) {
        try {
            $s = $this->pdo->prepare("UPDATE {$this->table} SET status='cancelled', updated_at=NOW()
                WHERE order_id=? AND patient_id=? AND status='pending'");
            $s->execute([$order_id, $patient_id]);
            return $s->rowCount() > 0
                ? ['success'=>true]
                : ['success'=>false,'message'=>'Order not found or already processed'];
        } catch(PDOException $e) { error_log($e->getMessage()); return ['success'=>false,'message'=>$e->getMessage()]; }
    }

    /**
     * Permanently delete a self-test order (hard delete)
     * Removes from both patient_selfTesting_orders and ngo_admins_testkit_orders
     * Only pending orders can be deleted (delivered/cancelled orders are preserved for records)
     */
    public function deleteOrder($order_id, $patient_id) {
        try {
            $this->pdo->beginTransaction();

            // Delete from NGO table (if exists, regardless of status)
            $stmtNgo = $this->pdo->prepare("DELETE FROM ngo_admins_testkit_orders WHERE order_id = ?");
            $stmtNgo->execute([$order_id]);
            $ngoDeleted = $stmtNgo->rowCount();

            // Delete from Hospital Admin table (if exists, regardless of status)
            $stmtHospital = $this->pdo->prepare("DELETE FROM hospital_admins_testkit_orders WHERE order_id = ?");
            $stmtHospital->execute([$order_id]);
            $hospitalDeleted = $stmtHospital->rowCount();

            // Delete from patient table only if still pending (can't delete delivered/cancelled)
            $stmtPatient = $this->pdo->prepare("DELETE FROM {$this->table} WHERE order_id = ? AND patient_id = ? AND status = 'pending'");
            $stmtPatient->execute([$order_id, $patient_id]);
            $patientDeleted = $stmtPatient->rowCount();

            $this->pdo->commit();

            if ($patientDeleted > 0) {
                error_log("PatientSelfTestingOrders: Deleted order_id=$order_id (patient rows: $patientDeleted, NGO rows: $ngoDeleted)");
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
            error_log("PatientSelfTestingOrders deleteOrder error: " . $e->getMessage());
            return ['success'=>false,'message'=>$e->getMessage()];
        }
    }
}
?>
