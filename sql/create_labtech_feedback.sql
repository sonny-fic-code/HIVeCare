-- Create Lab Tech Feedback Table
CREATE TABLE IF NOT EXISTS labtech_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lab_tech_id INT NOT NULL,
    feedback_title VARCHAR(255) NOT NULL,
    feedback_message TEXT NOT NULL,
    status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (lab_tech_id) REFERENCES lab_technicians(lab_tech_id) ON DELETE CASCADE
);

-- Insert sample feedback data
INSERT INTO labtech_feedback (lab_tech_id, feedback_title, feedback_message, status) VALUES
(1, 'Equipment Maintenance Issue', 'The centrifuge in Lab 3 has been making unusual noises during operation. This might affect test accuracy and needs immediate attention.', 'pending'),
(2, 'Supply Inventory Problem', 'We are running low on HIV test kits. The current stock will only last for 2 more days at the current testing rate.', 'reviewed'),
(1, 'Software Update Request', 'The lab management software needs an update. The current version is slow when processing multiple test results simultaneously.', 'pending');