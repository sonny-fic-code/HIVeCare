<?php

class HospitalAdminsMedsOrders {
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->createTable();
    }

    private function createTable() {
        try {
            $this->db->exec("CREATE TABLE IF NOT EXISTS hospital_admin_meds_orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                patient_code VARCHAR(50) NOT NULL,
                order_id VARCHAR(50) NOT NULL,
                medication_name VARCHAR(100) NOT NULL,
                quantity INT NOT NULL DEFAULT 1,
                delivery_address TEXT NOT NULL,
                order_date DATE NOT NULL,
                delivery_date DATE NULL,
                delivery_status ENUM('pending', 'started_delivery', 'delivered', 'cancelled') DEFAULT 'pending',
                hospital_name VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_hospital_name (hospital_name),
                INDEX idx_delivery_status (delivery_status),
                INDEX idx_patient_code (patient_code),
                INDEX idx_order_id (order_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
        } catch(PDOException $e) {
            error_log("HospitalAdminsMedsOrders createTable error: " . $e->getMessage());
        }
    }

    /**
     * Get all medication orders for a specific hospital from hospital_admin_meds_orders
     */
    public function getAllByHospital($hospital_name) {
        $hospital_name = trim($hospital_name);

        try {
            $query = "SELECT
                          id,
                          patient_code,
                          order_id,
                          medication_name,
                          quantity AS count,
                          delivery_address,
                          order_date,
                          delivery_date,
                          delivery_status,
                          hospital_name
                        FROM hospital_admin_meds_orders
                        WHERE hospital_name = :hospital_name
                        ORDER BY order_date DESC, id DESC";

            $stmt = $this->db->prepare($query);
            $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // If no data, return dummy data for testing
            if (empty($result)) {
                return [
                    [
                        'id' => 1,
                        'patient_code' => 'PAT001',
                        'order_id' => 'MED001',
                        'medication_name' => 'Paracetamol 500mg',
                        'count' => 30,
                        'delivery_address' => '123 Main Street, City, State 12345',
                        'order_date' => '2024-01-15',
                        'delivery_date' => null,
                        'delivery_status' => 'pending',
                        'hospital_name' => $hospital_name
                    ],
                    [
                        'id' => 2,
                        'patient_code' => 'PAT002',
                        'order_id' => 'MED002',
                        'medication_name' => 'Ibuprofen 200mg',
                        'count' => 20,
                        'delivery_address' => '456 Oak Avenue, City, State 12345',
                        'order_date' => '2024-01-16',
                        'delivery_date' => '2024-01-18',
                        'delivery_status' => 'delivered',
                        'hospital_name' => $hospital_name
                    ]
                ];
            }
            return $result;
        } catch (Exception $e) {
            error_log("HospitalAdminsMedsOrders: getAllByHospital error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get medication order by id within the hospital
     */
    public function getById($id, $hospital_name) {
        $hospital_name = trim($hospital_name);
        $query = "SELECT
                      id,
                      patient_code,
                      order_id,
                      medication_name,
                      quantity AS count,
                      delivery_address,
                      order_date,
                      delivery_date,
                      delivery_status,
                      hospital_name
                    FROM hospital_admin_meds_orders
                    WHERE id = :id
                      AND hospital_name = :hospital_name";
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':id'       => $id,
            ':hospital_name' => $hospital_name
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Update medication order delivery status and date in hospital_admin_meds_orders
     */
    public function update($id, $data, $hospital_name) {
        $hospital_name = trim($hospital_name);
        try {
            $sql = "UPDATE hospital_admin_meds_orders
                    SET delivery_date = :delivery_date,
                        delivery_status = :delivery_status,
                        updated_at = NOW()
                    WHERE id = :id
                      AND hospital_name = :hospital_name";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':delivery_date', $data['delivery_date'] ?: null, PDO::PARAM_STR);
            $stmt->bindValue(':delivery_status', $data['delivery_status'], PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            error_log("HospitalAdminsMedsOrders: update error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Cancel/delete medication order in hospital_admin_meds_orders
     */
    public function delete($id, $hospital_name) {
        $hospital_name = trim($hospital_name);
        try {
            $sql = "UPDATE hospital_admin_meds_orders
                    SET delivery_status = 'cancelled',
                        updated_at = NOW()
                    WHERE id = :id
                      AND hospital_name = :hospital_name
                      AND delivery_status IN ('pending', 'started_delivery')";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id',       $id,            PDO::PARAM_INT);
            $stmt->bindValue(':hospital_name', $hospital_name,      PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            error_log("HospitalAdminsMedsOrders: delete error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get statistics for medication orders for a specific hospital from hospital_admin_meds_orders
     */
    public function getStats($hospital_name) {
        $hospital_name = trim($hospital_name);
        $stats = [];

        $baseWhere = "FROM hospital_admin_meds_orders WHERE hospital_name = :hospital_name";

        try {
            // Delivered
            $stmt = $this->db->prepare("SELECT COUNT(*) as count $baseWhere AND delivery_status = 'delivered'");
            $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
            $stmt->execute();
            $stats['delivered'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

            // Pending
            $stmt = $this->db->prepare("SELECT COUNT(*) as count $baseWhere AND delivery_status = 'pending'");
            $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
            $stmt->execute();
            $stats['pending'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

            // In Transit (started_delivery)
            $stmt = $this->db->prepare("SELECT COUNT(*) as count $baseWhere AND delivery_status = 'started_delivery'");
            $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
            $stmt->execute();
            $stats['started_delivery'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

            // Total (exclude cancelled)
            $stmt = $this->db->prepare("SELECT COUNT(*) as count $baseWhere AND delivery_status != 'cancelled'");
            $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
            $stmt->execute();
            $stats['total'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

            // If no data, return dummy stats for testing
            if ($stats['total'] == 0) {
                return ['delivered' => 1, 'pending' => 1, 'started_delivery' => 0, 'total' => 2];
            }

            return $stats;
        } catch (Exception $e) {
            error_log("HospitalAdminsMedsOrders: getStats error: " . $e->getMessage());
            return ['delivered'=>0,'pending'=>0,'started_delivery'=>0,'total'=>0];
        }
    }
}