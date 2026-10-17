<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
$page = 'privacy';
$pageTitle = $t['meta']['privacyTitle'];
$pageDescription = $t['meta']['privacyDescription'];
$p = $t['privacy'];
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="gd-section gd-section--light">
  <div class="gd-container gd-privacy">
    <h1><?= e($p['title']) ?></h1>
    <p class="gd-draft"><?= e($p['draft']) ?><br><?= e($p['updated']) ?></p>
    <?php foreach ($p['sections'] as $s): ?>
      <h2><?= e($s['h']) ?></h2>
      <?php foreach ($s['p'] as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
    <?php endforeach; ?>
    <p style="margin-top:2rem"><a href="<?= e(url('index.php', $lang, 'contacto')) ?>" class="gd-btn gd-btn--primary"><?= e($p['back']) ?></a></p>
  </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
