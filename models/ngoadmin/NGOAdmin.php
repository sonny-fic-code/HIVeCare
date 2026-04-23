<?php

class NGOAdmin {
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
        $query = "SELECT COUNT(*) FROM ngo_admins WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if email already exists
     */
    public function emailExists($email) {
        $query = "SELECT COUNT(*) FROM ngo_admins WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if employee ID already exists
     */
    public function employeeIdExists($employee_id) {
        $query = "SELECT COUNT(*) FROM ngo_admins WHERE employee_id = :employee_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':employee_id', $employee_id, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Register a new NGO admin
     */
    public function registerNGOAdmin($adminData) {
        // Defensive check: required fields
        $requiredFields = [
            'full_name',
            'employee_id',
            'designation',
            'ngo_name',
            'email',
            'username',
            'password_hash'
        ];

        foreach ($requiredFields as $field) {
            if (empty($adminData[$field])) {
                throw new Exception("Missing required field: {$field}");
            }
        }

        try {
            $query = "INSERT INTO ngo_admins
                      (full_name, employee_id, designation, years_experience,
                       ngo_name, email, contact_number, office_address, username,
                       password_hash, status)
                      VALUES
                      (:full_name, :employee_id, :designation, :years_experience,
                       :ngo_name, :email, :contact_number, :office_address, :username,
                       :password_hash, :status)";

            $stmt = $this->db->prepare($query);

            // Debug: Log the data being inserted
            error_log('NGO Admin registration attempt with data: ' . print_r($adminData, true));

            $stmt->bindValue(':full_name', $adminData['full_name'], PDO::PARAM_STR);
            $stmt->bindValue(':employee_id', $adminData['employee_id'], PDO::PARAM_STR);
            $stmt->bindValue(':designation', $adminData['designation'], PDO::PARAM_STR);
            $stmt->bindValue(':years_experience', $adminData['years_experience'] ?? null, $adminData['years_experience'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
            $stmt->bindValue(':ngo_name', $adminData['ngo_name'], PDO::PARAM_STR);
            $stmt->bindValue(':email', $adminData['email'], PDO::PARAM_STR);
            $stmt->bindValue(':contact_number', $adminData['contact_number'] ?? null, $adminData['contact_number'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':office_address', $adminData['office_address'] ?? null, $adminData['office_address'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':username', $adminData['username'], PDO::PARAM_STR);
            $stmt->bindValue(':password_hash', $adminData['password_hash'], PDO::PARAM_STR);
            $stmt->bindValue(':status', $adminData['status'], PDO::PARAM_STR);

            $result = $stmt->execute();

            if ($result) {
                error_log('NGO Admin registration successful. Inserted ID: ' . $this->db->lastInsertId());
            } else {
                error_log('NGO Admin registration failed. No error thrown but execute returned false.');
            }

            return $result;

        } catch (PDOException $e) {
            error_log('NGO Admin Insert PDO Exception: ' . $e->getMessage());
            throw new Exception("Database error: " . $e->getMessage());
        } catch (Exception $e) {
            error_log('NGO Admin Insert Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get NGO admin by username
     */
    public function getNGOAdminByUsername($username) {
        $query = "SELECT * FROM ngo_admins WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get NGO admin by email
     */
    public function getNGOAdminByEmail($email) {
        $query = "SELECT * FROM ngo_admins WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get NGO admin by ID
     */
    public function getNGOAdminById($adminId) {
        $query = "SELECT * FROM ngo_admins WHERE admin_id = :admin_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':admin_id', $adminId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}