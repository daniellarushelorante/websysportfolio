<?php
require_once '../includes/db.php';
require_login();
require_once 'partials.php';

$id = (int)($_GET['id'] ?? 0);
$s = ['skill_name' => '', 'category' => 'General', 'proficiency' => 50];
if ($id > 0) {
    $st = $conn->prepare('SELECT * FROM skills WHERE id = ?');
    $st->bind_param('i', $id);
    $st->execute();
    $s = $st->get_result()->fetch_assoc();
    $st->close();
    if (!$s) back('manage_skills.php', 'error', 'That skill no longer exists.');
}
admin_header($id ? 'Edit skill' : 'Add skill', 'skills');
?>
<h1><?= $id ? 'Edit skill' : 'Add new skill' ?></h1>
<form class="panel" method="post" action="process_skill.php">
  <input type="hidden" name="token" value="<?= csrf_token() ?>">
  <input type="hidden" name="action" value="save">
  <input type="hidden" name="id" value="<?= $id ?>">
  <label>Skill name <input type="text" name="skill_name" value="<?= e($s['skill_name']) ?>" maxlength="80" required></label>
  <label>Category <input type="text" name="category" value="<?= e($s['category']) ?>" maxlength="60" required></label>
  <label>Proficiency (1–100) <input type="number" name="proficiency" min="1" max="100" value="<?= (int)$s['proficiency'] ?>" required></label>
  <div class="actions"><button class="btn" type="submit">Save skill</button><a class="btn ghost" href="manage_skills.php">Cancel</a></div>
</form>
<?php admin_footer();
