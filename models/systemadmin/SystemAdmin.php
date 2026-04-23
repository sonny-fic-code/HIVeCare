<?php

class SystemAdmin {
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
        $query = "SELECT COUNT(*) FROM system_admins WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if email already exists
     */
    public function emailExists($email) {
        $query = "SELECT COUNT(*) FROM system_admins WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Check if employee ID already exists
     */
    public function employeeIdExists($employee_id) {
        $query = "SELECT COUNT(*) FROM system_admins WHERE employee_id = :employee_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':employee_id', $employee_id, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Register a new system admin
     */
    public function registerSystemAdmin($systemAdminData) {
        // Defensive check: required fields
        $requiredFields = [
            'full_name',
            'employee_id',
            'designation_role',
            'organization',
            'email',
            'username',
            'password_hash'
        ];

        foreach ($requiredFields as $field) {
            if (empty($systemAdminData[$field])) {
                throw new Exception("Missing required field: {$field}");
            }
        }

        try {
            $query = "INSERT INTO system_admins
                      (full_name, employee_id, designation_role, years_experience,
                       organization, email, contact_number, username,
                       password_hash, status)
                      VALUES
                      (:full_name, :employee_id, :designation_role, :years_experience,
                       :organization, :email, :contact_number, :username,
                       :password_hash, :status)";

            $stmt = $this->db->prepare($query);

            $stmt->bindValue(':full_name', $systemAdminData['full_name'], PDO::PARAM_STR);
            $stmt->bindValue(':employee_id', $systemAdminData['employee_id'], PDO::PARAM_STR);
            $stmt->bindValue(':designation_role', $systemAdminData['designation_role'], PDO::PARAM_STR);
            $stmt->bindValue(':years_experience', $systemAdminData['years_experience'] ?? null, $systemAdminData['years_experience'] ? PDO::PARAM_INT : PDO::PARAM_NULL);
            $stmt->bindValue(':organization', $systemAdminData['organization'], PDO::PARAM_STR);
            $stmt->bindValue(':email', $systemAdminData['email'], PDO::PARAM_STR);
            $stmt->bindValue(':contact_number', $systemAdminData['contact_number'] ?? null, $systemAdminData['contact_number'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(':username', $systemAdminData['username'], PDO::PARAM_STR);
            $stmt->bindValue(':password_hash', $systemAdminData['password_hash'], PDO::PARAM_STR);
            $stmt->bindValue(':status', $systemAdminData['status'], PDO::PARAM_STR);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log('System Admin Insert PDO Exception: ' . $e->getMessage());
            throw new Exception("Database error: " . $e->getMessage());
        } catch (Exception $e) {
            error_log('System Admin Insert Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get system admin by username
     */
    public function getSystemAdminByUsername($username) {
        $query = "SELECT * FROM system_admins WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get system admin by email
     */
    public function getSystemAdminByEmail($email) {
        $query = "SELECT * FROM system_admins WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get system admin by ID
     */
    public function getSystemAdminById($systemAdminId) {
        $query = "SELECT * FROM system_admins WHERE systemadmin_id = :systemadmin_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':systemadmin_id', $systemAdminId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}