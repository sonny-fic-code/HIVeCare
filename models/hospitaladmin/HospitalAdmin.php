<?php

class HospitalAdmin {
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
        $query = "SELECT COUNT(*) FROM hospital_admins WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if email already exists
     */
    public function emailExists($email) {
        $query = "SELECT COUNT(*) FROM hospital_admins WHERE email_address = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if employee ID already exists
     */
    public function employeeIdExists($employee_id) {
        $query = "SELECT COUNT(*) FROM hospital_admins WHERE employee_id = :employee_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':employee_id', $employee_id, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if official hospital email already exists
     */
    public function officialEmailExists($official_email) {
        $query = "SELECT COUNT(*) FROM hospital_admins WHERE official_hospital_email = :official_email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':official_email', $official_email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Register a new Hospital admin
     */
    public function registerHospitalAdmin($adminData) {
        // Defensive check: required fields
        $requiredFields = [
            'full_name',
            'employee_id',
            'designation_role',
            'affiliated_hospital',
            'email_address',
            'username',
            'password_hash'
        ];

        foreach ($requiredFields as $field) {
            if (empty($adminData[$field])) {
                throw new Exception("Missing required field: {$field}");
            }
        }

        try {
            $query = "INSERT INTO hospital_admins
                      (full_name, employee_id, designation_role, years_experience,
                       affiliated_hospital, email_address, contact_number,
                       hospital_address, official_hospital_email, username, password_hash, status)
                      VALUES
                      (:full_name, :employee_id, :designation_role, :years_experience,
                       :affiliated_hospital, :email_address, :contact_number,
                       :hospital_address, :official_hospital_email, :username, :password_hash, :status)";

            $stmt = $this->db->prepare($query);

            // Debug: Log the data being inserted
            error_log('Hospital Admin registration attempt with data: ' . print_r($adminData, true));

            $stmt->bindValue(':full_name', $adminData['full_name'], PDO::PARAM_STR);
            $stmt->bindValue(':employee_id', $adminData['employee_id'], PDO::PARAM_STR);
            $stmt->bindValue(':designation_role', $adminData['designation_role'], PDO::PARAM_STR);
            $stmt->bindValue(':years_experience', $adminData['years_experience'] ?? null, $adminData['years_experience'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
            $stmt->bindValue(':affiliated_hospital', $adminData['affiliated_hospital'], PDO::PARAM_STR);
            $stmt->bindValue(':email_address', $adminData['email_address'], PDO::PARAM_STR);
            $stmt->bindValue(':contact_number', $adminData['contact_number'] ?? null, $adminData['contact_number'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':hospital_address', $adminData['hospital_address'] ?? null, $adminData['hospital_address'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':official_hospital_email', $adminData['official_hospital_email'] ?? null, $adminData['official_hospital_email'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':username', $adminData['username'], PDO::PARAM_STR);
            $stmt->bindValue(':password_hash', $adminData['password_hash'], PDO::PARAM_STR);
            $stmt->bindValue(':status', $adminData['status'], PDO::PARAM_STR);

            $result = $stmt->execute();

            if ($result) {
                error_log('Hospital Admin registration successful. Inserted ID: ' . $this->db->lastInsertId());
            } else {
                error_log('Hospital Admin registration failed. No error thrown but execute returned false.');
            }

            return $result;

        } catch (PDOException $e) {
            error_log('Hospital Admin Insert PDO Exception: ' . $e->getMessage());
            throw new Exception("Database error: " . $e->getMessage());
        } catch (Exception $e) {
            error_log('Hospital Admin Insert Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get Hospital admin by username
     */
    public function getHospitalAdminByUsername($username) {
        $query = "SELECT * FROM hospital_admins WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get Hospital admin by email
     */
    public function getHospitalAdminByEmail($email) {
        $query = "SELECT * FROM hospital_admins WHERE email_address = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get Hospital admin by ID
     */
    public function getHospitalAdminById($adminId) {
        $query = "SELECT * FROM hospital_admins WHERE admin_id = :admin_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':admin_id', $adminId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}