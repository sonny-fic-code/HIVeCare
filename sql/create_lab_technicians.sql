CREATE TABLE lab_technicians (
    lab_tech_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    lab_license_number VARCHAR(100) NOT NULL UNIQUE,
    license_authority VARCHAR(255) NOT NULL,
    department VARCHAR(100) NOT NULL,
    years_experience INT NULL,
    workplace VARCHAR(255) NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    contact_number VARCHAR(20) NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    status ENUM('pending', 'active', 'inactive') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);