-- Fix invalid timestamps in the CHMSU IP System database
-- This script addresses the 1970 date issue by updating NULL or invalid timestamps

USE chmsu_ip_system;

-- Fix applications table timestamps
UPDATE applications 
SET created_at = COALESCE(NULLIF(created_at, '0000-00-00 00:00:00'), NOW()),
    updated_at = COALESCE(NULLIF(updated_at, '0000-00-00 00:00:00'), NOW())
WHERE created_at IS NULL 
   OR created_at = '0000-00-00 00:00:00' 
   OR updated_at IS NULL 
   OR updated_at = '0000-00-00 00:00:00';

-- Fix notifications table timestamps
UPDATE notifications 
SET created_at = COALESCE(NULLIF(created_at, '0000-00-00 00:00:00'), NOW())
WHERE created_at IS NULL 
   OR created_at = '0000-00-00 00:00:00';

-- Fix activity_log table timestamps
UPDATE activity_log 
SET timestamp = COALESCE(NULLIF(timestamp, '0000-00-00 00:00:00'), NOW())
WHERE timestamp IS NULL 
   OR timestamp = '0000-00-00 00:00:00';

-- Fix users table timestamps
UPDATE users 
SET created_at = COALESCE(NULLIF(created_at, '0000-00-00 00:00:00'), NOW())
WHERE created_at IS NULL 
   OR created_at = '0000-00-00 00:00:00';

-- Show results
SELECT 'Applications with valid timestamps' as table_name, COUNT(*) as count 
FROM applications 
WHERE created_at IS NOT NULL AND created_at != '0000-00-00 00:00:00'
UNION ALL
SELECT 'Notifications with valid timestamps', COUNT(*) 
FROM notifications 
WHERE created_at IS NOT NULL AND created_at != '0000-00-00 00:00:00'
UNION ALL
SELECT 'Activity logs with valid timestamps', COUNT(*) 
FROM activity_log 
WHERE timestamp IS NOT NULL AND timestamp != '0000-00-00 00:00:00'
UNION ALL
SELECT 'Users with valid timestamps', COUNT(*) 
FROM users 
WHERE created_at IS NOT NULL AND created_at != '0000-00-00 00:00:00';
