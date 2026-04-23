<?php
require_once 'config/database.php';
require_once 'models/ngoadmin/NGOAdminFeedback.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        die("Database connection failed");
    }

    echo "Database connected successfully\n";

    $feedbackModel = new NGOAdminFeedback($db);

    // Test submit feedback
    echo "Testing submitFeedback...\n";
    $result = $feedbackModel->submitFeedback(1, 'Test Model Feedback', 'This is a test feedback message from the model.');
    if ($result) {
        echo "Feedback submitted successfully. ID: $result\n";
    } else {
        echo "Failed to submit feedback\n";
    }

    // Test get feedback by admin
    echo "\nTesting getFeedbackByAdmin...\n";
    $feedback = $feedbackModel->getFeedbackByAdmin(1);
    echo "Found " . count($feedback) . " feedback entries for admin 1\n";
    foreach (array_slice($feedback, 0, 3) as $item) {
        echo "- ID: {$item['id']}, Title: {$item['feedback_title']}, Status: {$item['status']}\n";
    }

    // Test get feedback count
    echo "\nTesting getFeedbackCount...\n";
    $count = $feedbackModel->getFeedbackCount(1);
    echo "Total feedback count for admin 1: $count\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>