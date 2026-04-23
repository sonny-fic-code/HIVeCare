<?php

class LabTechnicianNGO {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Count lab technicians by workplace
     */
    public function countByNGO($ngo_name) {
        $query = "SELECT COUNT(*) FROM lab_technicians WHERE workplace = :ngo_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ngo_name', $ngo_name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * Get all lab technicians by workplace
     */
    public function getAllByNGO($ngo_name) {
        $query = "SELECT lab_tech_id, full_name, department FROM lab_technicians WHERE workplace = :ngo_name ORDER BY full_name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ngo_name', $ngo_name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}