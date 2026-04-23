-- Migration: Add delivery_address column to patient_selfTesting_orders table
-- This stores the delivery address for self-test kit orders

ALTER TABLE patient_selfTesting_orders
ADD COLUMN delivery_address TEXT NULL AFTER district;

-- Note: New orders will always have delivery_address (enforced in code).
-- Existing rows may have NULL; update them if desired:
-- UPDATE patient_selfTesting_orders SET delivery_address = 'Address not provided' WHERE delivery_address IS NULL;
