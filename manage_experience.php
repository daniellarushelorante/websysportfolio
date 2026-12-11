<?php
require_once '../includes/db.php';
require_login();
require_once 'partials.php';

$rows = $conn->query('SELECT * FROM experience ORDER BY start_date DESC')->fetch_all(MYSQLI_ASSOC);
admin_header('Experience', 'experience');
?>
<div class="head"><h1>Experience &amp; education</h1><a class="btn" href="experience_form.php">Add new entry</a></div>
<div class="table-wrap">
<table class="responsive">
  <thead><tr><th>Type</th><th>Title</th><th>Organization</th><th>Dates</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td data-label="Type"><span class="tag"><?= e($r['type']) ?></span></td>
      <td data-label="Title"><?= e($r['title']) ?></td>
      <td data-label="Organization"><?= e($r['organization']) ?></td>
      <td data-label="Dates"><?= e(date('M Y', strtotime($r['start_date']))) ?> – <?= $r['end_date'] ? e(date('M Y', strtotime($r['end_date']))) : 'Present' ?></td>
      <td data-label="Actions" class="actions">
        <a class="btn small" href="experience_form.php?id=<?= (int)$r['id'] ?>">Edit</a>
        <a class="btn small danger" href="process_experience.php?action=delete&id=<?= (int)$r['id'] ?>&token=<?= csrf_token() ?>" onclick="return confirm('Are you sure?')">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" class="empty">No entries yet. Add your first one.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php admin_footer();
