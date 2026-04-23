CREATE TABLE system_admin_hospitaladminAcc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    employee_id VARCHAR(100) NOT NULL,
    designation_role VARCHAR(255) NOT NULL,
    years_experience INT NULL,
    affiliated_hospital VARCHAR(255) NOT NULL,
    email_address VARCHAR(255) NOT NULL,
    contact_number VARCHAR(20) NULL,
    hospital_address TEXT NULL,
    official_hospital_email VARCHAR(255) NULL,
    username VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    account_status ENUM('pending', 'active', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);