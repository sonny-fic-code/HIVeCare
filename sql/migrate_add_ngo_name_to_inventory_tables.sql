-- Migration: Add ngo_name column to inventory tables for NGO-specific isolation
-- This associates each inventory record with a specific NGO by name

-- 1. Add ngo_name column to self-test kits inventory
ALTER TABLE ngo_admins_inventory_selfTestKits
ADD COLUMN ngo_name VARCHAR(255) NULL AFTER test_type;

-- 2. Add ngo_name column to facility-based test kits inventory
ALTER TABLE ngo_admins_inventory_facilityBasedTestKits
ADD COLUMN ngo_name VARCHAR(255) NULL AFTER test_type;

-- 3. Create indexes on ngo_name for performance
CREATE INDEX idx_self_inventory_ngo ON ngo_admins_inventory_selfTestKits (ngo_name);
CREATE INDEX idx_facility_inventory_ngo ON ngo_admins_inventory_facilityBasedTestKits (ngo_name);

-- 4. Clean up old default rows that have no NGO association (they become obsolete)
DELETE FROM ngo_admins_inventory_selfTestKits WHERE ngo_name IS NULL;
DELETE FROM ngo_admins_inventory_facilityBasedTestKits WHERE ngo_name IS NULL;

-- NOTE: After this migration, each NGO's inventory will be automatically seeded
-- with default test types upon first access (see models for seedDefaultInventory method).
