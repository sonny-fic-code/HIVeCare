<?php

class LabTechFacilityTestSamples {
    private $conn;
    private $table_name = 'lab_tech_FacilityTest_samples';

    public function __construct($pdo) {
        $this->conn = $pdo;
    }

    public function getAllSamples() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSampleById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addSample($data) {
        if (!$this->conn) {
            throw new Exception('Database connection not available');
        }

        try {
            $query = "INSERT INTO " . $this->table_name . " (patient_code, booking_id, test_type, sample_date, status) VALUES (:patient_code, :booking_id, :test_type, :sample_date, :status)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':patient_code', $data['patient_code']);
            $stmt->bindParam(':booking_id', $data['booking_id']);
            $stmt->bindParam(':test_type', $data['test_type']);
            $stmt->bindParam(':sample_date', $data['sample_date']);
            $stmt->bindParam(':status', $data['status']);
            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            return false;
        } catch (PDOException $e) {
            throw new Exception('Database error: ' . $e->getMessage());
        }
    }

    public function updateSample($id, $data) {
        $query = "UPDATE " . $this->table_name . " SET patient_code = :patient_code, booking_id = :booking_id, test_type = :test_type, sample_date = :sample_date, status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':patient_code', $data['patient_code']);
        $stmt->bindParam(':booking_id', $data['booking_id']);
        $stmt->bindParam(':test_type', $data['test_type']);
        $stmt->bindParam(':sample_date', $data['sample_date']);
        $stmt->bindParam(':status', $data['status']);
        return $stmt->execute();
    }

    public function deleteSample($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getStatistics() {
        $query = "SELECT
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
        FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getSampleCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}
?>