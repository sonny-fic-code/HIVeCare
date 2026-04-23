<?php
/**
 * Database Configuration
 *
 * This file contains the database connection configuration
 * for the healthcare management system.
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'project';
    private $username = 'root';
    private $password = '';
    private $conn;

    /**
     * Get database connection
     *
     * @return PDO|null Returns database connection or null on failure
     */
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $this->conn;
        } catch(PDOException $exception) {
            error_log("Database connection error: " . $exception->getMessage());
            return null;
        }
    }
}
