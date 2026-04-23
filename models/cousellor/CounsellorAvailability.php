<?php

class CounsellorAvailability
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /** Get availability for a date range */
    public function getAvailabilityByDateRange($counsellor_id, $start_date, $end_date)
    {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM counsellor_availability
                 WHERE counsellor_id = ? AND availability_date BETWEEN ? AND ?
                 ORDER BY availability_date, start_time"
            );
            $stmt->execute([$counsellor_id, $start_date, $end_date]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching counsellor availability range: " . $e->getMessage());
            return [];
        }
    }

    /** Batch save: delete week range then insert all provided slots */
    public function updateAvailabilityBatch($counsellor_id, $slots, $start_date = null, $end_date = null)
    {
        $this->pdo->beginTransaction();
        try {
            if ($start_date && $end_date) {
                // Full sync: delete the whole range, re-insert
                $del = $this->pdo->prepare(
                    "DELETE FROM counsellor_availability
                     WHERE counsellor_id = ? AND availability_date BETWEEN ? AND ?"
                );
                $del->execute([$counsellor_id, $start_date, $end_date]);

                $ins = $this->pdo->prepare(
                    "INSERT INTO counsellor_availability
                       (counsellor_id, availability_date, start_time, end_time, status)
                     VALUES (?, ?, ?, ?, ?)"
                );
                foreach ($slots as $slot) {
                    if (!isset($slot['date'], $slot['start_time'], $slot['status'])) continue;
                    $endTime = $slot['end_time'] ?? date('H:i:s', strtotime($slot['start_time']) + 3600);
                    $ins->execute([$counsellor_id, $slot['date'], $slot['start_time'], $endTime, $slot['status']]);
                }
            } else {
                // Upsert individually
                $chk = $this->pdo->prepare(
                    "SELECT availability_id FROM counsellor_availability
                     WHERE counsellor_id = ? AND availability_date = ? AND start_time = ?"
                );
                $upd = $this->pdo->prepare(
                    "UPDATE counsellor_availability
                     SET status = ?, end_time = ?, updated_at = NOW()
                     WHERE availability_id = ?"
                );
                $ins = $this->pdo->prepare(
                    "INSERT INTO counsellor_availability
                       (counsellor_id, availability_date, start_time, end_time, status)
                     VALUES (?, ?, ?, ?, ?)"
                );
                foreach ($slots as $slot) {
                    if (!isset($slot['date'], $slot['start_time'], $slot['status'])) continue;
                    $endTime = $slot['end_time'] ?? date('H:i:s', strtotime($slot['start_time']) + 3600);
                    $chk->execute([$counsellor_id, $slot['date'], $slot['start_time']]);
                    $existing = $chk->fetch(PDO::FETCH_ASSOC);
                    if ($existing) {
                        $upd->execute([$slot['status'], $endTime, $existing['availability_id']]);
                    } else {
                        $ins->execute([$counsellor_id, $slot['date'], $slot['start_time'], $endTime, $slot['status']]);
                    }
                }
            }
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollback();
            error_log("Error batch updating counsellor availability: " . $e->getMessage());
            return false;
        }
    }
}
?>
