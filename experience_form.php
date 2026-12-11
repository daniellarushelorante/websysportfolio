<?php
require_once '../includes/db.php';
require_login();
require_once 'partials.php';

$id = (int)($_GET['id'] ?? 0);
$x = ['type' => 'Work', 'title' => '', 'organization' => '', 'start_date' => '', 'end_date' => '', 'description' => ''];
if ($id > 0) {
    $st = $conn->prepare('SELECT * FROM experience WHERE id = ?');
    $st->bind_param('i', $id);
    $st->execute();
    $x = $st->get_result()->fetch_assoc();
    $st->close();
    if (!$x) back('manage_experience.php', 'error', 'That entry no longer exists.');
}
admin_header($id ? 'Edit entry' : 'Add entry', 'experience');
?>
<h1><?= $id ? 'Edit entry' : 'Add new entry' ?></h1>
<form class="panel" method="post" action="process_experience.php">
  <input type="hidden" name="token" value="<?= csrf_token() ?>">
  <input type="hidden" name="action" value="save">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="grid2">
    <label>Type
      <select name="type">
        <?php foreach (['Work', 'Education'] as $t): ?>
          <option value="<?= $t ?>" <?= $x['type'] === $t ? 'selected' : '' ?>><?= $t ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Title / degree <input type="text" name="title" value="<?= e($x['title']) ?>" maxlength="120" required></label>
    <label>Organization / school <input type="text" name="organization" value="<?= e($x['organization']) ?>" maxlength="120" required></label>
    <span></span>
    <label>Start date <input type="date" name="start_date" value="<?= e($x['start_date']) ?>" required></label>
    <label>End date <small class="muted">(leave empty if current)</small> <input type="date" name="end_date" value="<?= e($x['end_date']) ?>"></label>
  </div>
  <label>Description <textarea name="description" rows="4"><?= e($x['description']) ?></textarea></label>
  <div class="actions"><button class="btn" type="submit">Save entry</button><a class="btn ghost" href="manage_experience.php">Cancel</a></div>
</form>
<?php admin_footer();
