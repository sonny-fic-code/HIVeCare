<?php
// Test script for counsellor feedback insertion
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        die("Database connection failed");
    }

    echo "Database connected successfully\n";

    // Test insert into system_admin_feedback
    $query = "INSERT INTO system_admin_feedback (user_id, user_type, feedback_title, feedback_message, status, created_at)
              VALUES (:user_id, 'counsellor', :title, :message, 'pending', NOW())";

    $stmt = $db->prepare($query);
    $result = $stmt->execute([
        ':user_id' => 1, // Test counsellor ID
        ':title' => 'Test Feedback Title',
        ':message' => 'Test feedback message from counsellor'
    ]);

    if ($result) {
        echo "Feedback inserted successfully. ID: " . $db->lastInsertId() . "\n";
    } else {
        echo "Failed to insert feedback\n";
    }

    // Test select all
    $query = "SELECT * FROM system_admin_feedback ORDER BY created_at DESC LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $all_feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "\nAll recent feedback:\n";
    foreach ($all_feedback as $item) {
        echo "- ID: {$item['id']}, User Type: {$item['user_type']}, Title: {$item['feedback_title']}, Status: {$item['status']}\n";
    }

    // Test select counsellor only
    $query = "SELECT * FROM system_admin_feedback WHERE user_type = 'counsellor' ORDER BY created_at DESC LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "\nRecent counsellor feedback:\n";
    foreach ($feedback as $item) {
        echo "- ID: {$item['id']}, Title: {$item['feedback_title']}, Status: {$item['status']}\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
?>