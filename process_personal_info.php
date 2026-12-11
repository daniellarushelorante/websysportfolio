<?php
require_once '../includes/db.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok($_POST['token'] ?? null)) {
    back('manage_personal_info.php', 'error', 'Invalid request. Reload the page and try again.');
}
$id = (int)($_POST['id'] ?? 0);
$v = [];
foreach (['full_name','title','tagline','about','email','phone','location','github','linkedin'] as $k) {
    $v[$k] = trim($_POST[$k] ?? '');
}
if ($v['full_name'] === '' || $v['title'] === '') {
    back('manage_personal_info.php', 'error', 'Full name and title are required.');
}
if ($v['email'] !== '' && !filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
    back('manage_personal_info.php', 'error', 'Enter a valid email address.');
}
foreach (['github','linkedin'] as $k) {
    if ($v[$k] !== '' && !filter_var($v[$k], FILTER_VALIDATE_URL)) {
        back('manage_personal_info.php', 'error', 'Enter a valid URL for ' . ucfirst($k) . '.');
    }
}
// Current photo (if any)
$old = '';
if ($id > 0) {
    $q = $conn->prepare('SELECT photo FROM personal_info WHERE id = ?');
    $q->bind_param('i', $id);
    $q->execute();
    $row = $q->get_result()->fetch_row();
    $old = (string)($row[0] ?? '');
    $q->close();
}
$photo = $old !== '' ? $old : null;
$deleteOld = false;
if (!empty($_POST['remove_photo'])) { $photo = null; $deleteOld = true; }

// New photo upload (validated by real image type, not by file name)
if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $f = $_FILES['photo'];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        back('manage_personal_info.php', 'error', 'The photo did not upload. It may be too big, so try one under 2 MB.');
    }
    if ($f['size'] > 2 * 1024 * 1024) {
        back('manage_personal_info.php', 'error', 'Photo must be 2 MB or smaller.');
    }
    $img = @getimagesize($f['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$img || !isset($types[$img[2]])) {
        back('manage_personal_info.php', 'error', 'Please upload a JPG, PNG or WebP image.');
    }
    $dir = __DIR__ . '/../uploads/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = bin2hex(random_bytes(8)) . '.' . $types[$img[2]];
    if (!move_uploaded_file($f['tmp_name'], $dir . $name)) {
        back('manage_personal_info.php', 'error', 'Could not save the photo. Check that the uploads folder is writable.');
    }
    $photo = 'uploads/' . $name;
    $deleteOld = true;
}

// Resume upload (PDF only, checked by content not by file name)
$oldResume = null;
if ($id > 0) {
    $q = $conn->prepare('SELECT resume_file FROM personal_info WHERE id = ?');
    $q->bind_param('i', $id);
    $q->execute();
    $oldResume = (string)($q->get_result()->fetch_row()[0] ?? '');
    $q->close();
}
$resume     = $oldResume !== '' ? $oldResume : null;
$dropResume = false;
if (!empty($_POST['remove_resume'])) { $resume = null; $dropResume = true; }

if (isset($_FILES['resume']) && $_FILES['resume']['error'] !== UPLOAD_ERR_NO_FILE) {
    $r = $_FILES['resume'];
    if ($r['error'] !== UPLOAD_ERR_OK)  back('manage_personal_info.php', 'error', 'The resume did not upload. It may be too big, so try one under 8 MB.');
    if ($r['size'] > 8 * 1024 * 1024)   back('manage_personal_info.php', 'error', 'Resume must be 8 MB or smaller.');
    $head = (string)@file_get_contents($r['tmp_name'], false, null, 0, 5);
    if ($head !== '%PDF-')              back('manage_personal_info.php', 'error', 'Please upload the resume as a PDF.');
    $dir = __DIR__ . '/../uploads/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $rname = 'resume-' . bin2hex(random_bytes(6)) . '.pdf';
    if (!move_uploaded_file($r['tmp_name'], $dir . $rname)) {
        back('manage_personal_info.php', 'error', 'Could not save the resume. Check that the uploads folder is writable.');
    }
    $resume = 'uploads/' . $rname;
    $dropResume = true;
}

if ($id > 0) {
    $s = $conn->prepare('UPDATE personal_info SET full_name=?, title=?, tagline=?, about=?, email=?, phone=?, location=?, github=?, linkedin=?, photo=?, resume_file=? WHERE id=?');
    $s->bind_param('sssssssssssi', $v['full_name'], $v['title'], $v['tagline'], $v['about'], $v['email'], $v['phone'], $v['location'], $v['github'], $v['linkedin'], $photo, $resume, $id);
} else {
    $s = $conn->prepare('INSERT INTO personal_info (full_name, title, tagline, about, email, phone, location, github, linkedin, photo, resume_file) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
    $s->bind_param('sssssssssss', $v['full_name'], $v['title'], $v['tagline'], $v['about'], $v['email'], $v['phone'], $v['location'], $v['github'], $v['linkedin'], $photo, $resume);
}
$s->execute();
$s->close();

// Remove the replaced resume from disk
if ($dropResume && $oldResume && $oldResume !== $resume && strpos($oldResume, 'uploads/') === 0) {
    $rp = __DIR__ . '/../uploads/' . basename($oldResume);
    if (is_file($rp)) @unlink($rp);
}

// Remove the replaced photo file from disk
if ($deleteOld && $old !== '' && strpos($old, 'uploads/') === 0) {
    $path = __DIR__ . '/../uploads/' . basename($old);
    if (is_file($path)) @unlink($path);
}
back('manage_personal_info.php', 'success', 'Personal info saved.');
