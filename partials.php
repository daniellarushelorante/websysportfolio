<?php
// Shared admin layout. Usage: admin_header('Title', 'skills'); ... admin_footer();
function admin_header(string $title, string $active): void {
    $flash = get_flash();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> – Admin</title>
<link rel="stylesheet" href="admin_style.css">
</head>
<body>
<header class="topbar">
  <span class="logo">daniella<i>’s</i> portfolio</span>
  <div class="toplinks">
    <a class="pill" href="../index.php" target="_blank" rel="noopener">View site</a>
    <a class="pill" href="logout.php">Log out</a>
  </div>
</header>
<main class="content">
  <?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['msg']) ?></div>
  <?php endif; ?>
<?php
}

function admin_footer(): void {
    $active = basename($_SERVER['SCRIPT_NAME']);
    $nav = [
        ['Home', 'dashboard.php', ['dashboard.php']],
        ['About me', 'manage_personal_info.php', ['manage_personal_info.php']],
        ['Skills', 'manage_skills.php', ['manage_skills.php', 'skill_form.php']],
        ['Experience', 'manage_experience.php', ['manage_experience.php', 'experience_form.php']],
        ['Projects', 'manage_projects.php', ['manage_projects.php', 'project_form.php']],
        ['Certificates', 'manage_certificates.php', ['manage_certificates.php', 'certificate_form.php']],
    ]; ?>
</main>
<nav class="dock" aria-label="Admin sections">
  <?php foreach ($nav as [$label, $href, $pages]): ?>
    <a href="<?= $href ?>" class="<?= in_array($active, $pages, true) ? 'active' : '' ?>" aria-label="<?= e($label) ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</nav>
</body>
</html>
<?php }
