<?php

class DoctorHospital {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Count doctors by affiliated hospital
     */
    public function countByHospital($hospital_name) {
        $query = "SELECT COUNT(*) FROM doctors WHERE affiliated_hospital = :hospital_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * Get all doctors by affiliated hospital
     */
    public function getAllByHospital($hospital_name) {
        $query = "SELECT doctor_id, full_name, specialty FROM doctors WHERE affiliated_hospital = :hospital_name ORDER BY full_name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}