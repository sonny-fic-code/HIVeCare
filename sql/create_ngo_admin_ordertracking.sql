-- Create ngo_admin_ordertracking table
CREATE TABLE ngo_admin_ordertracking (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_code VARCHAR(50) NOT NULL,
    address VARCHAR(255) NOT NULL,
    test_kit_type VARCHAR(100) NOT NULL,
    status ENUM('pending', 'assigned_driver', 'delivered') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);