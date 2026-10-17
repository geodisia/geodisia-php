<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require dirname(__DIR__) . '/includes/deco.php';

$page = 'home';
$pageTitle = $t['meta']['title'];
$pageDescription = $t['meta']['description'];
$f = $t['contact']['form'];

// Resultado del envío sin JavaScript (patrón PRG)
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$old = $flash['old'] ?? [];
$errs = $flash['errors'] ?? [];
$preService = $old['service'] ?? (in_array($_GET['servicio'] ?? '', SERVICE_KEYS, true) ? $_GET['servicio'] : '');

require dirname(__DIR__) . '/includes/header.php';
?>
<section id="inicio" class="gd-hero">
  <?php deco('left:-120px;bottom:-60px'); ?>
  <div class="gd-container gd-hero__grid">
    <div>
      <span class="gd-eyebrow"><?= e($t['hero']['eyebrow']) ?></span>
      <h1><?= e($t['hero']['title']) ?></h1>
      <p class="gd-hero__text"><?= e($t['hero']['text']) ?></p>
      <div class="gd-hero__actions">
        <a href="#contacto" class="gd-btn gd-btn--primary"><?= e($t['hero']['primary']) ?></a>
        <a href="#servicios" class="gd-btn gd-btn--outline"><?= e($t['hero']['secondary']) ?></a>
      </div>
    </div>
    <div class="gd-hero__media">
      <img src="assets/img/hero.jpg" alt="<?= e($t['hero']['imgAlt']) ?>" width="1400" height="882" fetchpriority="high">
    </div>
  </div>
</section>

<section id="servicios" class="gd-section">
  <div class="gd-container">
    <div class="gd-services__head">
      <div>
        <span class="gd-eyebrow"><?= e($t['services']['eyebrow']) ?></span>
        <h2 class="gd-h2"><?= e($t['services']['title']) ?></h2>
      </div>
      <p class="gd-note"><?= e($t['services']['note']) ?></p>
    </div>
    <div class="gd-cards">
      <?php foreach (SERVICE_KEYS as $k): $s = $t['services']['items'][$k]; ?>
        <article class="gd-card">
          <img class="gd-card__img" src="assets/img/svc-<?= $k ?>.jpg" alt="<?= e($s['alt']) ?>" width="992" height="672" loading="lazy">
          <div class="gd-card__body">
            <span class="gd-card__icon"><?= $ICONS[$k] ?></span>
            <div><h3><?= e($s['title']) ?></h3><p><?= e($s['text']) ?></p></div>
          </div>
          <div class="gd-card__foot">
            <a href="<?= e('index.php?lang=' . $lang . '&servicio=' . $k . '#contacto') ?>" class="gd-btn gd-btn--outline gd-btn--sm" data-service="<?= $k ?>"><?= e($t['services']['cta']) ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="beneficios" class="gd-section gd-section--light">
  <?php deco('right:-140px;top:20px'); ?>
  <div class="gd-container">
    <span class="gd-eyebrow"><?= e($t['benefits']['eyebrow']) ?></span>
    <h2 class="gd-h2"><?= e($t['benefits']['title']) ?></h2>
    <div class="gd-benefits">
      <?php foreach ($t['benefits']['items'] as $i => $b): ?>
        <div class="gd-benefit"><span class="gd-benefit__num">0<?= $i + 1 ?></span><h3><?= e($b['title']) ?></h3><p><?= e($b['text']) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="contacto" class="gd-section">
  <div class="gd-container gd-contact">
    <div>
      <span class="gd-eyebrow"><?= e($t['contact']['eyebrow']) ?></span>
      <h2 class="gd-h2"><?= e($t['contact']['title']) ?></h2>
      <p class="gd-lead"><?= e($t['contact']['text']) ?></p>
      <ul class="gd-contact__list">
        <li><span class="gd-ico"><?= $ICONS['mail'] ?></span><span><small><?= e($t['contact']['emailLabel']) ?></small><a href="mailto:ventas@geodisia.com">ventas@geodisia.com</a></span></li>
        <li><span class="gd-ico"><?= $ICONS['phone'] ?></span><span><small><?= e($t['contact']['phoneLabel']) ?></small><a href="tel:+524421814995">442 181 49 95</a></span></li>
        <li><span class="gd-ico"><?= $ICONS['web'] ?></span><span><small><?= e($t['contact']['webLabel']) ?></small><a href="https://www.geodisia.com" target="_blank" rel="noopener">www.geodisia.com</a></span></li>
      </ul>
    </div>

    <form class="gd-form" id="gd-form" method="post" action="contact.php" novalidate
          data-errors='<?= e(json_encode($f['errors'], JSON_UNESCAPED_UNICODE)) ?>' data-sending="<?= e($f['sending']) ?>" data-submit="<?= e($f['submit']) ?>">
      <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
      <input type="hidden" name="lang" value="<?= e($lang) ?>">
      <input type="hidden" name="ts" value="<?= time() ?>">
      <?php
      $fieldAttrs = function (string $n) use ($errs): string {
          return 'id="f-' . $n . '" name="' . $n . '"' . (isset($errs[$n]) ? ' aria-invalid="true" aria-describedby="e-' . $n . '"' : '');
      };
      $err = function (string $n) use ($errs, $f): string {
          return '<span id="e-' . $n . '" class="gd-error" ' . (isset($errs[$n]) ? '' : 'hidden') . '>' . (isset($errs[$n]) ? e($f['errors'][$n]) : '') . '</span>';
      };
      ?>
      <div class="gd-field"><label for="f-name"><?= e($f['name']) ?></label><input <?= $fieldAttrs('name') ?> autocomplete="name" required maxlength="100" value="<?= e($old['name'] ?? '') ?>"><?= $err('name') ?></div>
      <div class="gd-field"><label for="f-email"><?= e($f['email']) ?></label><input <?= $fieldAttrs('email') ?> type="email" autocomplete="email" required maxlength="150" value="<?= e($old['email'] ?? '') ?>"><?= $err('email') ?></div>
      <div class="gd-field"><label for="f-phone"><?= e($f['phone']) ?></label><input <?= $fieldAttrs('phone') ?> type="tel" autocomplete="tel" required maxlength="25" value="<?= e($old['phone'] ?? '') ?>"><?= $err('phone') ?></div>
      <div class="gd-field"><label for="f-service"><?= e($f['service']) ?></label>
        <select <?= $fieldAttrs('service') ?> required>
          <option value=""><?= e($f['servicePlaceholder']) ?></option>
          <?php foreach (SERVICE_KEYS as $k): ?>
            <option value="<?= $k ?>" <?= $preService === $k ? 'selected' : '' ?>><?= e($t['services']['items'][$k]['title']) ?></option>
          <?php endforeach; ?>
        </select><?= $err('service') ?></div>
      <div class="gd-field gd-field--full"><label for="f-message"><?= e($f['message']) ?></label><textarea <?= $fieldAttrs('message') ?> required maxlength="2000"><?= e($old['message'] ?? '') ?></textarea><?= $err('message') ?></div>
      <div class="gd-hp" aria-hidden="true"><label for="f-website">Website</label><input id="f-website" name="website" tabindex="-1" autocomplete="off"></div>
      <p class="gd-consent gd-field--full"><?= e($f['privacy']) ?> <a href="<?= e(url('privacidad.php', $lang)) ?>"><?= e($f['privacyLink']) ?></a>.</p>

      <div id="gd-form-status" class="gd-field--full" role="status" aria-live="polite">
        <?php if ($flash && ($flash['status'] ?? '') === 'ok'): ?>
          <div class="gd-alert gd-alert--ok"><?= e($f['success']) ?></div>
        <?php elseif ($flash && in_array($flash['status'] ?? '', ['not_configured', 'error', 'spam', 'rate'], true)): ?>
          <div class="gd-alert gd-alert--err"><?= e(match ($flash['status']) {
              'not_configured' => $f['notConfigured'], 'spam' => $f['errors']['spam'], 'rate' => $f['errors']['rate'], default => $f['failure'] }) ?>
            <a href="mailto:ventas@geodisia.com">ventas@geodisia.com</a> · <a href="tel:+524421814995">442 181 49 95</a> · <a href="<?= e(wa_link($t['whatsapp']['message'])) ?>" target="_blank" rel="noopener">WhatsApp</a></div>
        <?php endif; ?>
      </div>
      <template id="gd-tpl-ok"><div class="gd-alert gd-alert--ok"><?= e($f['success']) ?></div></template>
      <template id="gd-tpl-err"><div class="gd-alert gd-alert--err"><span data-msg></span> <a href="mailto:ventas@geodisia.com">ventas@geodisia.com</a> · <a href="tel:+524421814995">442 181 49 95</a> · <a href="<?= e(wa_link($t['whatsapp']['message'])) ?>" target="_blank" rel="noopener">WhatsApp</a></div></template>
      <script type="application/json" id="gd-msgs"><?= json_encode(['not_configured' => $f['notConfigured'], 'error' => $f['failure'], 'spam' => $f['errors']['spam'], 'rate' => $f['errors']['rate']], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

      <div class="gd-field--full"><button type="submit" class="gd-btn gd-btn--primary"><?= e($f['submit']) ?></button></div>
    </form>
  </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
