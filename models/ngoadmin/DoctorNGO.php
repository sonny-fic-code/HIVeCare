<?php

class DoctorNGO {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Count doctors by workplace
     */
    public function countByNGO($ngo_name) {
        $query = "SELECT COUNT(*) FROM doctors WHERE workplace = :ngo_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ngo_name', $ngo_name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * Get all doctors by workplace
     */
    public function getAllByNGO($ngo_name) {
        $query = "SELECT doctor_id, full_name, specialty FROM doctors WHERE workplace = :ngo_name ORDER BY full_name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ngo_name', $ngo_name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}