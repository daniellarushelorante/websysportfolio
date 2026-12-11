-- =====================================================================
-- add_projects.sql
-- Loads the 10 Web Systems and Technologies activities into the
-- portfolio, and clears the sample rows that shipped with database.sql.
--
-- HOW TO RUN
--   phpMyAdmin > portfolio_db > SQL tab > paste this file > Go
--   (or: Import > choose add_projects.sql > Go)
--
-- Safe to run more than once: it empties the projects table first,
-- so you will not end up with duplicates.
-- =====================================================================

USE portfolio_db;

-- Out with the three placeholder rows from the original database.sql.
DELETE FROM projects;
ALTER TABLE projects AUTO_INCREMENT = 1;

-- In with the real semester log.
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
