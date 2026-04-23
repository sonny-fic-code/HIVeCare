<?php
class PatientFacilitybasedtestResults {
    private $pdo;
    private $table = 'patient_facilitybasedtest_results';

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Create table if not exists
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS {$this->table} (
                id INT PRIMARY KEY AUTO_INCREMENT,
                patient_id INT NOT NULL,
                booking_id VARCHAR(100) NOT NULL,
                sample_type VARCHAR(100) NOT NULL,
                sample_date DATE NOT NULL,
                result_file VARCHAR(255),
                status ENUM('pending', 'completed', 'sent') DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");
            // Ensure patient_id column exists (in case table was created without it)
            try {
                $stmt = $this->pdo->query("SELECT patient_id FROM {$this->table} LIMIT 1");
            } catch (PDOException $e) {
                // Column doesn't exist, add it
                $this->pdo->exec("ALTER TABLE {$this->table} ADD COLUMN patient_id INT NOT NULL");
            }
            $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_patient ON {$this->table} (patient_id)");
            error_log("PatientFacilitybasedtestResults table created/verified");
        } catch (PDOException $e) {
            error_log("Failed to create PatientFacilitybasedtestResults table: " . $e->getMessage());
        }
    }

    public function getResults($patient_id) {
        try {
            $s = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE patient_id=? ORDER BY sample_date DESC, created_at DESC");
            $s->execute([$patient_id]);
            return $s->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { error_log($e->getMessage()); return []; }
    }

    public function getResultById($id, $patient_id) {
        try {
            $s = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id=? AND patient_id=?");
            $s->execute([$id, $patient_id]);
            return $s->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { error_log($e->getMessage()); return false; }
    }

    public function createResult($patient_id, $booking_id, $sample_type, $sample_date, $result_file) {
        try {
            $s = $this->pdo->prepare("INSERT INTO {$this->table} (patient_id, booking_id, sample_type, sample_date, result_file, status) VALUES (?, ?, ?, ?, ?, 'completed')");
            $s->execute([(int)$patient_id, $booking_id, $sample_type, $sample_date, $result_file]);
            return true;
        } catch(PDOException $e) {
            error_log('PatientFacilitybasedtestResults createResult exception: ' . $e->getMessage());
            return $e->getMessage();
        }
    }

    public function deleteResult($id, $patient_id) {
        try {
            // Get the result file path before deleting
            $stmt = $this->pdo->prepare("SELECT result_file FROM {$this->table} WHERE id = ? AND patient_id = ?");
            $stmt->execute([$id, $patient_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result && $result['result_file']) {
                // Delete the file if it exists
                $filePath = $_SERVER['DOCUMENT_ROOT'] . '/project/uploads/results/' . $result['result_file'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            // Delete the record
            $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = ? AND patient_id = ?");
            $stmt->execute([$id, $patient_id]);
            return $stmt->rowCount() > 0;
        } catch(PDOException $e) {
            error_log('PatientFacilitybasedtestResults deleteResult exception: ' . $e->getMessage());
            return false;
        }
    }
}