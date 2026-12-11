<?php
require_once '../includes/db.php';
require_login();

const CERT_DIR = __DIR__ . '/../uploads/certificates/';

function cert_unlink(?string $rel): void {
    if ($rel && strpos($rel, 'uploads/certificates/') === 0) {
        $p = CERT_DIR . basename($rel);
        if (is_file($p)) @unlink($p);
    }
}

// Build a wide image and a gallery thumbnail from one upload.
function cert_save_image(array $f): array {
    if ($f['error'] !== UPLOAD_ERR_OK)  back('manage_certificates.php', 'error', 'The image did not upload. It may be too big, so try one under 5 MB.');
    if ($f['size'] > 5 * 1024 * 1024)   back('manage_certificates.php', 'error', 'Certificate image must be 5 MB or smaller.');

    $info  = @getimagesize($f['tmp_name']);
    $kinds = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($kinds[$info[2]])) back('manage_certificates.php', 'error', 'Please upload a JPG, PNG or WebP image.');

    if (!is_dir(CERT_DIR)) mkdir(CERT_DIR, 0755, true);
    $stem = bin2hex(random_bytes(8));
    $full = $stem . '.jpg';
    $thin = $stem . '-thumb.jpg';

    $load = [IMAGETYPE_JPEG => 'imagecreatefromjpeg', IMAGETYPE_PNG => 'imagecreatefrompng', IMAGETYPE_WEBP => 'imagecreatefromwebp'];
    $fn   = $load[$info[2]];
    if (!function_exists($fn)) {
        // No GD for this format: keep the original file as-is and use it for both sizes.
        $plain = $stem . '.' . $kinds[$info[2]];
        if (!move_uploaded_file($f['tmp_name'], CERT_DIR . $plain)) {
            back('manage_certificates.php', 'error', 'Could not save the image. Check that uploads/certificates is writable.');
        }
        return ['uploads/certificates/' . $plain, 'uploads/certificates/' . $plain];
    }

    $src = @$fn($f['tmp_name']);
    if (!$src) back('manage_certificates.php', 'error', 'That image could not be read. Try saving it again as a JPG.');

    foreach ([[1600, $full], [700, $thin]] as [$w, $name]) {
        $sw = imagesx($src); $sh = imagesy($src);
        $tw = min($w, $sw);
        $th = (int)round($sh * $tw / $sw);
        $dst = imagecreatetruecolor($tw, $th);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $tw, $th, $sw, $sh);
        imagejpeg($dst, CERT_DIR . $name, 86);
        imagedestroy($dst);
    }
    imagedestroy($src);
    return ['uploads/certificates/' . $full, 'uploads/certificates/' . $thin];
}

// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id < 1 || !csrf_ok($_GET['token'] ?? null)) back('manage_certificates.php', 'error', 'Invalid delete request.');

    $q = $conn->prepare('SELECT image, thumb FROM certificates WHERE id = ?');
    $q->bind_param('i', $id);
    $q->execute();
    $old = $q->get_result()->fetch_assoc();
    $q->close();

    $s = $conn->prepare('DELETE FROM certificates WHERE id = ?');
    $s->bind_param('i', $id);
    $s->execute();
    $gone = $s->affected_rows;
    $s->close();

    if ($gone && $old) { cert_unlink($old['image']); cert_unlink($old['thumb']); }
    back('manage_certificates.php', $gone ? 'success' : 'error', $gone ? 'Certificate deleted.' : 'Certificate not found.');
}

// ADD / UPDATE
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok($_POST['token'] ?? null)) {
    back('manage_certificates.php', 'error', 'Invalid request. Reload the page and try again.');
}
$id    = (int)($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$back  = $id ? "certificate_form.php?id=$id" : 'certificate_form.php';
if ($title === '') back($back, 'error', 'A certificate needs a title.');

$issuer = trim($_POST['issuer'] ?? '');
$label  = trim($_POST['date_label'] ?? '');
$desc   = trim($_POST['description'] ?? '');
$order  = (int)($_POST['sort_order'] ?? 0);
$date   = trim($_POST['issue_date'] ?? '');
$date   = ($date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) ? $date : null;

// Keep the current image unless it is replaced or removed
$image = $thumb = null;
if ($id > 0) {
    $q = $conn->prepare('SELECT image, thumb FROM certificates WHERE id = ?');
    $q->bind_param('i', $id);
    $q->execute();
    $cur = $q->get_result()->fetch_assoc();
    $q->close();
    $image = $cur['image'] ?? null;
    $thumb = $cur['thumb'] ?? null;
}
$replacing = isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE;
$removing  = !empty($_POST['remove_image']);

if ($replacing || $removing) {
    $wasImage = $image; $wasThumb = $thumb;
    $image = $thumb = null;
    if ($replacing) [$image, $thumb] = cert_save_image($_FILES['image']);
    cert_unlink($wasImage);
    if ($wasThumb !== $wasImage) cert_unlink($wasThumb);
}

if ($id > 0) {
    $s = $conn->prepare('UPDATE certificates SET title=?, issuer=?, issue_date=?, date_label=?, description=?, image=?, thumb=?, sort_order=? WHERE id=?');
    $s->bind_param('sssssssii', $title, $issuer, $date, $label, $desc, $image, $thumb, $order, $id);
} else {
    $s = $conn->prepare('INSERT INTO certificates (title, issuer, issue_date, date_label, description, image, thumb, sort_order) VALUES (?,?,?,?,?,?,?,?)');
    $s->bind_param('sssssssi', $title, $issuer, $date, $label, $desc, $image, $thumb, $order);
}
$s->execute();
$s->close();
back('manage_certificates.php', 'success', $id ? 'Certificate updated.' : 'Certificate added.');
