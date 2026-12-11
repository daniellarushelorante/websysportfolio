<?php
require_once '../includes/db.php';
require_login();

// DELETE (GET with record id + token)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id < 1 || !csrf_ok($_GET['token'] ?? null)) back('manage_skills.php', 'error', 'Invalid delete request.');
    $s = $conn->prepare('DELETE FROM skills WHERE id = ?');
    $s->bind_param('i', $id);
    $s->execute();
    $gone = $s->affected_rows;
    $s->close();
    back('manage_skills.php', $gone ? 'success' : 'error', $gone ? 'Skill deleted.' : 'Skill not found.');
}

// ADD / UPDATE (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok($_POST['token'] ?? null)) {
    back('manage_skills.php', 'error', 'Invalid request. Reload the page and try again.');
}
$id   = (int)($_POST['id'] ?? 0);
$name = trim($_POST['skill_name'] ?? '');
$cat  = trim($_POST['category'] ?? '');
$prof = filter_var($_POST['proficiency'] ?? '', FILTER_VALIDATE_INT);

$back = $id ? "skill_form.php?id=$id" : 'skill_form.php';
if ($name === '' || $cat === '') back($back, 'error', 'Skill name and category are required.');
if ($prof === false || $prof < 1 || $prof > 100) back($back, 'error', 'Proficiency must be a whole number from 1 to 100.');

if ($id > 0) {
    $s = $conn->prepare('UPDATE skills SET skill_name=?, category=?, proficiency=? WHERE id=?');
    $s->bind_param('ssii', $name, $cat, $prof, $id);
} else {
    $s = $conn->prepare('INSERT INTO skills (skill_name, category, proficiency) VALUES (?,?,?)');
    $s->bind_param('ssi', $name, $cat, $prof);
}
$s->execute();
$s->close();
back('manage_skills.php', 'success', $id ? 'Skill updated.' : 'Skill added.');
