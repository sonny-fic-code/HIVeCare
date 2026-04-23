<?php
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        die("Database connection failed");
    }

    echo "Database connected successfully\n";

    // Check if ngo_admins_feedback table exists
    $result = $db->query("SHOW TABLES LIKE 'ngo_admins_feedback'");
    if ($result->rowCount() == 0) {
        echo "ngo_admins_feedback table does not exist!\n";

        // Try to create it
        echo "Creating ngo_admins_feedback table...\n";
        $createQuery = file_get_contents('sql/create_ngo_admins_feedback.sql');
        $db->exec($createQuery);
        echo "Table created successfully\n";
    } else {
        echo "ngo_admins_feedback table exists\n";

        // Check table structure
        $result = $db->query("DESCRIBE ngo_admins_feedback");
        echo "Table structure:\n";
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            echo "- {$row['Field']}: {$row['Type']}\n";
        }
    }

    // Test insert
    echo "\nTesting insert...\n";
    $query = "INSERT INTO ngo_admins_feedback (ngo_admin_id, feedback_title, feedback_message, status, created_at)
              VALUES (:ngo_admin_id, :title, :message, 'pending', NOW())";

    $stmt = $db->prepare($query);
    $result = $stmt->execute([
        ':ngo_admin_id' => 1, // Test NGO admin ID
        ':title' => 'Test NGO Admin Feedback Title',
        ':message' => 'Test feedback message from NGO admin'
    ]);

    if ($result) {
        echo "Insert successful. ID: " . $db->lastInsertId() . "\n";
    } else {
        echo "Insert failed\n";
    }

    // Test select
    echo "\nTesting select...\n";
    $query = "SELECT * FROM ngo_admins_feedback ORDER BY created_at DESC LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "\nRecent NGO admin feedback:\n";
    foreach ($feedback as $item) {
        echo "- ID: {$item['id']}, Title: {$item['feedback_title']}, Status: {$item['status']}\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>