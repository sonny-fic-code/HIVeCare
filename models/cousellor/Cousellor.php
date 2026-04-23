<?php

class Cousellor {
    private $db;

    public function __construct($db) {
        $this->db = $db;

        // Ensure PDO throws exceptions (critical for debugging inserts)
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /**
     * Check if username already exists
     */
    public function usernameExists($username) {
        $query = "SELECT COUNT(*) FROM counsellors WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if email already exists
     */
    public function emailExists($email) {
        $query = "SELECT COUNT(*) FROM counsellors WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if counsellor registration number already exists
     */
    public function counsellorRegistrationExists($counsellor_registration_number) {
        $query = "SELECT COUNT(*) FROM counsellors WHERE counsellor_registration_number = :counsellor_registration_number";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':counsellor_registration_number', $counsellor_registration_number, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Register a new counsellor
     */
    public function registerCousellor($cousellorData) {
        // Defensive check: required fields
        $requiredFields = [
            'full_name',
            'counsellor_registration_number',
            'certification_authority',
            'specialization',
            'email',
            'username',
            'password_hash'
        ];

        foreach ($requiredFields as $field) {
            if (empty($cousellorData[$field])) {
                throw new Exception("Missing required field: {$field}");
            }
        }

        try {
            $query = "INSERT INTO counsellors
                      (full_name, counsellor_registration_number, certification_authority, specialization,
                       years_experience, workplace, email, contact_number, username,
                       password_hash, status)
                      VALUES
                      (:full_name, :counsellor_registration_number, :certification_authority, :specialization,
                       :years_experience, :workplace, :email, :contact_number, :username,
                       :password_hash, :status)";

            $stmt = $this->db->prepare($query);

            // Debug: Log the data being inserted
            error_log('Cousellor registration attempt with data: ' . print_r($cousellorData, true));

            $stmt->bindValue(':full_name', $cousellorData['full_name'], PDO::PARAM_STR);
            $stmt->bindValue(':counsellor_registration_number', $cousellorData['counsellor_registration_number'], PDO::PARAM_STR);
            $stmt->bindValue(':certification_authority', $cousellorData['certification_authority'], PDO::PARAM_STR);
            $stmt->bindValue(':specialization', $cousellorData['specialization'], PDO::PARAM_STR);
            $stmt->bindValue(':years_experience', $cousellorData['years_experience'] ?? null, $cousellorData['years_experience'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
            $stmt->bindValue(':workplace', $cousellorData['workplace'] ?? null, $cousellorData['workplace'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':email', $cousellorData['email'], PDO::PARAM_STR);
            $stmt->bindValue(':contact_number', $cousellorData['contact_number'] ?? null, $cousellorData['contact_number'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':username', $cousellorData['username'], PDO::PARAM_STR);
            $stmt->bindValue(':password_hash', $cousellorData['password_hash'], PDO::PARAM_STR);
            $stmt->bindValue(':status', $cousellorData['status'], PDO::PARAM_STR);

            $result = $stmt->execute();

            if ($result) {
                error_log('Cousellor registration successful. Inserted ID: ' . $this->db->lastInsertId());
            } else {
                error_log('Cousellor registration failed. No error thrown but execute returned false.');
            }

            return $result;

        } catch (PDOException $e) {
            error_log('Cousellor Insert PDO Exception: ' . $e->getMessage());
            throw new Exception("Database error: " . $e->getMessage());
        } catch (Exception $e) {
            error_log('Cousellor Insert Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get counsellor by username
     */
    public function getCousellorByUsername($username) {
        $query = "SELECT * FROM counsellors WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get counsellor by email
     */
    public function getCousellorByEmail($email) {
        $query = "SELECT * FROM counsellors WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get counsellor by ID
     */
    public function getCousellorById($cousellorId) {
        $query = "SELECT * FROM counsellors WHERE counsellor_id = :cousellor_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':cousellor_id', $cousellorId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}