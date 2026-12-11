-- Run in phpMyAdmin (SQL tab) ONLY if you already imported an older database.sql.
-- Adds the profile photo column without deleting your data.
USE portfolio_db;
ALTER TABLE personal_info ADD COLUMN photo VARCHAR(255) DEFAULT NULL;
