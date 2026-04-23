-- Create lab_tech_facilitytest_results table
CREATE TABLE lab_tech_facilitytest_results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_code VARCHAR(50) NOT NULL,
    booking_id VARCHAR(100) NOT NULL,
    sample_type VARCHAR(100) NOT NULL,
    sample_date DATE NOT NULL,
    result_file VARCHAR(255),
    status ENUM('pending', 'completed', 'sent') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);