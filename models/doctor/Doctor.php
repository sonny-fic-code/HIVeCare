<?php

class Doctor {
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
        $query = "SELECT COUNT(*) FROM doctors WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if email already exists
     */
    public function emailExists($email) {
        $query = "SELECT COUNT(*) FROM doctors WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if medical license number already exists
     */
    public function medicalLicenseExists($medical_license_number) {
        $query = "SELECT COUNT(*) FROM doctors WHERE medical_license_number = :medical_license_number";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':medical_license_number', $medical_license_number, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Register a new doctor
     */
    public function registerDoctor($doctorData) {
        // Defensive check: required fields
        $requiredFields = [
            'full_name',
            'medical_license_number',
            'license_authority',
            'specialty',
            'email',
            'username',
            'password_hash'
        ];

        foreach ($requiredFields as $field) {
            if (empty($doctorData[$field])) {
                throw new Exception("Missing required field: {$field}");
            }
        }

        try {
            $query = "INSERT INTO doctors
                      (full_name, medical_license_number, license_authority, specialty,
                       years_experience, workplace, email, contact_number, username,
                       password_hash, status)
                      VALUES
                      (:full_name, :medical_license_number, :license_authority, :specialty,
                       :years_experience, :workplace, :email, :contact_number, :username,
                       :password_hash, :status)";

            $stmt = $this->db->prepare($query);

            // Debug: Log the data being inserted
            error_log('Doctor registration attempt with data: ' . print_r($doctorData, true));

            $stmt->bindValue(':full_name', $doctorData['full_name'], PDO::PARAM_STR);
            $stmt->bindValue(':medical_license_number', $doctorData['medical_license_number'], PDO::PARAM_STR);
            $stmt->bindValue(':license_authority', $doctorData['license_authority'], PDO::PARAM_STR);
            $stmt->bindValue(':specialty', $doctorData['specialty'], PDO::PARAM_STR);
            $stmt->bindValue(':years_experience', $doctorData['years_experience'] ?? null, $doctorData['years_experience'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
            $stmt->bindValue(':workplace', $doctorData['workplace'] ?? null, $doctorData['workplace'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':email', $doctorData['email'], PDO::PARAM_STR);
            $stmt->bindValue(':contact_number', $doctorData['contact_number'] ?? null, $doctorData['contact_number'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':username', $doctorData['username'], PDO::PARAM_STR);
            $stmt->bindValue(':password_hash', $doctorData['password_hash'], PDO::PARAM_STR);
            $stmt->bindValue(':status', $doctorData['status'], PDO::PARAM_STR);

            $result = $stmt->execute();

            if ($result) {
                error_log('Doctor registration successful. Inserted ID: ' . $this->db->lastInsertId());
            } else {
                error_log('Doctor registration failed. No error thrown but execute returned false.');
            }

            return $result;

        } catch (PDOException $e) {
            error_log('Doctor Insert PDO Exception: ' . $e->getMessage());
            throw new Exception("Database error: " . $e->getMessage());
        } catch (Exception $e) {
            error_log('Doctor Insert Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get doctor by username
     */
    public function getDoctorByUsername($username) {
        $query = "SELECT * FROM doctors WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get doctor by email
     */
    public function getDoctorByEmail($email) {
        $query = "SELECT * FROM doctors WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get doctor by ID
     */
    public function getDoctorById($doctorId) {
        $query = "SELECT * FROM doctors WHERE doctor_id = :doctor_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':doctor_id', $doctorId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get all pending doctors
     */
    public function getPendingDoctors() {
        $query = "SELECT doctor_id, full_name, medical_license_number, license_authority, specialty, email, contact_number, workplace, created_at FROM doctors WHERE status = 'pending' ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update doctor status
     */
    public function updateDoctorStatus($doctorId, $status) {
        $query = "UPDATE doctors SET status = :status WHERE doctor_id = :doctor_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':doctor_id', $doctorId, PDO::PARAM_INT);

        return $stmt->execute();
    }
}