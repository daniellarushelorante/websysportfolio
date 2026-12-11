-- =====================================================================
-- database_hosted.sql
-- Same data as database.sql, but WITHOUT the "CREATE DATABASE" and
-- "USE portfolio_db" lines, for free and shared hosts that assign you
-- a database name such as epiz_12345678_portfolio.
--   phpMyAdmin > click your database in the left column > Import > Go
-- =====================================================================

DROP TABLE IF EXISTS users, personal_info, skills, projects, experience, certificates;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE personal_info (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  title VARCHAR(120) NOT NULL,
  tagline VARCHAR(255) DEFAULT NULL,
  about TEXT,
  email VARCHAR(120) DEFAULT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  location VARCHAR(120) DEFAULT NULL,
  github VARCHAR(255) DEFAULT NULL,
  linkedin VARCHAR(255) DEFAULT NULL,
  photo VARCHAR(255) DEFAULT NULL,
  resume_file VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  skill_name VARCHAR(80) NOT NULL,
  category VARCHAR(60) NOT NULL DEFAULT 'General',
  proficiency TINYINT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  description TEXT,
  tech_stack VARCHAR(255) DEFAULT NULL,
  project_url VARCHAR(255) DEFAULT NULL,
  year YEAR NOT NULL,
  activity_type ENUM('Lab','Quiz','Midterm','Final','Project','Other') NOT NULL DEFAULT 'Lab',
  week_label VARCHAR(30) DEFAULT NULL,
  learned VARCHAR(255) DEFAULT NULL,
  difficulty TINYINT UNSIGNED NOT NULL DEFAULT 3,
  pinned TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE experience (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('Work','Education') NOT NULL DEFAULT 'Work',
  title VARCHAR(120) NOT NULL,
  organization VARCHAR(120) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE DEFAULT NULL,
  description TEXT
) ENGINE=InnoDB;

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

-- Admin login: username "admin", password "password123"
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$awrRb/ddIgPx9MErFtoAn.xnF44pOnk87s7o66Mo2XTdVC93PfQVi');

INSERT INTO personal_info (full_name, title, tagline, about, email, phone, location, github, linkedin, photo, resume_file) VALUES
('Daniella', 'Web Developer in the making', 'I build soft, simple websites and I am learning something new every week.',
 'I am a student developer who enjoys turning fuzzy ideas into things you can click, test and ship. I work mostly with PHP, MySQL and front-end design.',
 'orantedaniellarushel@gmail.com', '+63 912 345 6789', 'Dolorosa, Nabua, Camarines Sur',
 'https://github.com/', 'https://linkedin.com/', NULL, 'uploads/Daniella-Orante-Resume.pdf');

INSERT INTO skills (skill_name, category, proficiency) VALUES
('HTML & CSS','Front-end',90),('JavaScript','Front-end',75),('PHP','Back-end',80),('MySQL','Back-end',78),('Figma','Design',85);

INSERT INTO projects
  (title, description, tech_stack, project_url, year, activity_type, week_label, learned, difficulty, pinned)
VALUES
('Activity 1: Personal Website', 'My first multi-page site: a home page with a hero, hobbies and skills sections, an about page that prints the current date with PHP, and a contact page. Everything is laid out by hand with one shared stylesheet.', 'HTML, CSS, PHP', 'activities/01-personal-website/', 2026, 'Lab', 'Week 1', 'A page only feels finished once the CSS and the HTML agree on the structure.', 2, 0),
('Activity 2: PHP Variables and Output', 'My first real PHP file. It stores student details in variables of different types, prints them with echo, print and a ternary, then loops through an array of classmates.', 'PHP, Variables, Arrays', 'activities/02-php-basics/', 2026, 'Lab', 'Week 2', 'echo and print are not case sensitive, but my variable names absolutely are.', 1, 0),
('Activity 3: PHP Built-in Functions', 'Six short exercises on the built-in string, type-checking and math functions: trimming and casing text, finding substrings, telling an int from a float, catching infinity and NaN, and getting minimums, maximums and random numbers.', 'PHP, Strings, Math', 'activities/03-builtin-functions/', 2026, 'Lab', 'Week 3', 'PHP already has a function for most things, so the work is knowing which one to reach for.', 2, 0),
('Activity 4: PHP Operators', 'Eight files walking through every operator family in PHP: arithmetic, assignment, comparison, increment and decrement, logical, string, array, and the ternary against the null coalescing operator.', 'PHP, Operators', 'activities/04-operators/', 2026, 'Lab', 'Week 4', '== only compares the value, === also compares the type. That one caught me out.', 2, 0),
('Activity 5: Conditionals and Switch', 'Branching logic four ways: a plain if/else, an else-if ladder that grades a score, a switch that maps a number to a weekday, and a switch that works as a small calculator.', 'PHP, Control Flow', 'activities/05-conditionals-switch/', 2026, 'Lab', 'Week 5', 'A switch is much easier to read than a long else-if chain when I am matching one value.', 2, 0),
('Activity 6: Loops and Functions', 'Repetition and reuse: a while loop counting to ten, a for loop printing a times table, a function that takes a parameter and greets, and a function that returns a value instead of printing it.', 'PHP, Loops, Functions', 'activities/06-loops-functions/', 2026, 'Lab', 'Week 6', 'A function that returns is far more reusable than one that just echoes.', 3, 0),
('Activity 7: PHP Arrays', 'Five exercises on indexed and associative arrays: listing and counting names, printing key and value pairs, grabbing the first and last item, marking grades as passed or failed, and summing a list of prices.', 'PHP, Arrays, foreach', 'activities/07-arrays/', 2026, 'Lab', 'Week 7', 'foreach with $key => $value is the cleanest way to walk an associative array.', 3, 0),
('Activity 8: PHP Forms', 'Handling form input with PHP: collecting fields, telling GET and POST apart, and validating what comes back before using it. This one was submitted as screenshots of the working pages rather than as source files.', 'PHP, HTML Forms, GET, POST', 'activities/08-php-forms/', 2026, 'Lab', 'Week 8', 'Always check the request method before touching anything in $_POST.', 3, 0),
('Activity 9: Dates, File Handling and Include', 'Three topics in one activity. Formatting dates and setting the Manila timezone, reading, writing and appending to text files with fopen, and pulling shared markup into a page with include against require.', 'PHP, Date, File I/O, Include', 'activities/09-date-file-include/', 2026, 'Lab', 'Week 9', 'include only warns when a file is missing, but require stops the whole script.', 4, 0),
('Activity 10: Sessions, Cookies, Uploads and JavaScript', 'The biggest activity of the semester. Setting and reading session variables across requests, creating and expiring cookies, handling a real file upload with move_uploaded_file, and wiring up JavaScript alert, prompt and confirm boxes.', 'PHP, Sessions, Cookies, File Upload, JavaScript', 'activities/10-sessions-cookies-upload/', 2026, 'Lab', 'Week 10', 'Sessions live on the server and cookies live in the browser, so only one of them is mine to trust.', 4, 1);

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
