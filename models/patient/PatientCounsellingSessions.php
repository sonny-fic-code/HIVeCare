<?php
/**
 * PatientCounsellingSessions Model
 * Handles patient-counsellor session management
 */

class PatientCounsellingSessions
{
    private $db;
    private $table = "patient_counselling_sessions";

    public function __construct($db)
    {
        $this->db = $db;
    }

    /** Get all sessions for a patient */
    public function getPatientSessions($patientId)
    {
        try {
            $query = "SELECT
                        pcs.session_id,
                        pcs.patient_id,
                        pcs.counsellor_id,
                        pcs.session_date,
                        pcs.session_time,
                        pcs.mode,
                        pcs.video_link,
                        pcs.callback_number,
                        pcs.status,
                        pcs.created_at,
                        pcs.updated_at,
                        c.full_name  AS counsellor_name,
                        c.specialization,
                        c.workplace
                      FROM {$this->table} pcs
                      JOIN counsellors c ON pcs.counsellor_id = c.counsellor_id
                      WHERE pcs.patient_id = :patient_id
                      ORDER BY pcs.session_date DESC, pcs.session_time DESC";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Error fetching counselling sessions: ' . $e->getMessage());
            return false;
        }
    }

    /** Get session statistics for a patient */
    public function getSessionStatistics($patientId)
    {
        try {
            $query = "SELECT
                        COUNT(CASE WHEN status = 'scheduled'  THEN 1 END) AS upcoming,
                        COUNT(CASE WHEN status = 'completed'  THEN 1 END) AS completed,
                        COUNT(CASE WHEN status = 'cancelled'  THEN 1 END) AS cancelled,
                        COUNT(CASE WHEN status = 'no-show'   THEN 1 END) AS no_show
                      FROM {$this->table}
                      WHERE patient_id = :patient_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Error fetching counselling session statistics: ' . $e->getMessage());
            return false;
        }
    }

    /** Get all active counsellors */
    public function getActiveCounsellors()
    {
        try {
            $query = "SELECT counsellor_id, full_name, specialization, workplace
                      FROM counsellors
                      WHERE status = 'active' OR status = 'pending'
                      ORDER BY full_name";

            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Error fetching counsellors: ' . $e->getMessage());
            return false;
        }
    }

    /** Get counsellors filtered by problem area / specialization keyword */
    public function getCounsellorsBySpecialization($keyword)
    {
        try {
            $query = "SELECT counsellor_id, full_name, specialization, workplace
                      FROM counsellors
                      WHERE (status = 'active' OR status = 'pending')
                        AND specialization LIKE :kw
                      ORDER BY full_name";

            $stmt = $this->db->prepare($query);
            $stmt->bindValue(':kw', '%' . $keyword . '%', PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Error fetching counsellors by spec: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get counsellors by problem area label (matches against specialization LIKE).
     * Falls back to all active counsellors when area is 'other' or empty.
     */
    public function getCounsellorsByArea($area)
    {
        try {
            // Map UI labels to DB keyword fragments
            $areaMap = [
                'hiv'         => 'HIV',
                'mental'      => 'Mental',
                'emotional'   => 'Emotional',
                'psychological' => 'Psychological',
                'crisis'      => 'Crisis',
                'family'      => 'Family',
                'other'       => null,
            ];

            $keyword = $areaMap[$area] ?? null;

            if ($keyword === null) {
                // For 'other' or unknown areas return all active counsellors
                return $this->getActiveCounsellors();
            }

            $query = "SELECT counsellor_id, full_name, specialization, workplace
                      FROM counsellors
                      WHERE (status = 'active' OR status = 'pending')
                        AND specialization LIKE :kw
                      ORDER BY full_name";

            $stmt = $this->db->prepare($query);
            $stmt->bindValue(':kw', '%' . $keyword . '%', PDO::PARAM_STR);
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // If no exact-match counsellors, return all (so the step is never empty)
            if (empty($results)) {
                return $this->getActiveCounsellors();
            }
            return $results;
        } catch (Exception $e) {
            error_log('Error fetching counsellors by area: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get available time slots for a counsellor on a given date.
     * Reads from counsellor_availability (keyed by availability_date + start_time)
     * and subtracts already-booked sessions.
     */
    public function getAvailableTimeSlots($counsellorId, $sessionDate)
    {
        try {
            // 1. Fetch all 'available' slots on that specific date
            $availQuery = "SELECT start_time
                           FROM counsellor_availability
                           WHERE counsellor_id = :cid
                             AND availability_date = :adate
                             AND status = 'available'
                           ORDER BY start_time";

            $availStmt = $this->db->prepare($availQuery);
            $availStmt->bindParam(':cid',   $counsellorId, PDO::PARAM_INT);
            $availStmt->bindParam(':adate', $sessionDate);
            $availStmt->execute();
            $availableSlots = $availStmt->fetchAll(PDO::FETCH_COLUMN);

            if (empty($availableSlots)) {
                return [];
            }

            // 2. Fetch already-booked slots for this counsellor on this date
            $bookedQuery = "SELECT session_time
                            FROM {$this->table}
                            WHERE counsellor_id = :cid
                              AND session_date  = :date
                              AND status NOT IN ('cancelled','no-show')";

            $bookedStmt = $this->db->prepare($bookedQuery);
            $bookedStmt->bindParam(':cid',  $counsellorId, PDO::PARAM_INT);
            $bookedStmt->bindParam(':date', $sessionDate);
            $bookedStmt->execute();
            $bookedSlots = $bookedStmt->fetchAll(PDO::FETCH_COLUMN);

            // 3. Return the difference
            $freeSlots = array_values(array_diff($availableSlots, $bookedSlots));
            sort($freeSlots);
            return $freeSlots;
        } catch (Exception $e) {
            error_log('Error fetching counsellor time slots: ' . $e->getMessage());
            return false;
        }
    }

    /** Get a single session by ID (patient ownership enforced) */
    public function getSessionById($sessionId, $patientId)
    {
        try {
            $query = "SELECT pcs.*, c.full_name AS counsellor_name
                      FROM {$this->table} pcs
                      JOIN counsellors c ON pcs.counsellor_id = c.counsellor_id
                      WHERE pcs.session_id = :session_id
                        AND pcs.patient_id = :patient_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':session_id',  $sessionId,  PDO::PARAM_INT);
            $stmt->bindParam(':patient_id',  $patientId,  PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Error fetching counselling session by ID: ' . $e->getMessage());
            return false;
        }
    }

    /** Book a new session */
    public function createSession($patientId, $counsellorId, $sessionDate, $sessionTime, $mode, $videoLink = null, $callbackNumber = null)
    {
        try {
            // Prevent double-booking the same counsellor slot
            $check = "SELECT COUNT(*) FROM {$this->table}
                      WHERE counsellor_id = :cid AND session_date = :date AND session_time = :time
                        AND status NOT IN ('cancelled','no-show')";
            $chkStmt = $this->db->prepare($check);
            $chkStmt->bindParam(':cid',  $counsellorId, PDO::PARAM_INT);
            $chkStmt->bindParam(':date', $sessionDate);
            $chkStmt->bindParam(':time', $sessionTime);
            $chkStmt->execute();
            if ($chkStmt->fetchColumn() > 0) {
                return ['success' => false, 'message' => 'This time slot is already booked'];
            }

            $query = "INSERT INTO {$this->table}
                        (patient_id, counsellor_id, session_date, session_time, mode, video_link, callback_number, status)
                      VALUES
                        (:patient_id, :counsellor_id, :session_date, :session_time, :mode, :video_link, :callback_number, 'scheduled')";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':patient_id',      $patientId,      PDO::PARAM_INT);
            $stmt->bindParam(':counsellor_id',   $counsellorId,   PDO::PARAM_INT);
            $stmt->bindParam(':session_date',    $sessionDate);
            $stmt->bindParam(':session_time',    $sessionTime);
            $stmt->bindParam(':mode',            $mode);
            $stmt->bindParam(':video_link',      $videoLink);
            $stmt->bindParam(':callback_number', $callbackNumber);

            if ($stmt->execute()) {
                $sessionId = $this->db->lastInsertId();
                // Create a corresponding note entry
                $noteQuery = "INSERT INTO counsellor_notes
                                (counsellor_id, patient_id, appointment_id, appointment_date, appointment_time)
                              VALUES
                                (:counsellor_id, :patient_id, :appointment_id, :appointment_date, :appointment_time)";
                $noteStmt = $this->db->prepare($noteQuery);
                $noteStmt->bindParam(':counsellor_id',   $counsellorId,   PDO::PARAM_INT);
                $noteStmt->bindParam(':patient_id',      $patientId,      PDO::PARAM_INT);
                $noteStmt->bindParam(':appointment_id',  $sessionId,      PDO::PARAM_INT);
                $noteStmt->bindParam(':appointment_date', $sessionDate);
                $noteStmt->bindParam(':appointment_time', $sessionTime);
                $noteStmt->execute(); // Note: If this fails, session is still created, but we log it
                return ['success' => true, 'message' => 'Session booked successfully'];
            }
            return ['success' => false, 'message' => 'Failed to book session'];
        } catch (Exception $e) {
            error_log('Error creating counselling session: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error occurred'];
        }
    }

    /** Update an existing scheduled session */
    public function updateSession($sessionId, $patientId, $sessionDate, $sessionTime, $mode, $videoLink = null, $callbackNumber = null)
    {
        try {
            // Verify ownership & schedulable status
            $own = "SELECT session_id, counsellor_id FROM {$this->table}
                    WHERE session_id = :sid AND patient_id = :pid AND status = 'scheduled'";
            $ownStmt = $this->db->prepare($own);
            $ownStmt->bindParam(':sid', $sessionId, PDO::PARAM_INT);
            $ownStmt->bindParam(':pid', $patientId, PDO::PARAM_INT);
            $ownStmt->execute();
            $existing = $ownStmt->fetch(PDO::FETCH_ASSOC);
            if (!$existing) {
                return ['success' => false, 'message' => 'Session not found or cannot be edited'];
            }

            $counsellorId = $existing['counsellor_id'];

            // Check the new slot isn't taken by another session
            $slotChk = "SELECT COUNT(*) FROM {$this->table}
                        WHERE counsellor_id = :cid AND session_date = :date AND session_time = :time
                          AND status NOT IN ('cancelled','no-show')
                          AND session_id != :sid";
            $slotStmt = $this->db->prepare($slotChk);
            $slotStmt->bindParam(':cid',  $counsellorId, PDO::PARAM_INT);
            $slotStmt->bindParam(':date', $sessionDate);
            $slotStmt->bindParam(':time', $sessionTime);
            $slotStmt->bindParam(':sid',  $sessionId,    PDO::PARAM_INT);
            $slotStmt->execute();
            if ($slotStmt->fetchColumn() > 0) {
                return ['success' => false, 'message' => 'This time slot is already booked by another patient'];
            }

            $query = "UPDATE {$this->table}
                      SET session_date    = :session_date,
                          session_time    = :session_time,
                          mode            = :mode,
                          video_link      = :video_link,
                          callback_number = :callback_number,
                          updated_at      = CURRENT_TIMESTAMP
                      WHERE session_id = :session_id AND patient_id = :patient_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':session_date',    $sessionDate);
            $stmt->bindParam(':session_time',    $sessionTime);
            $stmt->bindParam(':mode',            $mode);
            $stmt->bindParam(':video_link',      $videoLink);
            $stmt->bindParam(':callback_number', $callbackNumber);
            $stmt->bindParam(':session_id',      $sessionId,  PDO::PARAM_INT);
            $stmt->bindParam(':patient_id',      $patientId,  PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Session updated successfully'];
            }
            return ['success' => false, 'message' => 'Failed to update session'];
        } catch (Exception $e) {
            error_log('Error updating counselling session: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error occurred'];
        }
    }

    /** Hard-delete a session row */
    public function deleteSession($sessionId, $patientId)
    {
        try {
            $query = "DELETE FROM {$this->table}
                      WHERE session_id = :session_id AND patient_id = :patient_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':session_id', $sessionId, PDO::PARAM_INT);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return ['success' => true,  'message' => 'Session deleted successfully'];
            }
            return ['success' => false, 'message' => 'Session not found or permission denied'];
        } catch (Exception $e) {
            error_log('Error deleting counselling session: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error occurred'];
        }
    }

    /**
     * Get total session count for a patient
     */
    public function getSessionCount($patientId)
    {
        try {
            $query = "SELECT COUNT(*) as count FROM {$this->table}
                      WHERE patient_id = :patient_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'];
        }
        catch (Exception $e) {
            error_log('Error fetching session count: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get total session count for counsellors in an NGO
     */
    public function getSessionCountForNGO($ngoName)
    {
        try {
            $query = "SELECT COUNT(*) as count FROM {$this->table} pcs
                      JOIN counsellors c ON pcs.counsellor_id = c.counsellor_id
                      WHERE c.workplace = :ngo_name";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':ngo_name', $ngoName, PDO::PARAM_STR);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'];
        }
        catch (Exception $e) {
            error_log('Error fetching session count for NGO: ' . $e->getMessage());
            return 0;
        }
    }
}
?>
