<?php
declare(strict_types=1);
$includesDir = is_dir(__DIR__ . '/includes') ? __DIR__ . '/includes' : dirname(__DIR__) . '/includes';
require $includesDir . '/bootstrap.php';
require $includesDir . '/deco.php';

$page = 'thanks';
$pageTitle = $t['meta']['thanksTitle'];
$pageDescription = $t['meta']['thanksDescription'];
$th = $t['thanks'];

require $includesDir . '/header.php';
?>
<!-- Evento de conversión de Google Ads & Analítica -->
<script>
  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({
    event: 'ads_conversion_thank_you',
    page_title: '<?= e($pageTitle) ?>'
  });
</script>

<section class="gd-section gd-section--light">
  <?php deco('left:-80px;top:20px;opacity:.35'); ?>
  <?php deco('right:-100px;bottom:-40px;opacity:.25'); ?>
  <div class="gd-container gd-thanks">
    <div class="gd-thanks__card">
      <div class="gd-thanks__icon-wrap" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
      </div>

      <span class="gd-eyebrow"><?= e($th['eyebrow']) ?></span>
      <h1><?= e($th['title']) ?></h1>
      <p class="gd-thanks__subtitle"><?= e($th['subtitle']) ?></p>
      <p class="gd-thanks__text"><?= e($th['text']) ?></p>

      <div class="gd-thanks__steps">
        <h3><?= e($th['stepsTitle']) ?></h3>
        <div class="gd-thanks__steps-grid">
          <?php foreach ($th['steps'] as $st): ?>
            <div class="gd-thanks__step">
              <span class="gd-thanks__step-num"><?= e($st['num']) ?></span>
              <strong><?= e($st['title']) ?></strong>
              <p><?= e($st['desc']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="gd-thanks__urgent">
        <strong><?= e($th['urgentTitle']) ?></strong>
        <p><?= e($th['urgentText']) ?></p>
        <div class="gd-thanks__urgent-actions">
          <a href="<?= e(wa_link($t['whatsapp']['message'])) ?>" target="_blank" rel="noopener" class="gd-btn gd-btn--primary gd-btn--sm" style="background:#25d366;border-color:#25d366;color:#ffffff;">
            <?= $ICONS['whatsapp'] ?>
            <span><?= e($th['waBtn']) ?></span>
          </a>
          <a href="tel:+524426794874" class="gd-btn gd-btn--outline gd-btn--sm">
            <?= $ICONS['phone'] ?>
            <span><?= e($th['callBtn']) ?></span>
          </a>
        </div>
      </div>

      <div class="gd-thanks__actions">
        <a href="<?= e(url('index.php', $lang)) ?>" class="gd-btn gd-btn--primary">
          <?= e($th['backHome']) ?>
        </a>
      </div>
    </div>
  </div>
</section>

<?php require $includesDir . '/footer.php'; ?>

