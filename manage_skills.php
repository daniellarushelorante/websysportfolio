<?php
require_once '../includes/db.php';
require_login();
require_once 'partials.php';

$rows = $conn->query('SELECT * FROM skills ORDER BY category, skill_name')->fetch_all(MYSQLI_ASSOC);
admin_header('Skills', 'skills');
?>
<div class="head"><h1>Skills</h1><a class="btn" href="skill_form.php">Add new skill</a></div>
<div class="table-wrap">
<table class="responsive">
  <thead><tr><th>Skill</th><th>Category</th><th>Proficiency</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td data-label="Skill"><?= e($r['skill_name']) ?></td>
      <td data-label="Category"><?= e($r['category']) ?></td>
      <td data-label="Proficiency"><?= (int)$r['proficiency'] ?>%</td>
      <td data-label="Actions" class="actions">
        <a class="btn small" href="skill_form.php?id=<?= (int)$r['id'] ?>">Edit</a>
        <a class="btn small danger" href="process_skill.php?action=delete&id=<?= (int)$r['id'] ?>&token=<?= csrf_token() ?>" onclick="return confirm('Are you sure?')">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="4" class="empty">No skills yet. Add your first one.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php admin_footer();
