-- Create Doctors Feedback Table
CREATE TABLE IF NOT EXISTS doctors_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT NOT NULL,
    feedback_title VARCHAR(255) NOT NULL,
    feedback_message TEXT NOT NULL,
    status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (doctor_id) REFERENCES personnel(id) ON DELETE CASCADE
);

-- Insert sample feedback data
INSERT INTO doctors_feedback (doctor_id, feedback_title, feedback_message, status) VALUES
(1, 'Appointment Scheduling Issue', 'The appointment scheduling system sometimes shows unavailable time slots as available. This leads to double bookings.', 'pending'),
(2, 'Patient Records Access Problem', 'I\'m having trouble accessing some patient consultation notes. The system shows "access denied" for records I should have access to.', 'reviewed'),
(1, 'Mobile App Suggestion', 'It would be helpful if the mobile app had a quick way to mark appointments as completed with preset notes.', 'pending');