DYNAMIC PORTFOLIO WEBSITE - FINAL PROJECT
=========================================

ADMIN LOGIN
  URL:       http://localhost/FinalProject3AOrante/admin/login.php
  Username:  admin
  Password:  password123

SETUP (XAMPP / WAMP / Laragon)
  1. Copy this folder into htdocs (e.g. C:\xampp\htdocs\FinalProject3AOrante).
  2. Start Apache and MySQL.
  3. Open phpMyAdmin > Import > choose database.sql > Go.
     (It creates the portfolio_db database, all tables, the admin user
      and all 10 Web Systems activities.)
  4. If your MySQL has a password, edit includes/db.php.
  5. Public site: http://localhost/FinalProject3AOrante/index.php

  ALREADY IMPORTED THE OLD database.sql?
     Run add_projects.sql instead (phpMyAdmin > SQL tab > paste > Go).
     It clears the old sample projects and loads the 10 real activities.

SETUP (MAMP on Mac)
  1. Copy this folder into /Applications/MAMP/htdocs.
  2. Open MAMP and click Start Servers (wait for both lights to go green).
  3. Open includes/db.php. Comment out the five XAMPP lines and uncomment
     the five MAMP lines. MAMP's MySQL password is "root", not blank,
     and its port is 8889.
  4. Go to http://localhost:8888/phpMyAdmin
     Import > choose database.sql > Go.
  5. Public site:  http://localhost:8888/FinalProject3AOrante/index.php
     Admin login:  http://localhost:8888/FinalProject3AOrante/admin/login.php

  MAMP on Windows is the same, except Apache is on port 80 and MySQL on
  3306, so set $DB_PORT = 3306; and drop the :8888 from the URLs.

  If you see "Database connection failed", it is almost always the
  password in includes/db.php still being blank instead of "root".

FILES
  index.php                   Public portfolio (reads everything from the database)
  add_projects.sql            Loads the 10 activities into an existing database
  add_certificates.sql        Adds the Resume + Certificates features to an
                              existing database (run once, after add_projects.sql)
  database_hosted.sql         database.sql without CREATE DATABASE/USE, for
                              free and shared hosts
  css/style.css               Public styles
  includes/db.php             DB connection + helpers (flash, CSRF, session check)
  update_photo.sql            Only if you imported an older database.sql (adds the photo column)
  uploads/                    Your uploaded profile photo is saved here
  database.sql                Database structure + sample data + one admin user
  admin/login.php             Login (password_verify, session_regenerate_id)
  admin/dashboard.php         Dashboard hub
  admin/logout.php            Destroys session, redirects to login
  admin/manage_personal_info.php + process_personal_info.php
  admin/manage_skills.php, skill_form.php, process_skill.php
  admin/manage_experience.php, experience_form.php, process_experience.php
  admin/manage_projects.php, project_form.php, process_project.php
  admin/admin_style.css       Dashboard styles (responsive)

RESUME AND CERTIFICATES
  Two sections were added to the public page: Resume (chapter five) and
  Certificates & awards (chapter six).

  Resume
    The PDF lives at uploads/ and is linked from the Resume section.
    Replace it from Admin > About me > Your resume. The old file is
    deleted from disk automatically when you upload a new one.

  Certificates
    Managed from Admin > Certificates: add, edit, delete, reorder.
    Uploading an image makes both a full-size copy and a thumbnail,
    so you only ever upload one file. Lower "position" numbers show
    first on the public page.
    Images live in uploads/certificates/, which carries the same
    .htaccess as uploads/ so nothing there can run as a script.

  PRIVACY NOTE
    The Junior High School certificate has the Learner Reference Number
    blacked out in the published image, because the site is public and
    an LRN is a government student ID. The original scan is NOT in this
    folder. If you ever re-upload that certificate from the original,
    black out the LRN first.

ACTIVITIES FOLDER
  Every project card on the public site links into activities/, which holds
  the original source for all 10 Web Systems and Technologies activities.

  activities/index.php        Landing page listing all 10 activities
  activities/_data.php        The activity list: titles, blurbs, file notes
  activities/_render.php      Shared renderer for the activity pages
  activities/source.php       Read-only source viewer with syntax highlighting
  activities/viewer.css       Styles, matching the main site
  activities/<nn>-<name>/     One folder per activity
      index.php               That activity's page
      files/                  The original submitted files, untouched

  To edit an activity's title, blurb or notes, change activities/_data.php
  and re-run add_projects.sql so the database matches.

  NOTE: activities/09-date-file-include/files/Include2.php stops with a fatal
  error on purpose. The exercise was to show that require halts a script when
  include would only warn. The Run button asks before opening it.

  The 10 activities, in order:
    01 Personal Website                 HTML, CSS, PHP
    02 PHP Variables and Output         variables, echo/print, arrays
    03 PHP Built-in Functions           strings, type checks, math
    04 PHP Operators                    all eight operator families
    05 Conditionals and Switch          if/else, else-if, switch
    06 Loops and Functions              while, for, parameters, return
    07 PHP Arrays                       indexed and associative, foreach
    08 PHP Forms                        GET/POST (submitted as screenshots)
    09 Dates, File Handling and Include date, fopen, include vs require
    10 Sessions, Cookies, Uploads, JS   the big one

SECURITY NOTES
  - All INSERT / UPDATE / DELETE / login queries use prepared statements.
  - Passwords are stored with password_hash() and checked with password_verify().
  - Every admin page and process script checks the session first.
  - Forms and delete links carry a CSRF token; output is escaped with htmlspecialchars.
  - activities/source.php only serves files inside activities/<slug>/files/,
    so it cannot be pointed at includes/db.php or anything outside that folder.
  - The activity upload folder carries the same .htaccess as uploads/, so a
    file uploaded through Activity 10 can never be executed as a script.
