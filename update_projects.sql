-- Run this in phpMyAdmin (SQL tab) ONLY if you already imported the old database.sql.
-- It adds the new project columns without deleting your data.
USE portfolio_db;
ALTER TABLE projects
  ADD COLUMN activity_type ENUM('Lab','Quiz','Midterm','Final','Project','Other') NOT NULL DEFAULT 'Lab',
  ADD COLUMN week_label VARCHAR(30) DEFAULT NULL,
  ADD COLUMN learned VARCHAR(255) DEFAULT NULL,
  ADD COLUMN difficulty TINYINT UNSIGNED NOT NULL DEFAULT 3,
  ADD COLUMN pinned TINYINT(1) NOT NULL DEFAULT 0;
