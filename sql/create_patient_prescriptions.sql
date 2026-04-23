-- Create patient_prescription_records table
CREATE TABLE IF NOT EXISTS `patient_prescription_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_name` varchar(255) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `prescription_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `appointment_id` (`appointment_id`),
  KEY `patient_id` (`patient_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data
INSERT INTO `patient_prescription_records` (`appointment_id`, `doctor_name`, `appointment_date`, `appointment_time`, `prescription_text`) VALUES
(1, 'Dr. Sarah Johnson', '2024-03-15', '10:30:00', 'Medications:\n- Paracetamol 500mg: Take 1 tablet every 6 hours as needed for pain/fever (Quantity: 20)\n- Ibuprofen 200mg: Take 1 tablet every 8 hours as needed for pain (Quantity: 15)\n\nDoctor\'s Notes: Patient presented with symptoms of fatigue and mild fever. Prescribed rest and symptomatic relief. Follow-up in 1 week if symptoms persist.'),
(2, 'Dr. John Smith', '2024-03-10', '14:00:00', 'Medications:\n- Amoxicillin 500mg: Take 1 capsule every 8 hours for 7 days (Quantity: 21)\n\nDoctor\'s Notes: Prescribed antibiotics for bacterial infection.');