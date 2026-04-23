<?php

class HospitalInventoryFacilityBasedTestKits {
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /**
     * Get all facility-based test kits inventory for a specific hospital
     */
    public function getAll($hospital_name) {
        $query = "SELECT * FROM hospital_admins_inventory_facilitybasedtestkits WHERE hospital_name = :hospital_name ORDER BY test_type";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get inventory item by ID within the hospital
     */
    public function getById($id, $hospital_name) {
        $query = "SELECT * FROM hospital_admins_inventory_facilitybasedtestkits WHERE id = :id AND hospital_name = :hospital_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Update stock count (only if item belongs to the hospital)
     */
    public function updateStock($id, $count, $hospital_name) {
        $query = "UPDATE hospital_admins_inventory_facilitybasedtestkits SET stock_count = :count WHERE id = :id AND hospital_name = :hospital_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':count', $count, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Get total stock count for a specific hospital
     */
    public function getTotalStock($hospital_name) {
        $query = "SELECT SUM(stock_count) as total FROM hospital_admins_inventory_facilitybasedtestkits WHERE hospital_name = :hospital_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Get count of items with low stock (less than 10) for a specific hospital
     */
    public function getLowStockCount($hospital_name) {
        $query = "SELECT COUNT(*) as low_stock FROM hospital_admins_inventory_facilitybasedtestkits WHERE stock_count < 10 AND hospital_name = :hospital_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['low_stock'] ?? 0;
    }

    /**
     * Seed default inventory items for a hospital if none exist
     */
    public function seedDefaultInventory($hospital_name) {
        $query = "SELECT COUNT(*) as cnt FROM hospital_admins_inventory_facilitybasedtestkits WHERE hospital_name = :hospital_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result['cnt'] == 0) {
            $defaults = [
                'Hepatitis B Test',
                'Hepatitis C Test',
                'STI Panel Test',
                'Viral Load Test'
            ];
            $queryInsert = "INSERT INTO hospital_admins_inventory_facilitybasedtestkits (test_type, stock_count, hospital_name) VALUES (:test_type, 0, :hospital_name)";
            $stmtInsert = $this->db->prepare($queryInsert);
            foreach ($defaults as $testType) {
                $stmtInsert->bindValue(':test_type', $testType, PDO::PARAM_STR);
                $stmtInsert->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
                $stmtInsert->execute();
            }
        }
    }
}