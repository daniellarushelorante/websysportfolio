<?php
/**
 * Renders one activity page. Each activities/<slug>/index.php includes this.
 */
require_once __DIR__ . '/_data.php';

if (!function_exists('ae')) {
    function ae($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

function render_activity(string $slug): void
{
    global $ACTIVITIES;

    if (!isset($ACTIVITIES[$slug])) {
        http_response_code(404);
        exit('Unknown activity.');
    }
    $a   = $ACTIVITIES[$slug];
    $dir = __DIR__ . '/' . $slug . '/files';

    // Split what is actually on disk into code and images.
    $code = $images = $docs = [];
    foreach (scandir($dir) ?: [] as $f) {
        if ($f === '.' || $f === '..' || $f === 'uploads') continue;
        if (!is_file($dir . '/' . $f)) continue;
        $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        if (in_array($ext, ['php', 'html', 'css', 'txt'], true))            $code[]   = $f;
        elseif (in_array($f, $a['assets'] ?? [], true))                      continue; // page assets, not submitted screenshots
        elseif (in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'webp'], true)) $images[] = $f;
        elseif ($ext === 'pdf')                                              $docs[]   = $f;
    }
    natcasesort($code);   $code   = array_values($code);
    natcasesort($images); $images = array_values($images);
    natcasesort($docs);   $docs   = array_values($docs);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= ae($a['title']) ?> – Daniella</title>
<link rel="stylesheet" href="../viewer.css">
</head>
<body>
<div class="wrap">
  <a class="back" href="../../index.php#work">&larr; back to the semester log</a>

  <p class="chap">web systems and technologies</p>
  <h1><?= ae($a['title']) ?></h1>
  <div class="meta">
    <span class="wk"><?= ae($a['week']) ?></span>
    <span class="typ"><?= ae($a['type']) ?> &middot; <?= ae($a['year']) ?></span>
  </div>
  <p class="lead"><?= ae($a['blurb']) ?></p>

  <div class="tags">
    <?php foreach (explode(',', $a['tech']) as $t): if (trim($t) !== ''): ?>
      <span><?= ae(trim($t)) ?></span>
    <?php endif; endforeach; ?>
  </div>

  <div class="note"><b>learned:</b> <?= ae($a['learned']) ?></div>

  <?php if (!empty($a['notes'])): ?>
    <p class="heads-up"><strong>Heads up:</strong> <?= ae($a['notes']) ?></p>
  <?php endif; ?>

  <?php if ($code): ?>
    <h2>The files</h2>
    <ul class="files">
      <?php foreach ($code as $f):
        $ext      = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        $runnable = in_array($ext, ['php', 'html'], true);
        $desc     = $a['files'][$f] ?? '';
        $href     = $slug . '/files/' . rawurlencode($f);
      ?>
      <li class="paper">
        <span class="fname"><?= ae($f) ?></span>
        <p class="fdesc"><?= ae($desc) ?></p>
        <span class="acts">
          <?php if ($runnable): $warn = $a['warn_files'][$f] ?? null; ?>
            <a class="mini" href="../<?= $href ?>"<?= $warn ? ' onclick="return confirm(' . ae(json_encode($warn)) . ')"' : '' ?>>Run<?= $warn ? ' *' : '' ?></a>
          <?php endif; ?>
          <a class="mini ghost" href="../source.php?f=<?= rawurlencode($slug . '/files/' . $f) ?>">Source</a>
        </span>
      </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <?php if ($docs): ?>
    <h2>Submitted PDF</h2>
    <ul class="files">
      <?php foreach ($docs as $f): ?>
      <li class="paper">
        <span class="fname"><?= ae($f) ?></span>
        <p class="fdesc"><?= ae($a['files'][$f] ?? 'Submitted screenshots.') ?></p>
        <span class="acts"><a class="mini" href="../<?= $slug . '/files/' . rawurlencode($f) ?>" target="_blank" rel="noopener">Open</a></span>
      </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <?php if ($images): ?>
    <h2>Screenshots</h2>
    <ul class="shots">
      <?php foreach ($images as $f): $src = '../' . $slug . '/files/' . rawurlencode($f); ?>
        <li class="paper"><a href="<?= $src ?>" target="_blank" rel="noopener"><img src="<?= $src ?>" alt="<?= ae($f) ?>" loading="lazy"></a></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

</div>
</body>
</html>
<?php
}
