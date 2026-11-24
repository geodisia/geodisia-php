<?php
declare(strict_types=1);
$includesDir = is_dir(__DIR__ . '/includes') ? __DIR__ . '/includes' : dirname(__DIR__) . '/includes';
require $includesDir . '/bootstrap.php';
$page = 'privacy';
$pageTitle = $t['meta']['privacyTitle'];
$pageDescription = $t['meta']['privacyDescription'];
$p = $t['privacy'];
require $includesDir . '/header.php';
?>
<section class="gd-section gd-section--light">
  <div class="gd-container gd-privacy">
    <h1><?= e($p['title']) ?></h1>
    <p class="gd-draft" style="border-left-color: var(--gd-red, #dc2626); font-weight: 600; color: var(--gd-gray-800);"><?= e($p['updated']) ?></p>
    <?php foreach ($p['sections'] as $s): ?>
      <h2><?= e($s['h']) ?></h2>
      <?php foreach ($s['p'] as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
      <?php if (!empty($s['download'])): ?>
        <p style="margin: 1.25rem 0 1.75rem;">
          <a href="<?= e($s['download']['url']) ?>" class="gd-btn gd-btn--secondary" download target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:0.5rem;text-decoration:none;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            <span><?= e($s['download']['label']) ?></span>
          </a>
        </p>
      <?php endif; ?>
    <?php endforeach; ?>
    <p style="margin-top:2.5rem"><a href="<?= e(url('index.php', $lang, 'contacto')) ?>" class="gd-btn gd-btn--primary"><?= e($p['back']) ?></a></p>
  </div>
</section>
<?php require $includesDir . '/footer.php'; ?>
