-- Create Hospital Admins Feedback Table
CREATE TABLE IF NOT EXISTS hospital_admins_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hospital_admin_id INT NOT NULL,
    feedback_title VARCHAR(255) NOT NULL,
    feedback_message TEXT NOT NULL,
    status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (hospital_admin_id) REFERENCES hospital_admins(admin_id) ON DELETE CASCADE
);

-- Insert sample feedback data
INSERT INTO hospital_admins_feedback (hospital_admin_id, feedback_title, feedback_message, status) VALUES
(1, 'Inventory Management Issue', 'The inventory tracking system is not updating quantities properly when orders are placed. This is causing discrepancies in our stock levels.', 'pending'),
(1, 'Program Coordination Problem', 'There seems to be an issue with scheduling doctor appointments. Some appointments are being double-booked.', 'reviewed'),
(1, 'User Interface Suggestion', 'The dashboard could benefit from better mobile responsiveness. The charts don\'t display well on smaller screens.', 'pending');