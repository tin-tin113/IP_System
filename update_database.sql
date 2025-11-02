-- Database Update Script for CHMSU IP System
-- Run this in phpMyAdmin to add the application_number field

-- Step 1: Add the application_number column to existing applications table
ALTER TABLE applications 
ADD COLUMN application_number VARCHAR(50) UNIQUE;

-- Step 2: Update existing applications with generated application numbers
UPDATE applications 
SET application_number = CONCAT('APP-', YEAR(created_at), '-', LPAD(id, 6, '0'))
WHERE application_number IS NULL OR application_number = '';

-- Step 3: Make the column NOT NULL after updating existing records
ALTER TABLE applications 
MODIFY COLUMN application_number VARCHAR(50) UNIQUE NOT NULL;

-- Verify the changes
SELECT id, application_number, title, created_at FROM applications LIMIT 5;
