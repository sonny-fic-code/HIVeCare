<?php

require_once '../../config/database.php';

class DoctorAppointments {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Get all appointments for a doctor
     */
    public function getAppointmentsByDoctor($doctor_id) {
        try {
            $stmt = $this->pdo->prepare("SELECT 
                da.appointment_id,
                da.appointment_date,
                da.appointment_time,
                da.status,
                da.mode,
                da.reason,
                da.created_at,
                da.updated_at,
                p.patient_code,
                pda.video_link,
                pda.callback_number
            FROM doctor_appointments da
            JOIN patients p ON da.patient_id = p.patient_id
            LEFT JOIN patient_doctor_appointments pda
                ON  pda.doctor_id        = da.doctor_id
                AND pda.patient_id       = da.patient_id
                AND pda.appointment_date = da.appointment_date
                AND pda.appointment_time = da.appointment_time
            WHERE da.doctor_id = ?
            ORDER BY da.appointment_date DESC, da.appointment_time DESC");
            
            $stmt->execute([$doctor_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching appointments: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get total appointment count for a doctor
     */
    public function getAppointmentCount($doctorId)
    {
        try {
            $query = "SELECT COUNT(*) as count FROM doctor_appointments WHERE doctor_id = :doctor_id";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':doctor_id', $doctorId, PDO::PARAM_INT);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result['count'] : 0;
        }
        catch (Exception $e) {
            error_log('Error fetching appointment count: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get total appointment count for doctors in an NGO
     */
    public function getAppointmentCountForNGO($ngoName)
    {
        try {
            $query = "SELECT COUNT(*) as count FROM doctor_appointments da
                      JOIN doctors d ON da.doctor_id = d.doctor_id
                      WHERE d.workplace = :ngo_name";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':ngo_name', $ngoName, PDO::PARAM_STR);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result['count'] : 0;
        }
        catch (Exception $e) {
            error_log('Error fetching appointment count for NGO: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get appointment statistics for a doctor
     */
    public function getAppointmentStatistics($doctor_id) {
        try {
            $today = date('Y-m-d');
            
            $stmt = $this->pdo->prepare("SELECT 
                (SELECT COUNT(*) FROM doctor_appointments WHERE doctor_id = ? AND appointment_date = ? AND status = 'scheduled') as today,
                (SELECT COUNT(*) FROM doctor_appointments WHERE doctor_id = ? AND appointment_date > ? AND status = 'scheduled') as upcoming,
                (SELECT COUNT(*) FROM doctor_appointments WHERE doctor_id = ? AND status = 'completed') as completed,
                (SELECT COUNT(*) FROM doctor_appointments WHERE doctor_id = ? AND status IN ('cancelled', 'no-show')) as cancelled
            ");
            
            $stmt->execute([$doctor_id, $today, $doctor_id, $today, $doctor_id, $doctor_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching appointment statistics: " . $e->getMessage());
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
    public function getAppointmentsByStatus($doctor_id, $status) {
        try {
            $stmt = $this->pdo->prepare("SELECT 
                da.appointment_id,
                da.appointment_date,
                da.appointment_time,
                da.status,
                da.mode,
                da.reason,
                da.created_at,
                da.updated_at,
                p.patient_code
            FROM doctor_appointments da
            JOIN patients p ON da.patient_id = p.patient_id
            WHERE da.doctor_id = ? AND da.status = ?
            ORDER BY da.appointment_date DESC, da.appointment_time DESC");
            
            $stmt->execute([$doctor_id, $status]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching appointments by status: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get appointments for a specific date
     */
    public function getAppointmentsByDate($doctor_id, $date) {
        try {
            $stmt = $this->pdo->prepare("SELECT 
                da.appointment_id,
                da.appointment_date,
                da.appointment_time,
                da.status,
                da.mode,
                da.reason,
                da.created_at,
                da.updated_at,
                p.patient_code
            FROM doctor_appointments da
            JOIN patients p ON da.patient_id = p.patient_id
            WHERE da.doctor_id = ? AND da.appointment_date = ?
            ORDER BY da.appointment_time ASC");
            
            $stmt->execute([$doctor_id, $date]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching appointments by date: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update appointment status
     */
    public function updateAppointmentStatus($appointment_id, $status) {
        try {
            $stmt = $this->pdo->prepare("UPDATE doctor_appointments 
                                       SET status = ?, updated_at = NOW() 
                                       WHERE appointment_id = ?");
            
            return $stmt->execute([$status, $appointment_id]);
            
        } catch (PDOException $e) {
            error_log("Error updating appointment status: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get appointment by ID
     */
    public function getAppointmentById($appointment_id) {
        try {
            $stmt = $this->pdo->prepare("SELECT 
                da.appointment_id,
                da.doctor_id,
                da.patient_id,
                da.appointment_date,
                da.appointment_time,
                da.status,
                da.mode,
                da.reason,
                da.created_at,
                da.updated_at,
                p.patient_code,
                p.first_name,
                p.last_name
            FROM doctor_appointments da
            JOIN patients p ON da.patient_id = p.patient_id
            WHERE da.appointment_id = ?");
            
            $stmt->execute([$appointment_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching appointment by ID: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create a new appointment
     */
    public function createAppointment($doctor_id, $patient_id, $appointment_date, $appointment_time, $mode = 'in-person', $reason = null) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO doctor_appointments 
                                       (doctor_id, patient_id, appointment_date, appointment_time, mode, reason) 
                                       VALUES (?, ?, ?, ?, ?, ?)");
            
            return $stmt->execute([$doctor_id, $patient_id, $appointment_date, $appointment_time, $mode, $reason]);
            
        } catch (PDOException $e) {
            error_log("Error creating appointment: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete an appointment
     */
    public function deleteAppointment($appointment_id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM doctor_appointments WHERE appointment_id = ?");
            return $stmt->execute([$appointment_id]);
            
        } catch (PDOException $e) {
            error_log("Error deleting appointment: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get upcoming appointments for a doctor
     */
    public function getUpcomingAppointments($doctor_id, $limit = 10) {
        try {
            $today = date('Y-m-d');
            
            $stmt = $this->pdo->prepare("SELECT 
                da.appointment_id,
                da.appointment_date,
                da.appointment_time,
                da.status,
                da.mode,
                da.reason,
                da.created_at,
                da.updated_at,
                p.patient_code
            FROM doctor_appointments da
            JOIN patients p ON da.patient_id = p.patient_id
            WHERE da.doctor_id = ? AND da.appointment_date >= ? AND da.status = 'scheduled'
            ORDER BY da.appointment_date ASC, da.appointment_time ASC
            LIMIT ?");
            
            $stmt->execute([$doctor_id, $today, $limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching upcoming appointments: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get today's appointments for a doctor
     */
    public function getTodaysAppointments($doctor_id) {
        try {
            $today = date('Y-m-d');
            
            $stmt = $this->pdo->prepare("SELECT 
                da.appointment_id,
                da.appointment_date,
                da.appointment_time,
                da.status,
                da.mode,
                da.reason,
                da.created_at,
                da.updated_at,
                p.patient_code
            FROM doctor_appointments da
            JOIN patients p ON da.patient_id = p.patient_id
            WHERE da.doctor_id = ? AND da.appointment_date = ? AND da.status = 'scheduled'
            ORDER BY da.appointment_time ASC");
            
            $stmt->execute([$doctor_id, $today]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching today's appointments: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Check if a time slot is available for a doctor
     */
    public function isTimeSlotAvailable($doctor_id, $date, $time) {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM doctor_appointments 
                                       WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? 
                                       AND status IN ('scheduled', 'completed')");
            
            $stmt->execute([$doctor_id, $date, $time]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result['count'] == 0;
            
        } catch (PDOException $e) {
            error_log("Error checking time slot availability: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get appointment summary for a doctor
     */
    public function getAppointmentSummary($doctor_id, $limit = 30) {
        try {
            $stmt = $this->pdo->prepare("SELECT 
                appointment_date,
                COUNT(CASE WHEN status = 'scheduled' THEN 1 END) as scheduled_count,
                COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_count,
                COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled_count,
                COUNT(CASE WHEN status = 'no-show' THEN 1 END) as no_show_count,
                COUNT(*) as total_count
            FROM doctor_appointments 
            WHERE doctor_id = ? 
            GROUP BY appointment_date 
            ORDER BY appointment_date DESC 
            LIMIT ?");
            
            $stmt->execute([$doctor_id, $limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching appointment summary: " . $e->getMessage());
            return [];
        }
    }
}
?>