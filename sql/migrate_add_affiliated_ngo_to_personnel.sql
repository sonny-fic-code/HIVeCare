-- Migration: Add affiliated_ngo column to personnel tables for NGO-specific filtering
-- This associates each personnel record with a specific NGO

-- 1. Add affiliated_ngo column to doctors table
ALTER TABLE doctors
ADD COLUMN affiliated_ngo VARCHAR(255) NULL AFTER workplace;

-- 2. Add affiliated_ngo column to counsellors table
ALTER TABLE counsellors
ADD COLUMN affiliated_ngo VARCHAR(255) NULL AFTER workplace;

-- 3. Add affiliated_ngo column to lab_technicians table
ALTER TABLE lab_technicians
ADD COLUMN affiliated_ngo VARCHAR(255) NULL AFTER workplace;

-- 4. Create indexes for performance
CREATE INDEX idx_doctors_ngo ON doctors (affiliated_ngo);
CREATE INDEX idx_counsellors_ngo ON counsellors (affiliated_ngo);
CREATE INDEX idx_lab_technicians_ngo ON lab_technicians (affiliated_ngo);
