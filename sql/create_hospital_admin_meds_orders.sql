-- Create hospital_admin_meds_orders table for tracking preventive medication orders
-- This table stores medication orders placed by patients from hospitals

CREATE TABLE IF NOT EXISTS hospital_admin_meds_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_code VARCHAR(50) NOT NULL,
    order_id VARCHAR(50) NOT NULL,
    medication_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    delivery_address TEXT NOT NULL,
    order_date DATE NOT NULL,
    delivery_date DATE NULL,
    delivery_status ENUM('pending', 'started_delivery', 'delivered', 'cancelled') DEFAULT 'pending',
    hospital_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_hospital_name (hospital_name),
    INDEX idx_delivery_status (delivery_status),
    INDEX idx_patient_code (patient_code),
    INDEX idx_order_id (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Note: hospital_name should match the hospital_admin's affiliated_hospital value to filter correctly