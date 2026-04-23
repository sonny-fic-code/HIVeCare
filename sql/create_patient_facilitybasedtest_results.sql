-- Create patient_facilitybasedtest_results table
CREATE TABLE patient_facilitybasedtest_results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    booking_id VARCHAR(100) NOT NULL,
    sample_type VARCHAR(100) NOT NULL,
    sample_date DATE NOT NULL,
    result_file VARCHAR(255),
    status ENUM('pending', 'completed', 'sent') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_patient (patient_id)
);