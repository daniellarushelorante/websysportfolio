<?php
require_once '../includes/db.php';
require_login();
require_once 'partials.php';

$id = (int)($_GET['id'] ?? 0);
$p = ['title' => '', 'description' => '', 'tech_stack' => '', 'project_url' => '', 'year' => date('Y'),
     'activity_type' => 'Lab', 'week_label' => '', 'learned' => '', 'difficulty' => 3, 'pinned' => 0];
if ($id > 0) {
    $st = $conn->prepare('SELECT * FROM projects WHERE id = ?');
    $st->bind_param('i', $id);
    $st->execute();
    $p = $st->get_result()->fetch_assoc();
    $st->close();
    if (!$p) back('manage_projects.php', 'error', 'That project no longer exists.');
}
admin_header($id ? 'Edit project' : 'Add project', 'projects');
?>
<h1><?= $id ? 'Edit project' : 'Add new project' ?></h1>
<form class="panel" method="post" action="process_project.php">
  <input type="hidden" name="token" value="<?= csrf_token() ?>">
  <input type="hidden" name="action" value="save">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="grid2">
    <label>Title <input type="text" name="title" value="<?= e($p['title']) ?>" maxlength="120" required></label>
    <label>Year <input type="number" name="year" min="2000" max="2100" value="<?= e($p['year']) ?>" required></label>
    <label>Tech stack <input type="text" name="tech_stack" value="<?= e($p['tech_stack']) ?>" maxlength="255" placeholder="PHP, MySQL, JavaScript"></label>
    <label>Project URL <input type="text" name="project_url" value="<?= e($p['project_url']) ?>" maxlength="255" placeholder="https://..."></label>
  </div>
  <div class="grid2">
    <label>Week or label <input type="text" name="week_label" value="<?= e($p['week_label']) ?>" maxlength="30" placeholder="Week 4"></label>
    <label>Type
      <select name="activity_type">
        <?php foreach (['Lab', 'Quiz', 'Midterm', 'Final', 'Project', 'Other'] as $t): ?>
          <option value="<?= $t ?>" <?= $p['activity_type'] === $t ? 'selected' : '' ?>><?= $t ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Difficulty (1 easy to 5 hard) <input type="number" name="difficulty" min="1" max="5" value="<?= (int)$p['difficulty'] ?>" required></label>
    <label class="check"><input type="checkbox" name="pinned" value="1" <?= $p['pinned'] ? 'checked' : '' ?>> Pin as best work</label>
  </div>
  <label>What I learned <input type="text" name="learned" value="<?= e($p['learned']) ?>" maxlength="255" placeholder="One sentence about what you learned"></label>
  <label>Description <textarea name="description" rows="4"><?= e($p['description']) ?></textarea></label>
  <div class="actions"><button class="btn" type="submit">Save project</button><a class="btn ghost" href="manage_projects.php">Cancel</a></div>
</form>
<?php admin_footer();
