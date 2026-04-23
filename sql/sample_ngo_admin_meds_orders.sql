-- Sample data for ngo_admin_meds_orders table
-- Run this after creating the table to test the medication orders functionality

INSERT INTO ngo_admin_meds_orders (
    patient_code,
    order_id,
    medication_name,
    quantity,
    delivery_address,
    order_date,
    delivery_date,
    delivery_status,
    hospital_name
) VALUES
('PAT001', 'MED001', 'Paracetamol 500mg', 30, '123 Main Street, City, State 12345', '2024-01-15', NULL, 'pending', 'City General Hospital'),
('PAT002', 'MED002', 'Ibuprofen 200mg', 20, '456 Oak Avenue, City, State 12345', '2024-01-16', '2024-01-18', 'delivered', 'City General Hospital'),
('PAT003', 'MED003', 'Amoxicillin 250mg', 15, '789 Pine Road, City, State 12345', '2024-01-17', NULL, 'started_delivery', 'City General Hospital'),
('PAT004', 'MED004', 'Vitamin D3 1000IU', 60, '321 Elm Street, City, State 12345', '2024-01-18', NULL, 'pending', 'City General Hospital'),
('PAT005', 'MED005', 'Omeprazole 20mg', 28, '654 Maple Drive, City, State 12345', '2024-01-19', '2024-01-20', 'delivered', 'City General Hospital');