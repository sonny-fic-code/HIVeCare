-- Migration to add delivery_address column to patient_meds table
ALTER TABLE patient_meds ADD COLUMN delivery_address TEXT AFTER district;