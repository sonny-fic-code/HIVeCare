<?php

require_once '../../config/database.php';

class DoctorAvailability
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Create a new availability record
     */
    public function createAvailability($doctor_id, $availability_date, $start_time, $end_time, $status = 'available')
    {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO doctor_availability 
                                       (doctor_id, availability_date, start_time, end_time, status) 
                                       VALUES (?, ?, ?, ?, ?)");

            return $stmt->execute([$doctor_id, $availability_date, $start_time, $end_time, $status]);

        }
        catch (PDOException $e) {
            error_log("Error creating availability: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get all availability records for a doctor on a specific date
     */
    public function getAvailabilityByDate($doctor_id, $date)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM doctor_availability 
                                       WHERE doctor_id = ? AND availability_date = ? 
                                       ORDER BY start_time");

            $stmt->execute([$doctor_id, $date]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        }
        catch (PDOException $e) {
            error_log("Error fetching availability: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all available time slots for a doctor on a specific date
     */
    public function getAvailableSlots($doctor_id, $date)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM doctor_availability 
                                       WHERE doctor_id = ? AND availability_date = ? AND status = 'available' 
                                       ORDER BY start_time");

            $stmt->execute([$doctor_id, $date]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        }
        catch (PDOException $e) {
            error_log("Error fetching available slots: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all unavailable time slots for a doctor on a specific date
     */
    public function getUnavailableSlots($doctor_id, $date)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM doctor_availability 
                                       WHERE doctor_id = ? AND availability_date = ? AND status = 'unavailable' 
                                       ORDER BY start_time");

            $stmt->execute([$doctor_id, $date]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        }
        catch (PDOException $e) {
            error_log("Error fetching unavailable slots: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update availability status for a specific time slot
     */
    public function updateAvailabilityStatus($availability_id, $status)
    {
        try {
            $stmt = $this->pdo->prepare("UPDATE doctor_availability 
                                       SET status = ?, updated_at = NOW() 
                                       WHERE availability_id = ?");

            return $stmt->execute([$status, $availability_id]);

        }
        catch (PDOException $e) {
            error_log("Error updating availability: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mark specific time slots as unavailable
     */
    public function markSlotsAsUnavailable($doctor_id, $date, $slots)
    {
        $this->pdo->beginTransaction();

        try {
            foreach ($slots as $slot) {
                $start_time = $slot['start_time'];
                $end_time = $slot['end_time'];

                // Check if record exists
                $stmt = $this->pdo->prepare("SELECT availability_id FROM doctor_availability 
                                           WHERE doctor_id = ? AND availability_date = ? AND start_time = ? AND end_time = ?");
                $stmt->execute([$doctor_id, $date, $start_time, $end_time]);
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existing) {
                    // Update existing record
                    $updateStmt = $this->pdo->prepare("UPDATE doctor_availability 
                                                     SET status = 'unavailable', updated_at = NOW() 
                                                     WHERE availability_id = ?");
                    $updateStmt->execute([$existing['availability_id']]);
                }
                else {
                    // Insert new record
                    $this->createAvailability($doctor_id, $date, $start_time, $end_time, 'unavailable');
                }
            }

            $this->pdo->commit();
            return true;

        }
        catch (Exception $e) {
            $this->pdo->rollback();
            error_log("Error marking slots as unavailable: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mark all available slots as unavailable for a specific date
     */
    public function markAllAvailableAsUnavailable($doctor_id, $date)
    {
        try {
            $stmt = $this->pdo->prepare("UPDATE doctor_availability 
                                       SET status = 'unavailable', updated_at = NOW() 
                                       WHERE doctor_id = ? AND availability_date = ? AND status = 'available'");

            return $stmt->execute([$doctor_id, $date]);

        }
        catch (PDOException $e) {
            error_log("Error marking all available as unavailable: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mark specific time slots as available
     */
    public function markSlotsAsAvailable($doctor_id, $date, $slots)
    {
        $this->pdo->beginTransaction();

        try {
            foreach ($slots as $slot) {
                $start_time = $slot['start_time'];
                $end_time = $slot['end_time'];

                // Check if record exists
                $stmt = $this->pdo->prepare("SELECT availability_id FROM doctor_availability 
                                           WHERE doctor_id = ? AND availability_date = ? AND start_time = ? AND end_time = ?");
                $stmt->execute([$doctor_id, $date, $start_time, $end_time]);
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existing) {
                    // Update existing record
                    $updateStmt = $this->pdo->prepare("UPDATE doctor_availability 
                                                     SET status = 'available', updated_at = NOW() 
                                                     WHERE availability_id = ?");
                    $updateStmt->execute([$existing['availability_id']]);
                }
                else {
                    // Insert new record
                    $this->createAvailability($doctor_id, $date, $start_time, $end_time, 'available');
                }
            }

            $this->pdo->commit();
            return true;

        }
        catch (Exception $e) {
            $this->pdo->rollback();
            error_log("Error marking slots as available: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete availability record
     */
    public function deleteAvailability($availability_id)
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM doctor_availability WHERE availability_id = ?");
            return $stmt->execute([$availability_id]);

        }
        catch (PDOException $e) {
            error_log("Error deleting availability: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete all availability records for a doctor on a specific date
     */
    public function deleteAllAvailabilityForDate($doctor_id, $date)
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM doctor_availability WHERE doctor_id = ? AND availability_date = ?");
            return $stmt->execute([$doctor_id, $date]);

        }
        catch (PDOException $e) {
            error_log("Error deleting all availability: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get availability summary for a doctor
     */
    public function getAvailabilitySummary($doctor_id, $limit = 30)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT availability_date, 
                                       COUNT(CASE WHEN status = 'available' THEN 1 END) as available_count,
                                       COUNT(CASE WHEN status = 'unavailable' THEN 1 END) as unavailable_count,
                                       COUNT(*) as total_count
                                       FROM doctor_availability 
                                       WHERE doctor_id = ? 
                                       GROUP BY availability_date 
                                       ORDER BY availability_date DESC 
                                       LIMIT ?");

            $stmt->execute([$doctor_id, $limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        }
        catch (PDOException $e) {
            error_log("Error fetching availability summary: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Check if a time slot is available
     */
    public function isSlotAvailable($doctor_id, $date, $start_time, $end_time)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT status FROM doctor_availability 
                                       WHERE doctor_id = ? AND availability_date = ? 
                                       AND start_time = ? AND end_time = ?");

            $stmt->execute([$doctor_id, $date, $start_time, $end_time]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result && $result['status'] === 'available';

        }
        catch (PDOException $e) {
            error_log("Error checking slot availability: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get doctor's working hours template (default availability)
     */
    public function getWorkingHoursTemplate($doctor_id)
    {
        // This could be used to define default working hours
        // For now, return a default 9 AM to 7 PM schedule
        $workingHours = [];
        for ($hour = 9; $hour < 19; $hour++) {
            $workingHours[] = [
                'start_time' => sprintf("%02d:00:00", $hour),
                'end_time' => sprintf("%02d:00:00", $hour + 1),
                'status' => 'available'
            ];
        }
        return $workingHours;
    }

    /**
     * Get availability records for a date range
     */
    public function getAvailabilityByDateRange($doctor_id, $start_date, $end_date)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM doctor_availability 
                                       WHERE doctor_id = ? AND availability_date BETWEEN ? AND ?
                                       ORDER BY availability_date, start_time");

            $stmt->execute([$doctor_id, $start_date, $end_date]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        }
        catch (PDOException $e) {
            error_log("Error fetching availability range: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update or insert multiple availability records (Batch)
     * If start_date and end_date are provided, it performs a FULL SYNC for that range (Delete all + Insert).
     * Otherwise, it performs an UPSERT (Update existing or Insert new).
     */
    public function updateAvailabilityBatch($doctor_id, $slots, $start_date = null, $end_date = null)
    {
        $this->pdo->beginTransaction();

        try {
            if ($start_date && $end_date) {
                // STRATEGY 1: Full Sync (Delete range, Insert new)
                // This allows handling "Clearing" of slots by simply not sending them.

                // 1. Delete all existing availability in the range
                $deleteStmt = $this->pdo->prepare("DELETE FROM doctor_availability 
                                                 WHERE doctor_id = ? AND availability_date BETWEEN ? AND ?");
                $deleteStmt->execute([$doctor_id, $start_date, $end_date]);

                // 2. Insert all provided slots
                $insertStmt = $this->pdo->prepare("INSERT INTO doctor_availability 
                                                 (doctor_id, availability_date, start_time, end_time, status) 
                                                 VALUES (?, ?, ?, ?, ?)");

                foreach ($slots as $slot) {
                    if (!isset($slot['date'], $slot['start_time'], $slot['status']))
                        continue;

                    // Skip if slot date is outside range? (Optional safety check)

                    $endTime = $slot['end_time'] ?? date('H:i:s', strtotime($slot['start_time']) + 3600);
                    $insertStmt->execute([$doctor_id, $slot['date'], $slot['start_time'], $endTime, $slot['status']]);
                }

            }
            else {
                // STRATEGY 2: Upsert (Update or Insert individually)
                // Used when no range context is strictly provided.

                $checkStmt = $this->pdo->prepare("SELECT availability_id FROM doctor_availability 
                                                WHERE doctor_id = ? AND availability_date = ? AND start_time = ?");

                $updateStmt = $this->pdo->prepare("UPDATE doctor_availability 
                                                 SET status = ?, end_time = ?, updated_at = NOW() 
                                                 WHERE availability_id = ?");

                $insertStmt = $this->pdo->prepare("INSERT INTO doctor_availability 
                                                 (doctor_id, availability_date, start_time, end_time, status) 
                                                 VALUES (?, ?, ?, ?, ?)");

                foreach ($slots as $slot) {
                    if (!isset($slot['date'], $slot['start_time'], $slot['status']))
                        continue;

                    $date = $slot['date'];
                    $startTime = $slot['start_time'];
                    $endTime = $slot['end_time'] ?? date('H:i:s', strtotime($startTime) + 3600);
                    $status = $slot['status'];

                    $checkStmt->execute([$doctor_id, $date, $startTime]);
                    $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);

                    if ($existing) {
                        $updateStmt->execute([$status, $endTime, $existing['availability_id']]);
                    }
                    else {
                        $insertStmt->execute([$doctor_id, $date, $startTime, $endTime, $status]);
                    }
                }
            }

            $this->pdo->commit();
            return true;

        }
        catch (Exception $e) {
            $this->pdo->rollback();
            error_log("Error batch updating availability: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Initialize default availability for a date (create 9 AM - 7 PM slots)
     */
    public function initializeDefaultAvailability($doctor_id, $date)
    {
        $this->pdo->beginTransaction();

        try {
            // First, delete any existing records for this date
            $this->deleteAllAvailabilityForDate($doctor_id, $date);

            // Create default working hours (9 AM to 7 PM)
            for ($hour = 9; $hour < 19; $hour++) {
                $start_time = sprintf("%02d:00:00", $hour);
                $end_time = sprintf("%02d:00:00", $hour + 1);

                $this->createAvailability($doctor_id, $date, $start_time, $end_time, 'available');
            }

            $this->pdo->commit();
            return true;

        }
        catch (Exception $e) {
            $this->pdo->rollback();
            error_log("Error initializing default availability: " . $e->getMessage());
            return false;
        }
    }
}
?>