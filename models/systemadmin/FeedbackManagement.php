<?php
class FeedbackManagement {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllFeedback() {
        $query = "SELECT
                     f.id,
                     f.user_id,
                     CASE
                         WHEN f.user_type = 'patient' THEN p.username
                         WHEN f.user_type = 'doctor' THEN d.username
                         WHEN f.user_type = 'labtech' THEN l.username
                         WHEN f.user_type = 'hospital_admin' THEN ha.username
                         WHEN f.user_type = 'ngo_admin' THEN na.username
                         WHEN f.user_type = 'counsellor' THEN c.username
                     END as user_name,
                     f.feedback_title,
                     f.feedback_message,
                     f.status,
                     f.created_at,
                     f.updated_at,
                     f.user_type
                   FROM system_admin_feedback f
                   LEFT JOIN patients p ON f.user_type = 'patient' AND f.user_id = p.patient_id
                   LEFT JOIN doctors d ON f.user_type = 'doctor' AND f.user_id = d.doctor_id
                   LEFT JOIN lab_technicians l ON f.user_type = 'labtech' AND f.user_id = l.lab_tech_id
                   LEFT JOIN hospital_admins ha ON f.user_type = 'hospital_admin' AND f.user_id = ha.admin_id
                   LEFT JOIN ngo_admins na ON f.user_type = 'ngo_admin' AND f.user_id = na.admin_id
                   LEFT JOIN counsellors c ON f.user_type = 'counsellor' AND f.user_id = c.counsellor_id
                   ORDER BY f.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $feedbacks;
    }

    public function updateFeedbackStatus($feedbackId, $userType, $status) {
        $query = "UPDATE system_admin_feedback SET status = :status, updated_at = CURRENT_TIMESTAMP WHERE id = :id AND user_type = :user_type";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $feedbackId);
        $stmt->bindParam(':user_type', $userType);

        return $stmt->execute();
    }

    public function deleteFeedback($feedbackId, $userType) {
        $query = "DELETE FROM system_admin_feedback WHERE id = :id AND user_type = :user_type";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $feedbackId);
        $stmt->bindParam(':user_type', $userType);

        return $stmt->execute();
    }
}
?>