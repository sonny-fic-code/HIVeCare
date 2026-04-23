CREATE TABLE system_admin_counsellorAcc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    counsellor_registration_number VARCHAR(100) NOT NULL,
    certification_authority VARCHAR(255) NOT NULL,
    specialization VARCHAR(255) NOT NULL,
    years_experience INT NULL,
    workplace VARCHAR(255) NULL,
    email VARCHAR(255) NOT NULL,
    contact_number VARCHAR(20) NULL,
    username VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    account_status ENUM('pending', 'active', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);