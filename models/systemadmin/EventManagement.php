<?php

class EventManagement {
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /**
     * Get all active events
     */
    public function getAllEvents() {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM system_admin_events
                WHERE status = 'active'
                ORDER BY event_date DESC, event_time DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching events: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all events (including inactive)
     */
    public function getAllEventsWithInactive() {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM system_admin_events
                ORDER BY event_date DESC, event_time DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching all events: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get event by ID
     */
    public function getEventById($event_id) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM system_admin_events
                WHERE event_id = :event_id
            ");
            $stmt->bindValue(':event_id', $event_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching event by ID: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create a new event
     */
    public function createEvent($eventData) {
        $requiredFields = [
            'event_name',
            'event_type',
            'description',
            'event_date',
            'event_time',
            'venue'
        ];

        foreach ($requiredFields as $field) {
            if (empty($eventData[$field])) {
                throw new Exception("Missing required field: {$field}");
            }
        }

        try {
            $query = "INSERT INTO system_admin_events
                      (event_name, event_type, description, event_date, event_time,
                       venue, event_image, registration_link, status)
                      VALUES
                      (:event_name, :event_type, :description, :event_date, :event_time,
                       :venue, :event_image, :registration_link, :status)";

            $stmt = $this->db->prepare($query);

            $stmt->bindValue(':event_name', $eventData['event_name'], PDO::PARAM_STR);
            $stmt->bindValue(':event_type', $eventData['event_type'], PDO::PARAM_STR);
            $stmt->bindValue(':description', $eventData['description'], PDO::PARAM_STR);
            $stmt->bindValue(':event_date', $eventData['event_date'], PDO::PARAM_STR);
            $stmt->bindValue(':event_time', $eventData['event_time'], PDO::PARAM_STR);
            $stmt->bindValue(':venue', $eventData['venue'], PDO::PARAM_STR);
            $stmt->bindValue(':event_image', $eventData['event_image'] ?? null, PDO::PARAM_STR);
            $stmt->bindValue(':registration_link', $eventData['registration_link'] ?? null, PDO::PARAM_STR);
            $stmt->bindValue(':status', 'active', PDO::PARAM_STR);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log('Event Insert PDO Exception: ' . $e->getMessage());
            throw new Exception("Database error: " . $e->getMessage());
        } catch (Exception $e) {
            error_log('Event Insert Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update an existing event
     */
    public function updateEvent($event_id, $eventData) {
        try {
            $query = "UPDATE system_admin_events SET
                        event_name = :event_name,
                        event_type = :event_type,
                        description = :description,
                        event_date = :event_date,
                        event_time = :event_time,
                        venue = :venue,
                        event_image = :event_image,
                        registration_link = :registration_link,
                        updated_at = NOW()
                      WHERE event_id = :event_id";

            $stmt = $this->db->prepare($query);

            $stmt->bindValue(':event_name', $eventData['event_name'], PDO::PARAM_STR);
            $stmt->bindValue(':event_type', $eventData['event_type'], PDO::PARAM_STR);
            $stmt->bindValue(':description', $eventData['description'], PDO::PARAM_STR);
            $stmt->bindValue(':event_date', $eventData['event_date'], PDO::PARAM_STR);
            $stmt->bindValue(':event_time', $eventData['event_time'], PDO::PARAM_STR);
            $stmt->bindValue(':venue', $eventData['venue'], PDO::PARAM_STR);
            $stmt->bindValue(':event_image', $eventData['event_image'] ?? null, PDO::PARAM_STR);
            $stmt->bindValue(':registration_link', $eventData['registration_link'] ?? null, PDO::PARAM_STR);
            $stmt->bindValue(':event_id', $event_id, PDO::PARAM_INT);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log('Event Update PDO Exception: ' . $e->getMessage());
            throw new Exception("Database error: " . $e->getMessage());
        } catch (Exception $e) {
            error_log('Event Update Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Delete an event (soft delete by setting status to 'cancelled')
     * Use hardDelete() for permanent deletion
     */
    public function deleteEvent($event_id) {
        try {
            $stmt = $this->db->prepare("
                UPDATE system_admin_events
                SET status = 'cancelled', updated_at = NOW()
                WHERE event_id = :event_id
            ");
            $stmt->bindValue(':event_id', $event_id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error deleting event: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Permanently delete an event from database
     */
    public function hardDelete($event_id) {
        try {
            $stmt = $this->db->prepare("
                DELETE FROM system_admin_events
                WHERE event_id = :event_id
            ");
            $stmt->bindValue(':event_id', $event_id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error hard deleting event: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get upcoming events
     */
    public function getUpcomingEvents($limit = 10) {
        try {
            $today = date('Y-m-d');
            $stmt = $this->db->prepare("
                SELECT * FROM system_admin_events
                WHERE status = 'active' AND event_date >= :today
                ORDER BY event_date ASC, event_time ASC
                LIMIT :limit
            ");
            $stmt->bindValue(':today', $today, PDO::PARAM_STR);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching upcoming events: " . $e->getMessage());
            return [];
        }
    }
}
