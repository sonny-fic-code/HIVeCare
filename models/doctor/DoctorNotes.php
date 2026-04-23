<?php
/**
 * DoctorNotes Model
 * Handles consultation notes for doctor appointments
 */
class DoctorNotes {
    private $pdo;
    private $table = 'doctor_notes';

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->createPrescriptionTable();
    }

    private function createPrescriptionTable() {
        try {
            $this->pdo->exec("
                CREATE TABLE IF NOT EXISTS patient_prescription_records (
                    id int(11) NOT NULL AUTO_INCREMENT,
                    appointment_id int(11) NOT NULL,
                    patient_id int(11) NOT NULL,
                    doctor_name varchar(255) NOT NULL,
                    appointment_date date NOT NULL,
                    appointment_time time NOT NULL,
                    prescription_text text NOT NULL,
                    created_at timestamp NOT NULL DEFAULT current_timestamp(),
                    updated_at timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                    PRIMARY KEY (id),
                    KEY appointment_id (appointment_id),
                    KEY patient_id (patient_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            // Add patient_id column if it doesn't exist (for existing tables)
            $this->pdo->exec("ALTER TABLE patient_prescription_records ADD COLUMN IF NOT EXISTS patient_id int(11) NOT NULL AFTER appointment_id");
            $this->pdo->exec("ALTER TABLE patient_prescription_records ADD KEY IF NOT EXISTS patient_id (patient_id)");
        } catch (PDOException $e) {
            error_log("DoctorNotes::createPrescriptionTable – " . $e->getMessage());
        }
    }

    /** Get all notes for a doctor (joined with patient info) */
    public function getNotesByDoctor($doctor_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT dn.*,
                       p.patient_code,
                       d.full_name AS doctor_name
                FROM {$this->table} dn
                JOIN patients p ON dn.patient_id = p.patient_id
                JOIN doctors  d ON dn.doctor_id  = d.doctor_id
                WHERE dn.doctor_id = ?
                ORDER BY dn.appointment_date DESC, dn.appointment_time DESC
            ");
            $stmt->execute([$doctor_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("DoctorNotes::getNotesByDoctor – " . $e->getMessage());
            return [];
        }
    }

    /** Get a single note by ID */
    public function getNoteById($note_id, $doctor_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT dn.*,
                       p.patient_code,
                       d.full_name AS doctor_name
                FROM {$this->table} dn
                JOIN patients p ON dn.patient_id = p.patient_id
                JOIN doctors  d ON dn.doctor_id  = d.doctor_id
                WHERE dn.note_id = ? AND dn.doctor_id = ?
            ");
            $stmt->execute([$note_id, $doctor_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("DoctorNotes::getNoteById – " . $e->getMessage());
            return false;
        }
    }

    /** Create a blank note entry when an appointment is booked */
    public function createBlankNote($doctor_id, $patient_id, $appointment_date, $appointment_time, $appointment_id = null) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO {$this->table}
                    (doctor_id, patient_id, appointment_id, appointment_date, appointment_time)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$doctor_id, $patient_id, $appointment_id, $appointment_date, $appointment_time]);
            return (int)$this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("DoctorNotes::createBlankNote – " . $e->getMessage());
            return false;
        }
    }

    /** Save/update note fields */
    public function saveNote($note_id, $doctor_id, $data) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE {$this->table}
                SET chief_complaint       = ?,
                    symptoms_observations = ?,
                    test_results          = ?,
                    diagnosis             = ?,
                    prescription          = ?,
                    follow_up_plan        = ?,
                    updated_at            = NOW()
                WHERE note_id = ? AND doctor_id = ?
            ");
            $stmt->execute([
                $data['chief_complaint']       ?? null,
                $data['symptoms_observations'] ?? null,
                $data['test_results']          ?? null,
                $data['diagnosis']             ?? null,
                $data['prescription']          ?? null,
                $data['follow_up_plan']        ?? null,
                $note_id,
                $doctor_id,
            ]);
            return $stmt->rowCount() >= 0;
        } catch (PDOException $e) {
            error_log("DoctorNotes::saveNote – " . $e->getMessage());
            return false;
        }
    }

    /** Delete a note */
    public function deleteNote($note_id, $doctor_id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE note_id = ? AND doctor_id = ?");
            $stmt->execute([$note_id, $doctor_id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("DoctorNotes::deleteNote – " . $e->getMessage());
            return false;
        }
    }

    /** Send prescription to patient by inserting into patient_prescription_records */
    public function sendToPatient($note_id, $doctor_id) {
        try {
            // Get the note details
            $note = $this->getNoteById($note_id, $doctor_id);
            if (!$note || empty($note['prescription'])) {
                return false; // No prescription to send
            }

            // Insert into patient_prescription_records
            $stmt = $this->pdo->prepare("
                INSERT INTO patient_prescription_records
                    (appointment_id, patient_id, doctor_name, appointment_date, appointment_time, prescription_text)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $note['appointment_id'],
                $note['patient_id'],
                $note['doctor_name'],
                $note['appointment_date'],
                $note['appointment_time'],
                $note['prescription']
            ]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("DoctorNotes::sendToPatient – " . $e->getMessage());
            return false;
        }
    }
}
?>
