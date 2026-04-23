<?php
/**
 * CounsellorNotes Model
 * Handles consultation notes for counsellor sessions
 */
class CounsellorNotes {
    private $pdo;
    private $table = 'counsellor_notes';

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Get total notes count for a counsellor
     */
    public function getNoteCount($counsellorId)
    {
        try {
            $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE counsellor_id = :counsellor_id";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':counsellor_id', $counsellorId, PDO::PARAM_INT);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result['count'] : 0;
        }
        catch (Exception $e) {
            error_log('Error fetching note count: ' . $e->getMessage());
            return 0;
        }
    }

    /** Get all notes for a counsellor (joined with patient info) */
    public function getNotesByCounsellor($counsellor_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT cn.*,
                       p.patient_code,
                       c.full_name AS counsellor_name
                FROM {$this->table} cn
                JOIN patients p ON cn.patient_id = p.patient_id
                JOIN counsellors c ON cn.counsellor_id = c.counsellor_id
                WHERE cn.counsellor_id = ?
                ORDER BY cn.appointment_date DESC, cn.appointment_time DESC
            ");
            $stmt->execute([$counsellor_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("CounsellorNotes::getNotesByCounsellor – " . $e->getMessage());
            return [];
        }
    }

    /** Get a single note by ID */
    public function getNoteById($note_id, $counsellor_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT cn.*,
                       p.patient_code,
                       c.full_name AS counsellor_name
                FROM {$this->table} cn
                JOIN patients p ON cn.patient_id = p.patient_id
                JOIN counsellors c ON cn.counsellor_id = c.counsellor_id
                WHERE cn.note_id = ? AND cn.counsellor_id = ?
            ");
            $stmt->execute([$note_id, $counsellor_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("CounsellorNotes::getNoteById – " . $e->getMessage());
            return false;
        }
    }

    /** Create a blank note entry when a session is booked */
    public function createBlankNote($counsellor_id, $patient_id, $appointment_date, $appointment_time, $appointment_id = null) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO {$this->table}
                    (counsellor_id, patient_id, appointment_id, appointment_date, appointment_time)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$counsellor_id, $patient_id, $appointment_id, $appointment_date, $appointment_time]);
            return (int)$this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("CounsellorNotes::createBlankNote – " . $e->getMessage());
            return false;
        }
    }

    /** Save/update note fields */
    public function saveNote($note_id, $counsellor_id, $data) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE {$this->table}
                SET session_purpose      = ?,
                    emotional_state      = ?,
                    risk_assessment      = ?,
                    discussion_summary   = ?,
                    guidance_given       = ?,
                    coping_strategies    = ?,
                    referral             = ?,
                    follow_up_plan       = ?,
                    updated_at           = NOW()
                WHERE note_id = ? AND counsellor_id = ?
            ");
            $stmt->execute([
                $data['session_purpose']      ?? null,
                $data['emotional_state']      ?? null,
                $data['risk_assessment']      ?? null,
                $data['discussion_summary']   ?? null,
                $data['guidance_given']       ?? null,
                $data['coping_strategies']    ?? null,
                $data['referral']             ?? null,
                $data['follow_up_plan']       ?? null,
                $note_id,
                $counsellor_id,
            ]);
            return $stmt->rowCount() >= 0;
        } catch (PDOException $e) {
            error_log("CounsellorNotes::saveNote – " . $e->getMessage());
            return false;
        }
    }

    /** Delete a note */
    public function deleteNote($note_id, $counsellor_id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE note_id = ? AND counsellor_id = ?");
            $stmt->execute([$note_id, $counsellor_id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("CounsellorNotes::deleteNote – " . $e->getMessage());
            return false;
        }
    }
}
?>