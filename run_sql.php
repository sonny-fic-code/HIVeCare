<?php
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    $sql = file_get_contents('sql/create_patient_feedback.sql');
    $db->exec($sql);

    echo "patient_feedback table created successfully!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>