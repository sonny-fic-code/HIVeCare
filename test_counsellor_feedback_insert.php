<?php
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        die("Database connection failed");
    }

    echo "Database connected successfully\n";

    // Check if counsellors_feedback table exists
    $result = $db->query("SHOW TABLES LIKE 'counsellors_feedback'");
    if ($result->rowCount() == 0) {
        echo "counsellors_feedback table does not exist!\n";

        // Try to create it
        echo "Creating counsellors_feedback table...\n";
        $createQuery = "CREATE TABLE IF NOT EXISTS counsellors_feedback (
            id INT AUTO_INCREMENT PRIMARY KEY,
            counsellor_id INT NOT NULL,
            feedback_title VARCHAR(255) NOT NULL,
            feedback_message TEXT NOT NULL,
            status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (counsellor_id) REFERENCES counsellors(counsellor_id) ON DELETE CASCADE
        )";
        $db->exec($createQuery);
        echo "Table created successfully\n";
    } else {
        echo "counsellors_feedback table exists\n";

        // Check table structure
        $result = $db->query("DESCRIBE counsellors_feedback");
        echo "Table structure:\n";
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            echo "- {$row['Field']}: {$row['Type']}\n";
        }
    }

    // Test insert
    echo "\nTesting insert...\n";
    $query = "INSERT INTO counsellors_feedback (counsellor_id, feedback_title, feedback_message, status, created_at)
              VALUES (:counsellor_id, :title, :message, 'pending', NOW())";

    $stmt = $db->prepare($query);
    $result = $stmt->execute([
        ':counsellor_id' => 1, // Test counsellor ID
        ':title' => 'Test Counsellor Feedback Title',
        ':message' => 'Test feedback message from counsellor'
    ]);

    if ($result) {
        echo "Insert successful. ID: " . $db->lastInsertId() . "\n";
    } else {
        $errorInfo = $stmt->errorInfo();
        echo "Insert failed. PDO Error: " . implode(', ', $errorInfo) . "\n";
    }

    // Test select
    echo "\nTesting select...\n";
    $query = "SELECT * FROM counsellors_feedback ORDER BY created_at DESC LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Recent counsellor feedback:\n";
    foreach ($feedback as $item) {
        echo "- ID: {$item['id']}, Title: {$item['feedback_title']}, Status: {$item['status']}\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
?>