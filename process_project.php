<?php
require_once '../includes/db.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id < 1 || !csrf_ok($_GET['token'] ?? null)) back('manage_projects.php', 'error', 'Invalid delete request.');
    $s = $conn->prepare('DELETE FROM projects WHERE id = ?');
    $s->bind_param('i', $id);
    $s->execute();
    $gone = $s->affected_rows;
    $s->close();
    back('manage_projects.php', $gone ? 'success' : 'error', $gone ? 'Project deleted.' : 'Project not found.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok($_POST['token'] ?? null)) {
    back('manage_projects.php', 'error', 'Invalid request. Reload the page and try again.');
}
$id    = (int)($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$desc  = trim($_POST['description'] ?? '');
$tech  = trim($_POST['tech_stack'] ?? '');
$url   = trim($_POST['project_url'] ?? '');
$year  = filter_var($_POST['year'] ?? '', FILTER_VALIDATE_INT);
$type  = $_POST['activity_type'] ?? '';
$week  = trim($_POST['week_label'] ?? '');
$learned = trim($_POST['learned'] ?? '');
$diff  = filter_var($_POST['difficulty'] ?? '', FILTER_VALIDATE_INT);
$pinned = isset($_POST['pinned']) ? 1 : 0;

$back = $id ? "project_form.php?id=$id" : 'project_form.php';
if ($title === '') back($back, 'error', 'Project title is required.');
if ($year === false || $year < 2000 || $year > 2100) back($back, 'error', 'Enter a year between 2000 and 2100.');
if (!in_array($type, ['Lab', 'Quiz', 'Midterm', 'Final', 'Project', 'Other'], true)) back($back, 'error', 'Choose a valid activity type.');
if ($diff === false || $diff < 1 || $diff > 5) back($back, 'error', 'Difficulty must be a whole number from 1 to 5.');
if (strlen($week) > 30 || strlen($learned) > 255) back($back, 'error', 'Week or learned text is too long.');
if ($url !== '' && $url !== '#' && !preg_match('#^https?://#i', $url)) back($back, 'error', 'Project URL must start with http:// or https://.');

if ($id > 0) {
    $s = $conn->prepare('UPDATE projects SET title=?, description=?, tech_stack=?, project_url=?, year=?, activity_type=?, week_label=?, learned=?, difficulty=?, pinned=? WHERE id=?');
    $s->bind_param('ssssisssiii', $title, $desc, $tech, $url, $year, $type, $week, $learned, $diff, $pinned, $id);
} else {
    $s = $conn->prepare('INSERT INTO projects (title, description, tech_stack, project_url, year, activity_type, week_label, learned, difficulty, pinned) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $s->bind_param('ssssisssii', $title, $desc, $tech, $url, $year, $type, $week, $learned, $diff, $pinned);
}
$s->execute();
$s->close();
back('manage_projects.php', 'success', $id ? 'Project updated.' : 'Project added.');
