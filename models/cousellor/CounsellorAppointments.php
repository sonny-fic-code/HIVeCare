<?php

require_once '../../config/database.php';

class CounsellorAppointments {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Get all counselling sessions for a counsellor
     */
    public function getAppointmentsByCounsellor($counsellor_id) {
        try {
            $stmt = $this->pdo->prepare("SELECT
                pcs.session_id as appointment_id,
                pcs.session_date as appointment_date,
                pcs.session_time as appointment_time,
                pcs.status,
                pcs.mode,
                '' as reason,
                pcs.created_at,
                pcs.updated_at,
                p.patient_code,
                pcs.video_link,
                pcs.callback_number
            FROM patient_counselling_sessions pcs
            JOIN patients p ON pcs.patient_id = p.patient_id
            WHERE pcs.counsellor_id = ?
            ORDER BY pcs.session_date DESC, pcs.session_time DESC");

            $stmt->execute([$counsellor_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error fetching counselling sessions: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get total counselling session count for a counsellor
     */
    public function getSessionCount($counsellorId)
    {
        try {
            $query = "SELECT COUNT(*) as count FROM patient_counselling_sessions WHERE counsellor_id = :counsellor_id";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':counsellor_id', $counsellorId, PDO::PARAM_INT);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result['count'] : 0;
        }
        catch (Exception $e) {
            error_log('Error fetching session count: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get counselling session statistics for a counsellor
     */
    public function getAppointmentStatistics($counsellor_id) {
        try {
            $today = date('Y-m-d');

            $stmt = $this->pdo->prepare("SELECT
                (SELECT COUNT(*) FROM patient_counselling_sessions WHERE counsellor_id = ? AND session_date = ? AND status = 'scheduled') as today,
                (SELECT COUNT(*) FROM patient_counselling_sessions WHERE counsellor_id = ? AND session_date > ? AND status = 'scheduled') as upcoming,
                (SELECT COUNT(*) FROM patient_counselling_sessions WHERE counsellor_id = ? AND status = 'completed') as completed,
                (SELECT COUNT(*) FROM patient_counselling_sessions WHERE counsellor_id = ? AND status IN ('cancelled', 'no-show')) as cancelled
            ");

            $stmt->execute([$counsellor_id, $today, $counsellor_id, $today, $counsellor_id, $counsellor_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error fetching counselling session statistics: " . $e->getMessage());
            return [
                'today' => 0,
                'upcoming' => 0,
                'completed' => 0,
                'cancelled' => 0
            ];
        }
    }

    /**
     * Get appointments by status
     */
    public function getAppointmentsByStatus($counsellor_id, $status) {
        try {
            $stmt = $this->pdo->prepare("SELECT
                ca.appointment_id,
                ca.appointment_date,
                ca.appointment_time,
                ca.status,
                ca.mode,
                ca.reason,
                ca.created_at,
                ca.updated_at,
                p.patient_code
            FROM counsellor_appointments ca
            JOIN patients p ON ca.patient_id = p.patient_id
            WHERE ca.counsellor_id = ? AND ca.status = ?
            ORDER BY ca.appointment_date DESC, ca.appointment_time DESC");

            $stmt->execute([$counsellor_id, $status]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error fetching appointments by status: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get appointments for a specific date
     */
    public function getAppointmentsByDate($counsellor_id, $date) {
        try {
            $stmt = $this->pdo->prepare("SELECT
                ca.appointment_id,
                ca.appointment_date,
                ca.appointment_time,
                ca.status,
                ca.mode,
                ca.reason,
                ca.created_at,
                ca.updated_at,
                p.patient_code
            FROM counsellor_appointments ca
            JOIN patients p ON ca.patient_id = p.patient_id
            WHERE ca.counsellor_id = ? AND ca.appointment_date = ?
            ORDER BY ca.appointment_time ASC");

            $stmt->execute([$counsellor_id, $date]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error fetching appointments by date: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update counselling session status
     */
    public function updateAppointmentStatus($session_id, $status) {
        try {
            $stmt = $this->pdo->prepare("UPDATE patient_counselling_sessions
                                       SET status = ?, updated_at = NOW()
                                       WHERE session_id = ?");

            return $stmt->execute([$status, $session_id]);

        } catch (PDOException $e) {
            error_log("Error updating counselling session status: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete counselling session
     */
    public function deleteAppointment($session_id, $counsellor_id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM patient_counselling_sessions
                                       WHERE session_id = ? AND counsellor_id = ?");

            return $stmt->execute([$session_id, $counsellor_id]);

        } catch (PDOException $e) {
            error_log("Error deleting counselling session: " . $e->getMessage());
            return false;
        }
    }
}