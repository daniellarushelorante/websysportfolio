-- =====================================================================
-- add_certificates.sql
-- Adds the Resume and Certificates features to a database that was
-- already imported from an earlier database.sql.
--
-- HOW TO RUN
--   phpMyAdmin > portfolio_db > SQL tab > paste this file > Go
--
-- Safe to run more than once.
-- =====================================================================

-- On shared hosting (InfinityFree etc.) DELETE the next line and pick
-- your database in phpMyAdmin's left column before importing.
USE portfolio_db;

-- Resume file lives alongside the rest of the profile.
-- Written the long way so it works on both MySQL and MariaDB, and so
-- running this file twice does not fail with "duplicate column".
SET @needed := (SELECT COUNT(*) = 0 FROM information_schema.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME   = 'personal_info'
                  AND COLUMN_NAME  = 'resume_file');
SET @sql := IF(@needed,
  'ALTER TABLE personal_info ADD COLUMN resume_file VARCHAR(255) DEFAULT NULL',
  'DO 0');
PREPARE addcol FROM @sql;
EXECUTE addcol;
DEALLOCATE PREPARE addcol;

DROP TABLE IF EXISTS certificates;
CREATE TABLE certificates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  issuer VARCHAR(160) DEFAULT NULL,
  issue_date DATE DEFAULT NULL,
  date_label VARCHAR(60) DEFAULT NULL,
  description TEXT,
  image VARCHAR(255) DEFAULT NULL,
  thumb VARCHAR(255) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

INSERT INTO certificates
  (title, issuer, issue_date, date_label, description, image, thumb, sort_order)
VALUES
('Certificate of Membership',
 'Junior Philippine Computer Society - CSPC Chapter',
 NULL, 'A.Y. 2025-2026',
 'Member of the Junior Philippine Computer Society, Camarines Sur Polytechnic Colleges Chapter, for Academic Year 2025-2026.',
 'uploads/certificates/jpcs-membership.jpg', 'uploads/certificates/jpcs-membership-thumb.jpg', 10),

('13th Bicol Youth Congress in Information Technology',
 'Camarines Sur Polytechnic Colleges',
 '2025-04-11', 'April 2025',
 'Certificate of Participation for the congress themed "Bit13yte: Building the Future of Technology, One Byte at a Time", held April 10-11, 2025.',
 'uploads/certificates/bicol-youth-congress.jpg', 'uploads/certificates/bicol-youth-congress-thumb.jpg', 20),

('11th CCS Teambuilding - HALUBILO 2024',
 'Camarines Sur Polytechnic Colleges',
 '2024-09-07', 'September 2024',
 'Certificate of Participation for the teambuilding themed "Empowering Connections through Collaborative Growth".',
 'uploads/certificates/halubilo-teambuilding.jpg', 'uploads/certificates/halubilo-teambuilding-thumb.jpg', 30),

('Certificate of Recognition - With Honors',
 'Nabua National High School',
 '2024-05-31', 'May 2024',
 'Awarded for exemplary academic performance as With Honors in Grade 12-STEM Copernicus, School Year 2023-2024.',
 'uploads/certificates/with-honors-grade12.jpg', 'uploads/certificates/with-honors-grade12-thumb.jpg', 40),

('Junior High School Completion',
 'Nabua National High School',
 '2022-06-29', 'June 2022',
 'Completed the Junior High School curriculum of the Department of Education.',
 'uploads/certificates/junior-high-completion.jpg', 'uploads/certificates/junior-high-completion-thumb.jpg', 50),

('Elementary Course Completion',
 'University of Saint Anthony, Iriga City',
 '2018-04-06', 'April 2018',
 'Completed the Elementary Course as prescribed by the Department of Education.',
 'uploads/certificates/elementary-completion.jpg', 'uploads/certificates/elementary-completion-thumb.jpg', 60);

-- Point the profile at the uploaded resume
UPDATE personal_info SET resume_file = 'uploads/Daniella-Orante-Resume.pdf' WHERE id = 1;

-- Real details from the resume, replacing the sample ones
UPDATE personal_info SET
  email    = 'orantedaniellarushel@gmail.com',
  phone    = '+63 912 345 6789',
  location = 'Dolorosa, Nabua, Camarines Sur'
WHERE id = 1;

-- Real education and project history, replacing the sample rows
DELETE FROM experience;
ALTER TABLE experience AUTO_INCREMENT = 1;
INSERT INTO experience (type, title, organization, start_date, end_date, description) VALUES
('Education','BS Information Technology','Camarines Sur Polytechnic Colleges','2024-08-01',NULL,
 'Expected graduation 2028. Relevant coursework: Web Systems, Introduction to Programming, Human-Computer Interaction.'),
('Education','Science, Technology and Engineering (STE) Program','Nabua National High School','2018-06-01','2024-05-31',
 'Graduated 2024, awarded With Honors in Grade 12-STEM.'),
('Work','Campus Compass (UI/UX Project)','Camarines Sur Polytechnic Colleges','2025-01-01',NULL,
 'Designed a campus navigation app concept to help students find buildings and offices. Created wireframes and a clickable Figma prototype, tested with classmates.'),
('Work','CCS Faculty Consultation Booking (UI/UX Project)','Camarines Sur Polytechnic Colleges','2025-01-01',NULL,
 'Designed a booking interface for scheduling consultations with CCS faculty, focused on simple navigation and clear schedules.'),
('Work','Volunteer Graphic Designer','Nabua Youth Council','2024-01-01','2025-12-31',
 'Created posters and social media graphics for community events, including a barangay clean-up drive that reached 500+ residents on Facebook.');
