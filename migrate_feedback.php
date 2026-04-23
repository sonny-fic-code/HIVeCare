<?php
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    // Migrate patient feedback
    $query = "INSERT INTO system_admin_feedback (user_id, user_type, feedback_title, feedback_message, status, created_at, updated_at)
              SELECT patient_id, 'patient', feedback_title, feedback_message, status, created_at, updated_at
              FROM patient_feedback";
    $stmt = $db->prepare($query);
    $stmt->execute();

    // Migrate doctors feedback
    $query = "INSERT INTO system_admin_feedback (user_id, user_type, feedback_title, feedback_message, status, created_at, updated_at)
              SELECT doctor_id, 'doctor', feedback_title, feedback_message, status, created_at, updated_at
              FROM doctors_feedback";
    $stmt = $db->prepare($query);
    $stmt->execute();

    // Migrate labtech feedback
    $query = "INSERT INTO system_admin_feedback (user_id, user_type, feedback_title, feedback_message, status, created_at, updated_at)
              SELECT lab_tech_id, 'labtech', feedback_title, feedback_message, status, created_at, updated_at
              FROM labtech_feedback";
    $stmt = $db->prepare($query);
    $stmt->execute();

    // Migrate hospital admins feedback
    $query = "INSERT INTO system_admin_feedback (user_id, user_type, feedback_title, feedback_message, status, created_at, updated_at)
              SELECT hospital_admin_id, 'hospital_admin', feedback_title, feedback_message, status, created_at, updated_at
              FROM hospital_admins_feedback";
    $stmt = $db->prepare($query);
    $stmt->execute();

    // Migrate NGO admins feedback
    $query = "INSERT INTO system_admin_feedback (user_id, user_type, feedback_title, feedback_message, status, created_at, updated_at)
              SELECT ngo_admin_id, 'ngo_admin', feedback_title, feedback_message, status, created_at, updated_at
              FROM ngo_admins_feedback";
    $stmt = $db->prepare($query);
    $stmt->execute();

    echo "Feedback migration completed successfully.";

} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage();
}
?>