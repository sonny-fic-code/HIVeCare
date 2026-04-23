<?php
/**
 * PatientDoctorAppointments Model
 * Handles patient-doctor appointment management
 */

class PatientDoctorAppointments
{
    private $db;
    private $table_name = "patient_doctor_appointments";

    public function __construct($db)
    {
        $this->db = $db;
    }

    /**
     * Get all appointments for a patient
     */
    public function getPatientAppointments($patientId)
    {
        try {
            $query = "SELECT 
                        pda.patient_appointment_id,
                        pda.patient_id,
                        pda.doctor_id,
                        pda.appointment_date,
                        pda.appointment_time,
                        pda.mode,
                        pda.video_link,
                        pda.callback_number,
                        pda.status,
                        pda.created_at,
                        pda.updated_at,
                        SUBSTRING_INDEX(d.full_name, ' ', 1) as doctor_first_name,
                        CASE 
                            WHEN d.full_name LIKE '% %' THEN SUBSTRING(d.full_name, LOCATE(' ', d.full_name) + 1)
                            ELSE '' 
                        END as doctor_last_name,
                        d.full_name as doctor_name
                      FROM " . $this->table_name . " pda
                      JOIN doctors d ON pda.doctor_id = d.doctor_id
                      WHERE pda.patient_id = :patient_id
                      ORDER BY pda.appointment_date DESC, pda.appointment_time DESC";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        catch (Exception $e) {
            error_log('Error fetching patient appointments: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get total appointment count for a patient
     */
    public function getAppointmentCount($patientId)
    {
        try {
            $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " WHERE patient_id = :patient_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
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
     * Get appointment statistics for a patient
     */
    public function getPatientAppointmentStatistics($patientId)
    {
        try {
            $query = "SELECT
                        COUNT(CASE WHEN status = 'scheduled' THEN 1 END) as upcoming,
                        COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed,
                        COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled,
                        COUNT(CASE WHEN status = 'no-show' THEN 1 END) as no_show
                      FROM " . $this->table_name . "
                      WHERE patient_id = :patient_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        catch (Exception $e) {
            error_log('Error fetching patient appointment statistics: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create a new appointment.
     * Inserts into BOTH patient_doctor_appointments (patient view) AND
     * doctor_appointments (doctor dashboard view) inside a single transaction.
     */
    public function createAppointment($patientId, $doctorId, $appointmentDate, $appointmentTime, $mode, $video_link = null, $callback_number = null)
    {
        try {
            // Check if appointment already exists for the same date and time
            $checkQuery = "SELECT COUNT(*) as count FROM " . $this->table_name . "
                          WHERE doctor_id = :doctor_id 
                          AND appointment_date = :appointment_date 
                          AND appointment_time = :appointment_time
                          AND status != 'cancelled'";

            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(':doctor_id', $doctorId, PDO::PARAM_INT);
            $checkStmt->bindParam(':appointment_date', $appointmentDate);
            $checkStmt->bindParam(':appointment_time', $appointmentTime);
            $checkStmt->execute();

            $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if ($existing['count'] > 0) {
                return ['success' => false, 'message' => 'This time slot is already booked'];
            }

            // Fetch availability_id from doctor_availability
            $availIdQuery = "SELECT availability_id FROM doctor_availability 
                             WHERE doctor_id = :doctor_id 
                             AND availability_date = :date 
                             AND start_time = :time
                             LIMIT 1";
            $availIdStmt = $this->db->prepare($availIdQuery);
            $availIdStmt->bindParam(':doctor_id', $doctorId, PDO::PARAM_INT);
            $availIdStmt->bindParam(':date', $appointmentDate);
            $availIdStmt->bindParam(':time', $appointmentTime);
            $availIdStmt->execute();
            $availData = $availIdStmt->fetch(PDO::FETCH_ASSOC);

            if (!$availData) {
                return ['success' => false, 'message' => 'Doctor is not available at this time'];
            }
            $availabilityId = $availData['availability_id'];

            // ── Transaction: write to both tables atomically ──────────────
            $this->db->beginTransaction();

            // 1. Insert into patient_doctor_appointments
            $query = "INSERT INTO " . $this->table_name . " 
                      (patient_id, doctor_id, availability_id, appointment_date, appointment_time, mode, video_link, callback_number, status)
                      VALUES (:patient_id, :doctor_id, :availability_id, :appointment_date, :appointment_time, :mode, :video_link, :callback_number, 'scheduled')";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->bindParam(':doctor_id', $doctorId, PDO::PARAM_INT);
            $stmt->bindParam(':availability_id', $availabilityId, PDO::PARAM_INT);
            $stmt->bindParam(':appointment_date', $appointmentDate);
            $stmt->bindParam(':appointment_time', $appointmentTime);
            $stmt->bindParam(':mode', $mode);
            $stmt->bindParam(':video_link', $video_link);
            $stmt->bindParam(':callback_number', $callback_number);
            $stmt->execute();

            // 2. Mirror into doctor_appointments so doctor dashboard shows it
            $docQuery = "INSERT INTO doctor_appointments
                           (doctor_id, patient_id, appointment_date, appointment_time, mode, status)
                         VALUES (?, ?, ?, ?, ?, 'scheduled')";
            $docStmt = $this->db->prepare($docQuery);
            $docStmt->execute([$doctorId, $patientId, $appointmentDate, $appointmentTime, $mode]);
            $docApptId = (int)$this->db->lastInsertId();

            // 3. Create a blank consultation note for this appointment
            $noteQuery = "INSERT INTO doctor_notes
                            (doctor_id, patient_id, appointment_id, appointment_date, appointment_time)
                          VALUES (?, ?, ?, ?, ?)";
            $noteStmt = $this->db->prepare($noteQuery);
            $noteStmt->execute([$doctorId, $patientId, $docApptId, $appointmentDate, $appointmentTime]);

            $this->db->commit();
            return ['success' => true, 'message' => 'Appointment booked successfully'];

        } catch (Exception $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            error_log('Error creating appointment: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error occurred'];
        }
    }

    /**
     * Update appointment status
     */
    public function updateAppointmentStatus($appointmentId, $status)
    {
        try {
            $query = "UPDATE " . $this->table_name . "
                      SET status = :status, updated_at = CURRENT_TIMESTAMP
                      WHERE patient_appointment_id = :appointment_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':appointment_id', $appointmentId, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Appointment status updated successfully'];
            }
            else {
                return ['success' => false, 'message' => 'Failed to update appointment status'];
            }
        }
        catch (Exception $e) {
            error_log('Error updating appointment status: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error occurred'];
        }
    }

    /**
     * Cancel an appointment
     */
    public function cancelAppointment($appointmentId, $patientId)
    {
        try {
            $query = "UPDATE " . $this->table_name . "
                      SET status = 'cancelled', updated_at = CURRENT_TIMESTAMP
                      WHERE patient_appointment_id = :appointment_id 
                      AND patient_id = :patient_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':appointment_id', $appointmentId, PDO::PARAM_INT);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);

            if ($stmt->execute()) {
                if ($stmt->rowCount() > 0) {
                    return ['success' => true, 'message' => 'Appointment cancelled successfully'];
                }
                else {
                    return ['success' => false, 'message' => 'Appointment not found or you do not have permission to cancel it'];
                }
            }
            else {
                return ['success' => false, 'message' => 'Failed to cancel appointment'];
            }
        }
        catch (Exception $e) {
            error_log('Error cancelling appointment: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error occurred'];
        }
    }

    /**
     * Get available doctors for appointments
     */
    public function getAvailableDoctors()
    {
        try {
            $query = "SELECT 
                        doctor_id,
                        SUBSTRING_INDEX(full_name, ' ', 1) as first_name,
                        CASE 
                            WHEN full_name LIKE '% %' THEN SUBSTRING(full_name, LOCATE(' ', full_name) + 1)
                            ELSE '' 
                        END as last_name,
                        specialty as specialization,
                        email,
                        contact_number as phone,
                        status,
                        workplace as hospital_name
                      FROM doctors
                      WHERE status = 'active' OR status = 'pending'
                      ORDER BY full_name";

            $stmt = $this->db->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        catch (Exception $e) {
            error_log('Error fetching available doctors: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get doctors by specialty
     */
    public function getDoctorsBySpecialty($specialty)
    {
        try {
            // Map specialty to doctor specialization
            $specialtyMap = [
                'infectious' => 'Infectious Disease',
                'internal' => 'Internal Medicine',
                'sexual' => 'Sexual Health',
                'immunology' => 'Immunology',
                'hepatology' => 'Hepatology',
                'neurology' => 'Neurology',
                'dermatology' => 'Dermatology',
                'psychiatry' => 'Psychiatry',
                'obstetrics' => 'Obstetrics',
                'pediatrics' => 'Pediatrics'
            ];

            $specialization = $specialtyMap[$specialty] ?? $specialty;

            // Debug: Log the specialization being searched
            error_log("Searching for doctors with specialization: $specialization");

            $query = "SELECT 
                        doctor_id,
                        SUBSTRING_INDEX(full_name, ' ', 1) as first_name,
                        CASE 
                            WHEN full_name LIKE '% %' THEN SUBSTRING(full_name, LOCATE(' ', full_name) + 1)
                            ELSE '' 
                        END as last_name,
                        specialty as specialization,
                        email,
                        contact_number as phone,
                        status,
                        workplace as hospital_name
                      FROM doctors
                      WHERE (status = 'active' OR status = 'pending')
                      AND (
                          specialty LIKE :specialization 
                          OR specialty LIKE :wildcard_specialty
                      )
                      ORDER BY full_name";

            $stmt = $this->db->prepare($query);
            $stmt->bindValue(':specialization', $specialization, PDO::PARAM_STR);
            $stmt->bindValue(':wildcard_specialty', '%' . $specialty . '%', PDO::PARAM_STR);
            $stmt->execute();

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Debug: Log the number of doctors found
            error_log("Found " . count($result) . " doctors for specialization: $specialization");

            return $result;
        }
        catch (Exception $e) {
            error_log('Error fetching doctors by specialty: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get available time slots for a doctor on a specific date
     */
    public function getAvailableTimeSlots($doctorId, $appointmentDate)
    {
        try {
            // 1. Get Doctor's defined availability from doctor_availability table
            $availQuery = "SELECT start_time 
                           FROM doctor_availability 
                           WHERE doctor_id = :doctor_id 
                           AND availability_date = :availability_date 
                           AND status = 'available'";

            $availStmt = $this->db->prepare($availQuery);
            $availStmt->bindParam(':doctor_id', $doctorId, PDO::PARAM_INT);
            $availStmt->bindParam(':availability_date', $appointmentDate);
            $availStmt->execute();
            $definedSlots = $availStmt->fetchAll(PDO::FETCH_COLUMN);

            // If no availability is defined for this date, return empty (or default? User didn't specify fallback)
            // Assuming strict availability: if doctor didn't set availability, they are NOT available.
            if (empty($definedSlots)) {
                return [];
            }

            // 2. Get already booked slots from patient_doctor_appointments
            $bookedQuery = "SELECT appointment_time 
                          FROM " . $this->table_name . "
                          WHERE doctor_id = :doctor_id 
                          AND appointment_date = :appointment_date
                          AND status NOT IN ('cancelled', 'no-show')";

            $bookedStmt = $this->db->prepare($bookedQuery);
            $bookedStmt->bindParam(':doctor_id', $doctorId, PDO::PARAM_INT);
            $bookedStmt->bindParam(':appointment_date', $appointmentDate);
            $bookedStmt->execute();

            $bookedSlots = $bookedStmt->fetchAll(PDO::FETCH_COLUMN);

            // 3. Filter out booked slots
            // Note: DB times might include seconds, so we might need formatting. 
            // array_diff works if strings match exactly.

            $available = [];
            foreach ($definedSlots as $slot) {
                // Normalize time strings (e.g. 09:00:00)
                // If bookedSlots contains exact matches, this works.
                if (!in_array($slot, $bookedSlots)) {
                    $available[] = $slot;
                }
            }

            sort($available);

            return $available;
        }
        catch (Exception $e) {
            error_log('Error fetching available time slots: ' . $e->getMessage());
            return false;
        }
    }


    /**
     * Check if a time slot is available for a doctor
     */
    public function isTimeSlotAvailable($doctorId, $appointmentDate, $appointmentTime)
    {
        try {
            $query = "SELECT COUNT(*) as count FROM " . $this->table_name . "
                      WHERE doctor_id = :doctor_id 
                      AND appointment_date = :appointment_date 
                      AND appointment_time = :appointment_time
                      AND status NOT IN ('cancelled', 'no-show')";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':doctor_id', $doctorId, PDO::PARAM_INT);
            $stmt->bindParam(':appointment_date', $appointmentDate);
            $stmt->bindParam(':appointment_time', $appointmentTime);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] == 0;
        }
        catch (Exception $e) {
            error_log('Error checking time slot availability: ' . $e->getMessage());
            return false;
        }
    }


    /**
     * Get upcoming appointments for a patient
     */
    public function getUpcomingAppointments($patientId)
    {
        try {
            $query = "SELECT
                        pda.patient_appointment_id,
                        pda.patient_id,
                        pda.doctor_id,
                        pda.appointment_date,
                        pda.appointment_time,
                        pda.mode,
                        pda.video_link,
                        pda.callback_number,
                        pda.status,
                        pda.created_at,
                        pda.updated_at,
                        SUBSTRING_INDEX(d.full_name, ' ', 1) as doctor_first_name,
                        CASE
                            WHEN d.full_name LIKE '% %' THEN SUBSTRING(d.full_name, LOCATE(' ', d.full_name) + 1)
                            ELSE ''
                        END as doctor_last_name,
                        d.full_name as doctor_name
                      FROM " . $this->table_name . " pda
                      JOIN doctors d ON pda.doctor_id = d.doctor_id
                      WHERE pda.patient_id = :patient_id
                      AND pda.status = 'scheduled'
                      AND (pda.appointment_date > CURDATE()
                           OR (pda.appointment_date = CURDATE() AND pda.appointment_time > CURTIME()))
                      ORDER BY pda.appointment_date ASC, pda.appointment_time ASC";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        catch (Exception $e) {
            error_log('Error fetching upcoming appointments: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update an existing appointment
     */
    public function updateAppointment($appointmentId, $patientId, $appointmentDate, $appointmentTime, $mode, $video_link = null, $callback_number = null)
    {
        try {
            // Check that the appointment belongs to the patient and is still scheduled
            $checkOwner = "SELECT patient_appointment_id, doctor_id FROM " . $this->table_name . "
                           WHERE patient_appointment_id = :appointment_id
                           AND patient_id = :patient_id
                           AND status = 'scheduled'";
            $ownerStmt = $this->db->prepare($checkOwner);
            $ownerStmt->bindParam(':appointment_id', $appointmentId, PDO::PARAM_INT);
            $ownerStmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $ownerStmt->execute();
            $existingAppt = $ownerStmt->fetch(PDO::FETCH_ASSOC);

            if (!$existingAppt) {
                return ['success' => false, 'message' => 'Appointment not found or cannot be edited'];
            }

            $doctorId = $existingAppt['doctor_id'];

            // Check if the new slot is already taken (by a different appointment)
            $slotCheck = "SELECT COUNT(*) as count FROM " . $this->table_name . "
                          WHERE doctor_id = :doctor_id
                          AND appointment_date = :appointment_date
                          AND appointment_time = :appointment_time
                          AND status NOT IN ('cancelled', 'no-show')
                          AND patient_appointment_id != :appointment_id";
            $slotStmt = $this->db->prepare($slotCheck);
            $slotStmt->bindParam(':doctor_id', $doctorId, PDO::PARAM_INT);
            $slotStmt->bindParam(':appointment_date', $appointmentDate);
            $slotStmt->bindParam(':appointment_time', $appointmentTime);
            $slotStmt->bindParam(':appointment_id', $appointmentId, PDO::PARAM_INT);
            $slotStmt->execute();
            $slotData = $slotStmt->fetch(PDO::FETCH_ASSOC);

            if ($slotData['count'] > 0) {
                return ['success' => false, 'message' => 'This time slot is already booked by another patient'];
            }

            // Fetch availability_id for the new date/time
            $availIdQuery = "SELECT availability_id FROM doctor_availability
                             WHERE doctor_id = :doctor_id
                             AND availability_date = :date
                             AND start_time = :time
                             LIMIT 1";
            $availIdStmt = $this->db->prepare($availIdQuery);
            $availIdStmt->bindParam(':doctor_id', $doctorId, PDO::PARAM_INT);
            $availIdStmt->bindParam(':date', $appointmentDate);
            $availIdStmt->bindParam(':time', $appointmentTime);
            $availIdStmt->execute();
            $availData = $availIdStmt->fetch(PDO::FETCH_ASSOC);

            if (!$availData) {
                return ['success' => false, 'message' => 'Doctor is not available at the selected date and time'];
            }
            $availabilityId = $availData['availability_id'];

            // ── Transaction: update both tables atomically ────────────────
            $this->db->beginTransaction();

            // 1. Fetch the OLD date/time so we can match the doctor_appointments row
            $oldQ = "SELECT appointment_date, appointment_time FROM " . $this->table_name .
                    " WHERE patient_appointment_id = :aid AND patient_id = :pid";
            $oldS = $this->db->prepare($oldQ);
            $oldS->bindParam(':aid', $appointmentId, PDO::PARAM_INT);
            $oldS->bindParam(':pid', $patientId,     PDO::PARAM_INT);
            $oldS->execute();
            $oldRow = $oldS->fetch(PDO::FETCH_ASSOC);

            // 2. Update patient_doctor_appointments
            $query = "UPDATE " . $this->table_name . "
                      SET appointment_date = :appointment_date,
                          appointment_time = :appointment_time,
                          availability_id   = :availability_id,
                          mode              = :mode,
                          video_link        = :video_link,
                          callback_number   = :callback_number,
                          updated_at        = CURRENT_TIMESTAMP
                      WHERE patient_appointment_id = :appointment_id
                      AND patient_id = :patient_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':appointment_date', $appointmentDate);
            $stmt->bindParam(':appointment_time', $appointmentTime);
            $stmt->bindParam(':availability_id', $availabilityId, PDO::PARAM_INT);
            $stmt->bindParam(':mode', $mode);
            $stmt->bindParam(':video_link', $video_link);
            $stmt->bindParam(':callback_number', $callback_number);
            $stmt->bindParam(':appointment_id', $appointmentId, PDO::PARAM_INT);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->execute();

            // 3. Mirror update into doctor_appointments
            if ($oldRow) {
                $docUpd = "UPDATE doctor_appointments
                           SET appointment_date = ?, appointment_time = ?, mode = ?, updated_at = NOW()
                           WHERE doctor_id = ? AND patient_id = ?
                             AND appointment_date = ? AND appointment_time = ?";
                $docStmt = $this->db->prepare($docUpd);
                $docStmt->execute([
                    $appointmentDate, $appointmentTime, $mode,
                    $doctorId, $patientId,
                    $oldRow['appointment_date'], $oldRow['appointment_time']
                ]);
            }

            $this->db->commit();
            return ['success' => true, 'message' => 'Appointment updated successfully'];

        } catch (Exception $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            error_log('Error updating appointment: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error occurred'];
        }
    }

    /**
     * Get appointment by ID (returns raw time so the edit modal can use it)
     */
    public function getAppointmentById($appointmentId, $patientId)
    {
        try {
            $query = "SELECT 
                        pda.patient_appointment_id,
                        pda.patient_id,
                        pda.doctor_id,
                        pda.appointment_date,
                        pda.appointment_time,
                        pda.mode,
                        pda.video_link,
                        pda.callback_number,
                        pda.status,
                        pda.created_at,
                        pda.updated_at,
                        SUBSTRING_INDEX(d.full_name, ' ', 1) as doctor_first_name,
                        CASE 
                            WHEN d.full_name LIKE '% %' THEN SUBSTRING(d.full_name, LOCATE(' ', d.full_name) + 1)
                            ELSE '' 
                        END as doctor_last_name,
                        d.full_name as doctor_name
                      FROM " . $this->table_name . " pda
                      JOIN doctors d ON pda.doctor_id = d.doctor_id
                      WHERE pda.patient_appointment_id = :appointment_id
                      AND pda.patient_id = :patient_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':appointment_id', $appointmentId, PDO::PARAM_INT);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        catch (Exception $e) {
            error_log('Error fetching appointment by ID: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Hard-delete an appointment row from the database.
     * Only the owning patient may delete their own scheduled appointment.
     */
    public function hardDeleteAppointment($appointmentId, $patientId)
    {
        try {
            // Fetch row details first (need doctor_id + date/time to delete mirror)
            $fetchQ = "SELECT doctor_id, appointment_date, appointment_time
                       FROM " . $this->table_name . "
                       WHERE patient_appointment_id = :aid AND patient_id = :pid";
            $fetchS = $this->db->prepare($fetchQ);
            $fetchS->bindParam(':aid', $appointmentId, PDO::PARAM_INT);
            $fetchS->bindParam(':pid', $patientId,     PDO::PARAM_INT);
            $fetchS->execute();
            $row = $fetchS->fetch(PDO::FETCH_ASSOC);

            $this->db->beginTransaction();

            // 1. Delete from patient_doctor_appointments
            $query = "DELETE FROM " . $this->table_name . "
                      WHERE patient_appointment_id = :appointment_id
                      AND patient_id = :patient_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':appointment_id', $appointmentId, PDO::PARAM_INT);
            $stmt->bindParam(':patient_id',      $patientId,     PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() === 0) {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Appointment not found or you do not have permission to delete it'];
            }

            // 2. Delete mirror from doctor_appointments
            if ($row) {
                $docDel = "DELETE FROM doctor_appointments
                           WHERE doctor_id = ? AND patient_id = ?
                             AND appointment_date = ? AND appointment_time = ?
                           LIMIT 1";
                $docStmt = $this->db->prepare($docDel);
                $docStmt->execute([$row['doctor_id'], $patientId,
                                   $row['appointment_date'], $row['appointment_time']]);
            }

            $this->db->commit();
            return ['success' => true, 'message' => 'Appointment deleted successfully'];

        } catch (Exception $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            error_log('Error hard-deleting appointment: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error occurred'];
        }
    }

}
?>