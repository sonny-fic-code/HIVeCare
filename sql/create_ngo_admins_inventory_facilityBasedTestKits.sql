CREATE TABLE ngo_admins_inventory_facilityBasedTestKits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    test_type VARCHAR(255) NOT NULL,
    ngo_name VARCHAR(255) NULL,
    stock_count INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_ngo_name (ngo_name)
);

-- Note: Default inventory rows are seeded per NGO upon first access via application code.
