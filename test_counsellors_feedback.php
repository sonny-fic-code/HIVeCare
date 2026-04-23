<?php
// Test script for counsellors feedback insertion
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        die("Database connection failed");
    }

    echo "Database connected successfully\n";

    // Test insert into counsellors_feedback
    $query = "INSERT INTO counsellors_feedback (counsellor_id, feedback_title, feedback_message, status, created_at)
              VALUES (:counsellor_id, :title, :message, 'pending', NOW())";

    $stmt = $db->prepare($query);
    $result = $stmt->execute([
        ':counsellor_id' => 1, // Test counsellor ID
        ':title' => 'Test Counsellor Feedback Title',
        ':message' => 'Test feedback message from counsellor'
    ]);

    if ($result) {
        echo "Counsellors feedback inserted successfully. ID: " . $db->lastInsertId() . "\n";
    } else {
        echo "Failed to insert counsellors feedback\n";
    }

    // Test select
    $query = "SELECT * FROM counsellors_feedback WHERE counsellor_id = 1 ORDER BY created_at DESC LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "\nRecent counsellors feedback for counsellor ID 1:\n";
    foreach ($feedback as $item) {
        echo "- ID: {$item['id']}, Title: {$item['feedback_title']}, Status: {$item['status']}\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
?>