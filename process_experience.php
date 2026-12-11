<?php
require_once '../includes/db.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id < 1 || !csrf_ok($_GET['token'] ?? null)) back('manage_experience.php', 'error', 'Invalid delete request.');
    $s = $conn->prepare('DELETE FROM experience WHERE id = ?');
    $s->bind_param('i', $id);
    $s->execute();
    $gone = $s->affected_rows;
    $s->close();
    back('manage_experience.php', $gone ? 'success' : 'error', $gone ? 'Entry deleted.' : 'Entry not found.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok($_POST['token'] ?? null)) {
    back('manage_experience.php', 'error', 'Invalid request. Reload the page and try again.');
}
$id    = (int)($_POST['id'] ?? 0);
$type  = $_POST['type'] ?? '';
$title = trim($_POST['title'] ?? '');
$org   = trim($_POST['organization'] ?? '');
$start = trim($_POST['start_date'] ?? '');
$end   = trim($_POST['end_date'] ?? '');
$desc  = trim($_POST['description'] ?? '');

$back = $id ? "experience_form.php?id=$id" : 'experience_form.php';
$validDate = fn($d) => (bool)DateTime::createFromFormat('Y-m-d', $d);

if (!in_array($type, ['Work', 'Education'], true)) back($back, 'error', 'Choose Work or Education.');
if ($title === '' || $org === '') back($back, 'error', 'Title and organization are required.');
if (!$validDate($start)) back($back, 'error', 'Enter a valid start date.');
if ($end !== '' && !$validDate($end)) back($back, 'error', 'Enter a valid end date or leave it empty.');
if ($end !== '' && $end < $start) back($back, 'error', 'End date must be after the start date.');
$endVal = $end === '' ? null : $end;

if ($id > 0) {
    $s = $conn->prepare('UPDATE experience SET type=?, title=?, organization=?, start_date=?, end_date=?, description=? WHERE id=?');
    $s->bind_param('ssssssi', $type, $title, $org, $start, $endVal, $desc, $id);
} else {
    $s = $conn->prepare('INSERT INTO experience (type, title, organization, start_date, end_date, description) VALUES (?,?,?,?,?,?)');
    $s->bind_param('ssssss', $type, $title, $org, $start, $endVal, $desc);
}
$s->execute();
$s->close();
back('manage_experience.php', 'success', $id ? 'Entry updated.' : 'Entry added.');
