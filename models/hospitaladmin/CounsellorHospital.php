<?php

class CounsellorHospital {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Count counsellors by affiliated hospital
     */
    public function countByHospital($hospital_name) {
        $query = "SELECT COUNT(*) FROM counsellors WHERE affiliated_hospital = :hospital_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * Get all counsellors by affiliated hospital
     */
    public function getAllByHospital($hospital_name) {
        $query = "SELECT counsellor_id, full_name, specialization FROM counsellors WHERE affiliated_hospital = :hospital_name ORDER BY full_name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':hospital_name', $hospital_name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}