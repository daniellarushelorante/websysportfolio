<?php
require_once '../includes/db.php';
require_login();
require_once 'partials.php';

$rows = $conn->query('SELECT * FROM projects ORDER BY pinned DESC, year DESC, id DESC')->fetch_all(MYSQLI_ASSOC);
admin_header('Projects', 'projects');
?>
<div class="head"><h1>Projects</h1><a class="btn" href="project_form.php">Add new project</a></div>
<div class="table-wrap">
<table class="responsive">
  <thead><tr><th>Title</th><th>Week</th><th>Type</th><th>Difficulty</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td data-label="Title"><?= e($r['title']) ?><?= $r['pinned'] ? ' <span class="tag pinned">Best work</span>' : '' ?></td>
      <td data-label="Week"><?= e($r['week_label'] ?: '-') ?></td>
      <td data-label="Type"><span class="tag"><?= e($r['activity_type']) ?></span></td>
      <td data-label="Difficulty"><?= (int)$r['difficulty'] ?> / 5</td>
      <td data-label="Actions" class="actions">
        <a class="btn small" href="project_form.php?id=<?= (int)$r['id'] ?>">Edit</a>
        <a class="btn small danger" href="process_project.php?action=delete&id=<?= (int)$r['id'] ?>&token=<?= csrf_token() ?>" onclick="return confirm('Are you sure?')">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" class="empty">No projects yet. Add your first one.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php admin_footer();
