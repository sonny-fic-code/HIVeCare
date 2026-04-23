-- Migration: Remove hospital_department column from hospital admin tables
-- Date: 2026-04-17
-- Description: Remove hospital_department field as it's no longer needed

-- Remove from system_admin_hospitaladminAcc (pending approvals table)
ALTER TABLE system_admin_hospitaladminAcc
DROP COLUMN hospital_department;

-- Remove from hospital_admins (main login table)
ALTER TABLE hospital_admins
DROP COLUMN hospital_department;
