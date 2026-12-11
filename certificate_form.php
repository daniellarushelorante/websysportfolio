<?php
require_once '../includes/db.php';
require_login();
require_once 'partials.php';

$id = (int)($_GET['id'] ?? 0);
$c = ['title' => '', 'issuer' => '', 'issue_date' => '', 'date_label' => '',
      'description' => '', 'image' => '', 'thumb' => '', 'sort_order' => 0];
if ($id > 0) {
    $st = $conn->prepare('SELECT * FROM certificates WHERE id = ?');
    $st->bind_param('i', $id);
    $st->execute();
    $c = $st->get_result()->fetch_assoc();
    $st->close();
    if (!$c) back('manage_certificates.php', 'error', 'That certificate no longer exists.');
}
admin_header($id ? 'Edit certificate' : 'Add certificate', 'certificates');
?>
<h1><?= $id ? 'Edit certificate' : 'Add new certificate' ?></h1>
<form class="panel" method="post" action="process_certificate.php" enctype="multipart/form-data">
  <input type="hidden" name="token" value="<?= csrf_token() ?>">
  <input type="hidden" name="id" value="<?= $id ?>">
  <label>Title <input type="text" name="title" value="<?= e($c['title']) ?>" maxlength="160" required></label>
  <label>Issued by <input type="text" name="issuer" value="<?= e($c['issuer']) ?>" maxlength="160"></label>
  <label>Date <input type="date" name="issue_date" value="<?= e($c['issue_date']) ?>"></label>
  <label>Date shown on the site <input type="text" name="date_label" value="<?= e($c['date_label']) ?>" maxlength="60" placeholder="e.g. April 2025, or A.Y. 2025-2026"></label>
  <label>Description <textarea name="description" rows="3" maxlength="600"><?= e($c['description']) ?></textarea></label>
  <label>Show in position <input type="number" name="sort_order" value="<?= (int)$c['sort_order'] ?>" min="0" max="999"></label>

  <?php if (!empty($c['thumb'])): ?>
    <div class="current">
      <img src="../<?= e($c['thumb']) ?>" alt="Current certificate image" style="max-width:260px;border-radius:4px">
      <label class="inline"><input type="checkbox" name="remove_image" value="1"> Remove this image</label>
    </div>
  <?php endif; ?>
  <label>Certificate image (JPG, PNG or WebP, max 5 MB)
    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
  </label>
  <p class="hint">Scanned a PDF? Export it as a JPG first. A thumbnail is made for you automatically.</p>

  <div class="actions"><button class="btn" type="submit">Save certificate</button><a class="btn ghost" href="manage_certificates.php">Cancel</a></div>
</form>
<?php admin_footer();
