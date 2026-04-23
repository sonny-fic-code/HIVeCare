-- Create Counsellors Feedback Table
CREATE TABLE IF NOT EXISTS counsellors_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    counsellor_id INT NOT NULL,
    feedback_title VARCHAR(255) NOT NULL,
    feedback_message TEXT NOT NULL,
    status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (counsellor_id) REFERENCES counsellors(counsellor_id) ON DELETE CASCADE
);

-- Insert sample feedback data
INSERT INTO counsellors_feedback (counsellor_id, feedback_title, feedback_message, status) VALUES
(1, 'Session Scheduling Issue', 'The session scheduling system is not displaying available slots correctly for counselling appointments.', 'pending'),
(2, 'Patient Notes Access Problem', 'I\'m unable to access patient counselling notes from previous sessions. The system shows "access denied".', 'reviewed'),
(1, 'Resource Suggestion', 'It would be helpful to have more resources available for clients dealing with specific mental health issues.', 'pending');