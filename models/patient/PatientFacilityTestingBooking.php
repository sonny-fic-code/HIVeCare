<?php
class PatientFacilityTestingBooking {
    private $pdo;
    private $table = 'patient_facilityTesting_booking';

    public function __construct($pdo) { $this->pdo = $pdo; }

    public function getBookings($patient_id) {
        try {
            $s = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE patient_id=? ORDER BY appointment_date DESC, appointment_time DESC");
            $s->execute([$patient_id]);
            return $s->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { error_log($e->getMessage()); return []; }
    }

    public function createBooking($patient_id, $data) {
        try {
            $s = $this->pdo->prepare("INSERT INTO {$this->table}
                (patient_id, test_name, hospital, district, appointment_date, appointment_time, status)
                VALUES (?,?,?,?,?,?,'booked')");
            $s->execute([
                $patient_id,
                $data['test_name'],
                $data['hospital'],
                $data['district'],
                $data['appointment_date'],
                $data['appointment_time'],
            ]);
            return ['success'=>true,'booking_id'=>(int)$this->pdo->lastInsertId()];
        } catch(PDOException $e) { error_log($e->getMessage()); return ['success'=>false,'message'=>$e->getMessage()]; }
    }

    public function cancelBooking($booking_id, $patient_id) {
        try {
            $s = $this->pdo->prepare("UPDATE {$this->table} SET status='cancelled', updated_at=NOW()
                WHERE booking_id=? AND patient_id=? AND status='booked'");
            $s->execute([$booking_id, $patient_id]);
            return $s->rowCount() > 0
                ? ['success'=>true]
                : ['success'=>false,'message'=>'Booking not found or already processed'];
        } catch(PDOException $e) { error_log($e->getMessage()); return ['success'=>false,'message'=>$e->getMessage()]; }
    }

    /**
     * Get total test booking count for a patient
     */
    public function getTestCount($patientId)
    {
        try {
            $s = $this->pdo->prepare("SELECT COUNT(*) as count FROM {$this->table} WHERE patient_id=?");
            $s->execute([$patientId]);
            $result = $s->fetch(PDO::FETCH_ASSOC);
            return $result['count'];
        } catch(PDOException $e) {
            error_log('Error fetching test count: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get total test booking count for an NGO (by hospital name)
     */
    public function getTestCountForNGO($ngoName)
    {
        try {
            $s = $this->pdo->prepare("SELECT COUNT(*) as count FROM {$this->table} WHERE hospital=?");
            $s->execute([$ngoName]);
            $result = $s->fetch(PDO::FETCH_ASSOC);
            return $result['count'];
        } catch(PDOException $e) {
            error_log('Error fetching test count for NGO: ' . $e->getMessage());
            return 0;
        }
    }
}
?>
