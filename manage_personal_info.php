<?php
require_once '../includes/db.php';
require_login();
require_once 'partials.php';

$info = $conn->query('SELECT * FROM personal_info ORDER BY id LIMIT 1')->fetch_assoc() ?: [];
$f = fn($k) => e($info[$k] ?? '');
admin_header('Personal Info', 'personal_info');
?>
<h1>Personal info</h1>
<form class="panel" method="post" action="process_personal_info.php" enctype="multipart/form-data">
  <input type="hidden" name="token" value="<?= csrf_token() ?>">
  <input type="hidden" name="id" value="<?= (int)($info['id'] ?? 0) ?>">
  <div class="photo-field">
    <div class="thumb"><?php if (!empty($info['photo'])): ?><img src="../<?= e($info['photo']) ?>" alt="Your current photo"><?php else: ?><span>No photo yet</span><?php endif; ?></div>
    <div>
      <label>Your photo <small class="muted">JPG, PNG or WebP, up to 2 MB</small>
        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
      </label>
      <?php if (!empty($info['photo'])): ?><label class="check"><input type="checkbox" name="remove_photo" value="1"> Remove current photo</label><?php endif; ?>
    </div>
  </div>
  <div class="photo-field">
    <div class="thumb"><?php if (!empty($info['resume_file'])): ?><span>PDF on file</span><?php else: ?><span>No resume yet</span><?php endif; ?></div>
    <div>
      <label>Your resume <small class="muted">PDF, up to 8 MB</small>
        <input type="file" name="resume" accept="application/pdf">
      </label>
      <?php if (!empty($info['resume_file'])): ?>
        <p class="hint"><a href="../<?= e($info['resume_file']) ?>" target="_blank" rel="noopener">View the resume currently on your site</a></p>
        <label class="check"><input type="checkbox" name="remove_resume" value="1"> Remove current resume</label>
      <?php endif; ?>
    </div>
  </div>
  <div class="grid2">
    <label>Full name <input type="text" name="full_name" value="<?= $f('full_name') ?>" maxlength="100" required></label>
    <label>Title <input type="text" name="title" value="<?= $f('title') ?>" maxlength="120" required></label>
  </div>
  <label>Tagline <input type="text" name="tagline" value="<?= $f('tagline') ?>" maxlength="255"></label>
  <label>About <textarea name="about" rows="5"><?= $f('about') ?></textarea></label>
  <div class="grid2">
    <label>Email <input type="email" name="email" value="<?= $f('email') ?>"></label>
    <label>Phone <input type="text" name="phone" value="<?= $f('phone') ?>" maxlength="40"></label>
    <label>Location <input type="text" name="location" value="<?= $f('location') ?>" maxlength="120"></label>
    <label>GitHub URL <input type="url" name="github" value="<?= $f('github') ?>"></label>
    <label>LinkedIn URL <input type="url" name="linkedin" value="<?= $f('linkedin') ?>"></label>
  </div>
  <button class="btn" type="submit">Save changes</button>
</form>
<?php admin_footer();
