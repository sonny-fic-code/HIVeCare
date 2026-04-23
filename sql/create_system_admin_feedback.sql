-- Create System Admin Feedback Table
CREATE TABLE IF NOT EXISTS system_admin_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_type ENUM('patient', 'doctor', 'labtech', 'hospital_admin', 'ngo_admin', 'counsellor') NOT NULL,
    feedback_title VARCHAR(255) NOT NULL,
    feedback_message TEXT NOT NULL,
    status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample feedback data (for testing)
-- Note: Actual data will be migrated from existing tables