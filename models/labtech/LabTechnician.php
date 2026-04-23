<?php

class LabTechnician {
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
        $query = "SELECT COUNT(*) FROM lab_technicians WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if email already exists
     */
    public function emailExists($email) {
        $query = "SELECT COUNT(*) FROM lab_technicians WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if lab license number already exists
     */
    public function labLicenseExists($lab_license_number) {
        $query = "SELECT COUNT(*) FROM lab_technicians WHERE lab_license_number = :lab_license_number";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':lab_license_number', $lab_license_number, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Register a new lab technician
     */
    public function registerLabTechnician($labTechnicianData) {
        // Defensive check: required fields
        $requiredFields = [
            'full_name',
            'lab_license_number',
            'license_authority',
            'department',
            'email',
            'username',
            'password_hash'
        ];

        foreach ($requiredFields as $field) {
            if (empty($labTechnicianData[$field])) {
                throw new Exception("Missing required field: {$field}");
            }
        }

        try {
            $query = "INSERT INTO lab_technicians
                      (full_name, lab_license_number, license_authority, department,
                       years_experience, workplace, email, contact_number, username,
                       password_hash, status)
                      VALUES
                      (:full_name, :lab_license_number, :license_authority, :department,
                       :years_experience, :workplace, :email, :contact_number, :username,
                       :password_hash, :status)";

            $stmt = $this->db->prepare($query);

            // Debug: Log the data being inserted
            error_log('Lab Technician registration attempt with data: ' . print_r($labTechnicianData, true));

            $stmt->bindValue(':full_name', $labTechnicianData['full_name'], PDO::PARAM_STR);
            $stmt->bindValue(':lab_license_number', $labTechnicianData['lab_license_number'], PDO::PARAM_STR);
            $stmt->bindValue(':license_authority', $labTechnicianData['license_authority'], PDO::PARAM_STR);
            $stmt->bindValue(':department', $labTechnicianData['department'], PDO::PARAM_STR);
            $stmt->bindValue(':years_experience', $labTechnicianData['years_experience'] ?? null, $labTechnicianData['years_experience'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
            $stmt->bindValue(':workplace', $labTechnicianData['workplace'] ?? null, $labTechnicianData['workplace'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':email', $labTechnicianData['email'], PDO::PARAM_STR);
            $stmt->bindValue(':contact_number', $labTechnicianData['contact_number'] ?? null, $labTechnicianData['contact_number'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':username', $labTechnicianData['username'], PDO::PARAM_STR);
            $stmt->bindValue(':password_hash', $labTechnicianData['password_hash'], PDO::PARAM_STR);
            $stmt->bindValue(':status', $labTechnicianData['status'], PDO::PARAM_STR);

            $result = $stmt->execute();

            if ($result) {
                error_log('Lab Technician registration successful. Inserted ID: ' . $this->db->lastInsertId());
            } else {
                error_log('Lab Technician registration failed. No error thrown but execute returned false.');
            }

            return $result;

        } catch (PDOException $e) {
            error_log('Lab Technician Insert PDO Exception: ' . $e->getMessage());
            throw new Exception("Database error: " . $e->getMessage());
        } catch (Exception $e) {
            error_log('Lab Technician Insert Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get lab technician by username
     */
    public function getLabTechnicianByUsername($username) {
        $query = "SELECT * FROM lab_technicians WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get lab technician by email
     */
    public function getLabTechnicianByEmail($email) {
        $query = "SELECT * FROM lab_technicians WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get lab technician by ID
     */
    public function getLabTechnicianById($labTechId) {
        $query = "SELECT * FROM lab_technicians WHERE lab_tech_id = :lab_tech_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':lab_tech_id', $labTechId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}