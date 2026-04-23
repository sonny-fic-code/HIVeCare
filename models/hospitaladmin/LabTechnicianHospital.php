<?php

class LabTechnicianHospital {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Count lab technicians by affiliated hospital
     */
    public function countByHospital($hospital_name) {
        $query = "SELECT COUNT(*) FROM lab_technicians WHERE affiliated_hospital = :hospital_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * Get all lab technicians by affiliated hospital
     */
    public function getAllByHospital($hospital_name) {
        $query = "SELECT lab_tech_id, full_name, department FROM lab_technicians WHERE affiliated_hospital = :hospital_name ORDER BY full_name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}