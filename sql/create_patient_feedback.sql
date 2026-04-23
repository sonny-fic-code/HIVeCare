-- Create Patient Feedback Table
CREATE TABLE IF NOT EXISTS patient_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    feedback_title VARCHAR(255) NOT NULL,
    feedback_message TEXT NOT NULL,
    status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE
);

-- Insert sample feedback data
INSERT INTO patient_feedback (patient_id, feedback_title, feedback_message, status) VALUES
(1, 'Appointment Scheduling Issue', 'The appointment booking system is not working properly. I keep getting errors when trying to schedule an appointment.', 'pending'),
(2, 'Test Results Delay', 'My test results are taking too long to appear in the system. Please improve the turnaround time.', 'reviewed'),
(1, 'Medication Pickup Problem', 'The medication pickup process is confusing and the instructions are not clear.', 'pending');