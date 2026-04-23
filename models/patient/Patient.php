<?php

class Patient {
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
        $query = "SELECT COUNT(*) FROM patients WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if email already exists
     */
    public function emailExists($email) {
        $query = "SELECT COUNT(*) FROM patients WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Register a new patient
     */
    public function registerPatient($patientData) {

        // Defensive check: required fields
        $requiredFields = ['patient_code', 'username', 'password_hash', 'email', 'status'];
        foreach ($requiredFields as $field) {
            if (empty($patientData[$field])) {
                throw new Exception("Missing required field: {$field}");
            }
        }

        try {
            $query = "INSERT INTO patients
                      (patient_code, username, password_hash, email, status)
                      VALUES
                      (:patient_code, :username, :password_hash, :email, :status)";

            $stmt = $this->db->prepare($query);

            $stmt->bindValue(':patient_code', $patientData['patient_code'], PDO::PARAM_STR);
            $stmt->bindValue(':username', $patientData['username'], PDO::PARAM_STR);
            $stmt->bindValue(':password_hash', $patientData['password_hash'], PDO::PARAM_STR);
            $stmt->bindValue(':email', $patientData['email'], PDO::PARAM_STR);
            $stmt->bindValue(':status', $patientData['status'], PDO::PARAM_STR);

            return $stmt->execute();

        } catch (PDOException $e) {
            // This will finally show the REAL reason insert fails
            die("Patient Insert Failed: " . $e->getMessage());
        }
    }

    /**
     * Get patient by username
     */
    public function getPatientByUsername($username) {
        $query = "SELECT * FROM patients WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get patient by email
     */
    public function getPatientByEmail($email) {
        $query = "SELECT * FROM patients WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get patient by ID
     */
    public function getPatientById($patientId) {
        $query = "SELECT * FROM patients WHERE patient_id = :patient_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':patient_id', $patientId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
