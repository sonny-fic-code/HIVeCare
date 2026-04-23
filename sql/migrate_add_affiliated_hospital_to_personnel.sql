-- Migration: Add affiliated_hospital column to personnel tables for hospital-specific filtering
-- This associates each personnel record with a specific hospital

-- 1. Add affiliated_hospital column to doctors table
ALTER TABLE doctors
ADD COLUMN affiliated_hospital VARCHAR(255) NULL AFTER workplace;

-- 2. Add affiliated_hospital column to counsellors table
ALTER TABLE counsellors
ADD COLUMN affiliated_hospital VARCHAR(255) NULL AFTER workplace;

-- 3. Add affiliated_hospital column to lab_technicians table
ALTER TABLE lab_technicians
ADD COLUMN affiliated_hospital VARCHAR(255) NULL AFTER workplace;

-- 4. Create indexes for performance
CREATE INDEX idx_doctors_hospital ON doctors (affiliated_hospital);
CREATE INDEX idx_counsellors_hospital ON counsellors (affiliated_hospital);
CREATE INDEX idx_lab_technicians_hospital ON lab_technicians (affiliated_hospital);