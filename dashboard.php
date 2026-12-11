<?php
require_once '../includes/db.php';
require_login();
require_once 'partials.php';

// Static table names only (no user input), so a plain query is safe here.
function count_rows(mysqli $c, string $t): int {
    return (int)$c->query("SELECT COUNT(*) FROM `$t`")->fetch_row()[0];
}
$cards = [
    ['01', 'About me', 'Your name, title, bio and contact details.', 'manage_personal_info.php', null],
    ['02', 'Skills', 'The things you are good at.', 'manage_skills.php', count_rows($conn, 'skills')],
    ['03', 'Experience', 'Work and school stories.', 'manage_experience.php', count_rows($conn, 'experience')],
    ['04', 'Projects', 'Your best work, all in one place.', 'manage_projects.php', count_rows($conn, 'projects')],
    ['05', 'Certificates', 'Awards and certificates you have earned.', 'manage_certificates.php', count_rows($conn, 'certificates')],
];
admin_header('Dashboard', 'dashboard');
?>
<div class="hello">
  <p class="hand">hello, <?= e($_SESSION['admin_user']) ?></p>
  <h1>What are we updating today?</h1>
  <p class="sub">Anything you change here shows up on your public site right away.</p>
</div>
<div class="rows">
  <?php foreach ($cards as [$em, $t, $d, $href, $n]): ?>
    <a class="row" href="<?= $href ?>">
      <span class="em"><?= e($em) ?></span>
      <span class="txt"><h2><?= e($t) ?></h2><p><?= e($d) ?></p></span>
      <span class="lead"></span>
      <?php if ($n !== null): ?><span class="count"><?= $n ?> saved</span><?php endif; ?>
      <span class="arrow">→</span>
    </a>
  <?php endforeach; ?>
</div>
<?php admin_footer();
