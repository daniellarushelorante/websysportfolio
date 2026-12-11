<?php
/**
 * Read-only source viewer for the activity files.
 * Only serves files that sit inside activities/<slug>/files/.
 */
require_once __DIR__ . '/_data.php';
require_once __DIR__ . '/_render.php';

$req  = (string)($_GET['f'] ?? '');
$base = realpath(__DIR__);
$path = realpath(__DIR__ . '/' . $req);

$allowedExt = ['php', 'html', 'css', 'txt'];
$ext        = strtolower(pathinfo((string)$path, PATHINFO_EXTENSION));

$ok = $path !== false
   && $base !== false
   && strncmp($path, $base . DIRECTORY_SEPARATOR, strlen($base) + 1) === 0
   && is_file($path)
   && strpos(str_replace('\\', '/', substr($path, strlen($base))), '/files/') !== false
   && in_array($ext, $allowedExt, true);

if (!$ok) {
    http_response_code(404);
    $title = 'File not found';
} else {
    $title = basename($path);
}

// Work out which activity this belongs to, for the back link.
$slug = '';
if ($ok) {
    $rel  = ltrim(str_replace('\\', '/', substr($path, strlen($base))), '/');
    $slug = strtok($rel, '/');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= ae($title) ?> – source</title>
<link rel="stylesheet" href="viewer.css">
</head>
<body>
<div class="wrap">
  <?php if ($ok && isset($ACTIVITIES[$slug])): ?>
    <a class="back" href="<?= ae($slug) ?>/">&larr; back to <?= ae($ACTIVITIES[$slug]['title']) ?></a>
  <?php else: ?>
    <a class="back" href="index.php">&larr; back to all activities</a>
  <?php endif; ?>

  <p class="chap">source code</p>
  <h1><?= ae($title) ?></h1>

  <?php if (!$ok): ?>
    <p class="lead">That file is not one of the activity files.</p>
  <?php else: ?>
    <?php if ($ext === 'php'): ?>
      <div class="paper code"><?php highlight_file($path); ?></div>
    <?php else: ?>
      <div class="paper code"><pre><code><?= ae(file_get_contents($path)) ?></code></pre></div>
    <?php endif; ?>
    <?php $safeHref = implode('/', array_map('rawurlencode', explode('/', $rel))); ?>
    <p style="margin-top:1.25rem"><a class="mini ghost" href="<?= $safeHref ?>"><?= in_array($ext, ['php','html'], true) ? 'Run this file' : 'Open this file' ?></a></p>
  <?php endif; ?>
</div>
</body>
</html>
