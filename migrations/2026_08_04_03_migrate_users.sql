-- Migration: 2026_08_04_03_migrate_users.sql
-- Purpose: Import users from SIGAS to BaseFW with auto-upgrade mechanism (password)

INSERT IGNORE INTO users (user_id, username, password, nama, email, active)
SELECT 
    user_id, 
    username, 
    password, -- MD5 hash bawaan akan kita re-hash saat login pertama
    nama, 
    email,
    1
FROM sigas.users A
WHERE A.username != 'admin'; -- Skip existing admin
