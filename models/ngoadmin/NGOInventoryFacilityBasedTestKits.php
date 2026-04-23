<?php

class NGOInventoryFacilityBasedTestKits {
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /**
     * Get all facility based test kits inventory for a specific NGO
     */
    public function getAll($ngo_name) {
        $query = "SELECT * FROM ngo_admins_inventory_facilityBasedTestKits WHERE ngo_name = :ngo_name ORDER BY test_type";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ngo_name', $ngo_name, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get inventory item by ID within the NGO
     */
    public function getById($id, $ngo_name) {
        $query = "SELECT * FROM ngo_admins_inventory_facilityBasedTestKits WHERE id = :id AND ngo_name = :ngo_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':ngo_name', $ngo_name, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Update stock count (only if item belongs to the NGO)
     */
    public function updateStock($id, $count, $ngo_name) {
        $query = "UPDATE ngo_admins_inventory_facilityBasedTestKits SET stock_count = :count WHERE id = :id AND ngo_name = :ngo_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':count', $count, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':ngo_name', $ngo_name, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Get total stock count for a specific NGO
     */
    public function getTotalStock($ngo_name) {
        $query = "SELECT SUM(stock_count) as total FROM ngo_admins_inventory_facilityBasedTestKits WHERE ngo_name = :ngo_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ngo_name', $ngo_name, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Get count of items with low stock (less than 10) for a specific NGO
     */
    public function getLowStockCount($ngo_name) {
        $query = "SELECT COUNT(*) as low_stock FROM ngo_admins_inventory_facilityBasedTestKits WHERE stock_count < 10 AND ngo_name = :ngo_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ngo_name', $ngo_name, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['low_stock'] ?? 0;
    }

    /**
     * Seed default inventory items for an NGO if none exist
     */
    public function seedDefaultInventory($ngo_name) {
        $query = "SELECT COUNT(*) as cnt FROM ngo_admins_inventory_facilityBasedTestKits WHERE ngo_name = :ngo_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ngo_name', $ngo_name, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result['cnt'] == 0) {
            $defaults = [
                'viral load testing',
                'STI testing',
                'Hep B testing',
                'Hep C testing'
            ];
            $queryInsert = "INSERT INTO ngo_admins_inventory_facilityBasedTestKits (test_type, stock_count, ngo_name) VALUES (:test_type, 0, :ngo_name)";
            $stmtInsert = $this->db->prepare($queryInsert);
            foreach ($defaults as $testType) {
                $stmtInsert->bindValue(':test_type', $testType, PDO::PARAM_STR);
                $stmtInsert->bindValue(':ngo_name', $ngo_name, PDO::PARAM_STR);
                $stmtInsert->execute();
            }
        }
    }
}
