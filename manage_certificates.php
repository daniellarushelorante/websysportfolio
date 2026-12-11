<?php
require_once '../includes/db.php';
require_login();
require_once 'partials.php';

$rows = $conn->query('SELECT * FROM certificates ORDER BY sort_order, issue_date DESC')->fetch_all(MYSQLI_ASSOC);
admin_header('Certificates', 'certificates');
?>
<div class="head"><h1>Certificates</h1><a class="btn" href="certificate_form.php">Add new certificate</a></div>
<div class="table-wrap">
<table class="responsive">
  <thead><tr><th>Certificate</th><th>Issued by</th><th>Date</th><th>Order</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td data-label="Certificate"><?= e($r['title']) ?></td>
      <td data-label="Issued by"><?= e($r['issuer']) ?></td>
      <td data-label="Date"><?= e($r['date_label'] ?: ($r['issue_date'] ?: '—')) ?></td>
      <td data-label="Order"><?= (int)$r['sort_order'] ?></td>
      <td data-label="Actions" class="actions">
        <a class="btn small" href="certificate_form.php?id=<?= (int)$r['id'] ?>">Edit</a>
        <a class="btn small danger" href="process_certificate.php?action=delete&id=<?= (int)$r['id'] ?>&token=<?= csrf_token() ?>" onclick="return confirm('Are you sure?')">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" class="empty">No certificates yet. Add your first one.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<p class="hint">Lower order numbers show first on the public page.</p>
<?php admin_footer();
