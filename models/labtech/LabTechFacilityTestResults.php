<?php
class LabTechFacilityTestResults {
    private $conn;
    private $table_name = 'lab_tech_facilitytest_results';

    public function __construct($pdo) {
        $this->conn = $pdo;
    }

    public function getAllResults() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getResultById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addResult($data) {
        if (!$this->conn) {
            throw new Exception('Database connection not available');
        }

        try {
            // Extract values to variables to avoid pass-by-reference issues
            $resultFile = $data['result_file'] ?? null;
            $status = $data['status'] ?? 'pending';

            $query = "INSERT INTO " . $this->table_name . " (patient_code, booking_id, sample_type, sample_date, result_file, status) VALUES (:patient_code, :booking_id, :sample_type, :sample_date, :result_file, :status)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':patient_code', $data['patient_code']);
            $stmt->bindParam(':booking_id', $data['booking_id']);
            $stmt->bindParam(':sample_type', $data['sample_type']);
            $stmt->bindParam(':sample_date', $data['sample_date']);
            $stmt->bindParam(':result_file', $resultFile);
            $stmt->bindParam(':status', $status);
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception('Database error creating result: ' . $e->getMessage());
        }
    }

    public function updateResult($id, $data) {
        // Extract values to variables to avoid pass-by-reference issues
        $resultFile = $data['result_file'] ?? null;

        $query = "UPDATE " . $this->table_name . " SET patient_code = :patient_code, booking_id = :booking_id, sample_type = :sample_type, sample_date = :sample_date, result_file = :result_file, status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':patient_code', $data['patient_code']);
        $stmt->bindParam(':booking_id', $data['booking_id']);
        $stmt->bindParam(':sample_type', $data['sample_type']);
        $stmt->bindParam(':sample_date', $data['sample_date']);
        $stmt->bindParam(':result_file', $resultFile);
        $stmt->bindParam(':status', $data['status']);
        return $stmt->execute();
    }

    public function deleteResult($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getStatistics() {
        $query = "SELECT
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent
        FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getResultCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function updateResultFile($id, $file_path) {
        $query = "UPDATE " . $this->table_name . " SET result_file = :result_file, status = 'completed' WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':result_file', $file_path);
        return $stmt->execute();
    }

    public function markAsSent($id) {
        $query = "UPDATE " . $this->table_name . " SET status = 'sent' WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>