<?php
declare(strict_types=1);
$includesDir = is_dir(__DIR__ . '/includes') ? __DIR__ . '/includes' : dirname(__DIR__) . '/includes';
require $includesDir . '/bootstrap.php';
require $includesDir . '/deco.php';

$page = 'home';
$pageTitle = $t['meta']['title'];
$pageDescription = $t['meta']['description'];
$f = $t['contact']['form'];

// Resultado del envío sin JavaScript (patrón PRG)
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$old = $flash['old'] ?? [];
$errs = $flash['errors'] ?? [];
$preService = $old['service'] ?? (in_array($_GET['servicio'] ?? '', FORM_SERVICE_KEYS, true) ? $_GET['servicio'] : '');

require $includesDir . '/header.php';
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

<section id="video" class="gd-section gd-section--video">
  <?php deco('left:-100px;top:40px;opacity:.3'); ?>
  <div class="gd-container">
    <div class="gd-video__head">
      <div>
        <span class="gd-eyebrow"><?= e($t['dashcams']['eyebrow']) ?></span>
        <h2 class="gd-h2"><?= e($t['dashcams']['title']) ?></h2>
        <p class="gd-lead"><?= e($t['dashcams']['lead']) ?></p>
      </div>
      <div class="gd-video__badge-pill">
        <span class="gd-video__live-dot" aria-hidden="true"></span>
        <span><?= $lang === 'es' ? 'Transmisión 4G en tiempo real' : 'Real-time 4G live streaming' ?></span>
      </div>
    </div>

    <div class="gd-video__highlights">
      <?php foreach ($t['dashcams']['highlights'] as $hl): ?>
        <article class="gd-vhighlight">
          <?php if (!empty($hl['img'])): ?>
            <div class="gd-vhighlight__media">
              <img src="<?= e($hl['img']) ?>" alt="<?= e($hl['alt'] ?? $hl['title']) ?>" width="480" height="270" loading="lazy">
              <span class="gd-vhighlight__badge-icon"><?= $ICONS[$hl['icon']] ?? '' ?></span>
            </div>
          <?php else: ?>
            <span class="gd-vhighlight__icon"><?= $ICONS[$hl['icon']] ?? '' ?></span>
          <?php endif; ?>
          <div class="gd-vhighlight__body">
            <strong><?= e($hl['title']) ?></strong>
            <p><?= e($hl['text']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="gd-video__models-header">
      <div>
        <h3 class="gd-h3"><?= e($t['dashcams']['modelsTitle']) ?></h3>
        <p class="gd-note"><?= e($t['dashcams']['modelsSubtitle']) ?></p>
      </div>
    </div>

    <div class="gd-dashcams__grid">
      <?php foreach ($t['dashcams']['models'] as $m): ?>
        <article class="gd-dashcam-card">
          <div class="gd-dashcam-card__top">
            <span class="gd-dashcam-card__tag"><?= e($m['tag']) ?></span>
            <span class="gd-dashcam-card__badge"><?= e($m['badge']) ?></span>
          </div>
          <div class="gd-dashcam-card__head">
            <span class="gd-dashcam-card__icon"><?= $ICONS['dashcam'] ?></span>
            <div>
              <h3><?= e($m['model']) ?></h3>
            </div>
          </div>
          <p class="gd-dashcam-card__desc"><?= e($m['desc']) ?></p>
          <ul class="gd-dashcam-card__features">
            <?php foreach ($m['features'] as $feat): ?>
              <li>
                <span class="gd-dashcam-card__check"><?= $ICONS['check_bullet'] ?></span>
                <span><?= e($feat) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
          <div class="gd-dashcam-card__foot">
            <a href="<?= e('index.php?lang=' . $lang . '&servicio=video#contacto') ?>" class="gd-btn gd-btn--outline gd-btn--sm" data-service="video"><?= e($t['dashcams']['cta']) ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="plataforma" class="gd-section gd-section--platform">
  <?php deco('right:-120px;top:20px;opacity:.35'); ?>
  <div class="gd-container">
    <div class="gd-platform__head">
      <div>
        <span class="gd-eyebrow"><?= e($t['platform']['eyebrow']) ?></span>
        <h2 class="gd-h2"><?= e($t['platform']['title']) ?></h2>
        <p class="gd-lead"><?= e($t['platform']['text']) ?></p>
      </div>
      <div class="gd-platform__channels">
        <?php foreach ($t['platform']['channels'] as $ch): ?>
          <?php $chUrl = $ch['url'] ?? ''; ?>
          <<?= $chUrl ? 'a href="' . e($chUrl) . '" target="_blank" rel="noopener"' : 'div' ?> class="gd-channel-pill">
            <span class="gd-channel-pill__icon"><?= $ICONS['channel_' . $ch['key']] ?? '' ?></span>
            <div>
              <strong><?= e($ch['title']) ?></strong>
              <span><?= e($ch['badge']) ?></span>
            </div>
          </<?= $chUrl ? 'a' : 'div' ?>>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="gd-platform__grid">
      <?php foreach ($t['platform']['features'] as $feat): ?>
        <article class="gd-feat-card">
          <?php if (!empty($feat['img'])): ?>
            <div class="gd-feat-card__media">
              <img src="<?= e($feat['img']) ?>" alt="<?= e($feat['alt'] ?? $feat['title']) ?>" width="480" height="270" loading="lazy">
            </div>
          <?php endif; ?>
          <div class="gd-feat-card__top">
            <span class="gd-feat-card__icon"><?= $ICONS['feat_' . $feat['key']] ?? '' ?></span>
            <span class="gd-feat-card__tag"><?= e($feat['tag']) ?></span>
          </div>
          <h3><?= e($feat['title']) ?></h3>
          <p><?= e($feat['text']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="integraciones" class="gd-section gd-section--dark">
  <div class="gd-container">
    <div class="gd-integ__head">
      <div>
        <span class="gd-eyebrow gd-eyebrow--light"><?= e($t['integrations']['eyebrow']) ?></span>
        <h2 class="gd-h2 gd-h2--light"><?= e($t['integrations']['title']) ?></h2>
        <p class="gd-lead gd-lead--light"><?= e($t['integrations']['text']) ?></p>
      </div>
      <a href="#contacto" class="gd-btn gd-btn--outline-light"><?= e($t['integrations']['cta']) ?></a>
    </div>
    <div class="gd-integ__grid">
      <?php foreach ($t['integrations']['modes'] as $idx => $mode): ?>
      <div class="gd-integ-card">
        <div class="gd-integ-card__top">
          <span class="gd-integ-card__tag"><?= e($mode['tag']) ?></span>
          <?php if ($idx === 0): /* Push — arrow out */ ?>
            <svg class="gd-integ-card__arrow" viewBox="0 0 48 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <rect x="0" y="10" width="28" height="4" rx="2" fill="url(#grad-push)"/>
              <path d="M28 12 L40 4 L40 20 Z" fill="url(#grad-push)"/>
              <defs><linearGradient id="grad-push" x1="0" y1="0" x2="48" y2="0" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#00a8f4"/><stop offset="100%" stop-color="#00e4a7"/></linearGradient></defs>
            </svg>
          <?php else: /* Pull — arrow in */ ?>
            <svg class="gd-integ-card__arrow" viewBox="0 0 48 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <rect x="20" y="10" width="28" height="4" rx="2" fill="url(#grad-pull)"/>
              <path d="M20 12 L8 4 L8 20 Z" fill="url(#grad-pull)"/>
              <defs><linearGradient id="grad-pull" x1="48" y1="0" x2="0" y2="0" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#00a8f4"/><stop offset="100%" stop-color="#00e4a7"/></linearGradient></defs>
            </svg>
          <?php endif; ?>
        </div>
        <h3><?= e($mode['title']) ?></h3>
        <p><?= e($mode['text']) ?></p>
        <ul class="gd-integ-card__list">
          <?php foreach ($mode['items'] as $item): ?>
            <li><?= e($item) ?></li>
          <?php endforeach; ?>
        </ul>
        <div class="gd-integ-card__code" aria-hidden="true">
          <?php if ($idx === 0): ?>
            <span class="tok-c">// GeoDisIA → Tu sistema</span><br>
            <span class="tok-k">POST</span> <span class="tok-s">https://tu-servidor.com/gps</span><br>
            <span class="tok-p">{</span> <span class="tok-a">"lat"</span>: <span class="tok-n">20.5889</span>, <span class="tok-a">"lng"</span>: <span class="tok-n">-100.3897</span>,<br>
            &nbsp;&nbsp;<span class="tok-a">"unit"</span>: <span class="tok-s">"GD-042"</span>, <span class="tok-a">"ts"</span>: <span class="tok-n">1729165200</span> <span class="tok-p">}</span>
          <?php else: ?>
            <span class="tok-c">// Tu sistema → GeoDisIA</span><br>
            <span class="tok-k">GET</span> <span class="tok-s">/api/v1/positions?unit=GD-042</span><br>
            <span class="tok-p">[{</span> <span class="tok-a">"lat"</span>: <span class="tok-n">20.5889</span>, <span class="tok-a">"lng"</span>: <span class="tok-n">-100.3897</span>,<br>
            &nbsp;&nbsp;<span class="tok-a">"speed"</span>: <span class="tok-n">72</span>, <span class="tok-a">"heading"</span>: <span class="tok-n">183</span> <span class="tok-p">}]</span>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="cobertura" class="gd-section gd-section--coverage">
  <?php deco('left:-120px;top:40px;opacity:.3'); ?>
  <div class="gd-container">
    <div class="gd-coverage__head">
      <div>
        <span class="gd-eyebrow"><?= e($t['coverage']['eyebrow']) ?></span>
        <h2 class="gd-h2"><?= e($t['coverage']['title']) ?></h2>
        <p class="gd-lead"><?= e($t['coverage']['text']) ?></p>
      </div>
      <div class="gd-coverage__stats">
        <?php foreach ($t['coverage']['stats'] as $st): ?>
          <div class="gd-cov-stat">
            <strong><?= e($st['val']) ?></strong>
            <span><?= e($st['label']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="gd-coverage__cards">
      <?php foreach ($t['coverage']['badges'] as $b): ?>
        <article class="gd-cov-card">
          <div class="gd-cov-card__top">
            <span class="gd-cov-card__flag"><?= e($b['flag']) ?></span>
            <span class="gd-cov-card__op"><?= e($b['operator']) ?></span>
          </div>
          <h3><?= e($b['country']) ?></h3>
          <p><?= e($b['desc']) ?></p>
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

<section class="gd-trust-strip">
  <div class="gd-container">
    <p class="gd-trust-strip__eyebrow"><?= e($t['trust']['eyebrow']) ?></p>
    <ul class="gd-trust-strip__list">
      <?php foreach ($t['trust']['items'] as $item): ?>
      <li class="gd-trust-item">
        <span class="gd-trust-item__icon">
          <?php if ($item['icon'] === 'warranty'): ?>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
          <?php elseif ($item['icon'] === 'coverage'): ?>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          <?php elseif ($item['icon'] === 'support'): ?>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <?php else: ?>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          <?php endif; ?>
        </span>
        <div>
          <strong><?= e($item['title']) ?></strong>
          <p><?= e($item['text']) ?></p>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>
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
        <li><span class="gd-ico"><?= $ICONS['phone'] ?></span><span><small><?= e($t['contact']['phoneLabel']) ?></small><a href="tel:+524426794874">442 679 48 74</a></span></li>
        <li><span class="gd-ico"><?= $ICONS['web'] ?></span><span><small><?= e($t['contact']['webLabel']) ?></small><a href="https://www.geodisia.com" target="_blank" rel="noopener">www.geodisia.com</a></span></li>
      </ul>
    </div>

    <form class="gd-form" id="gd-form" method="post" action="contact.php" novalidate
          data-errors='<?= e(json_encode($f['errors'], JSON_UNESCAPED_UNICODE)) ?>' data-sending="<?= e($f['sending']) ?>" data-submit="<?= e($f['submit']) ?>">
      <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
      <input type="hidden" name="lang" value="<?= e($lang) ?>">
      <input type="hidden" name="ts" value="<?= time() ?>">
      <input type="hidden" name="utm_source" id="f-utm_source" value="">
      <input type="hidden" name="utm_medium" id="f-utm_medium" value="">
      <input type="hidden" name="utm_campaign" id="f-utm_campaign" value="">
      <input type="hidden" name="utm_term" id="f-utm_term" value="">
      <?php
      $fieldAttrs = function (string $n) use ($errs): string {
          return 'id="f-' . $n . '" name="' . $n . '"' . (isset($errs[$n]) ? ' aria-invalid="true" aria-describedby="e-' . $n . '"' : '');
      };
      $err = function (string $n) use ($errs, $f): string {
          return '<span id="e-' . $n . '" class="gd-error" ' . (isset($errs[$n]) ? '' : 'hidden') . '>' . (isset($errs[$n]) ? e($f['errors'][$n]) : '') . '</span>';
      };
      ?>
      <div class="gd-field gd-field--full"><label for="f-name"><?= e($f['name']) ?></label><input <?= $fieldAttrs('name') ?> autocomplete="name" required maxlength="100" value="<?= e($old['name'] ?? '') ?>"><?= $err('name') ?></div>
      <div class="gd-field"><label for="f-email"><?= e($f['email']) ?></label><input <?= $fieldAttrs('email') ?> type="email" autocomplete="email" required maxlength="150" value="<?= e($old['email'] ?? '') ?>"><?= $err('email') ?></div>
      <div class="gd-field"><label for="f-phone"><?= e($f['phone']) ?></label><input <?= $fieldAttrs('phone') ?> type="tel" autocomplete="tel" required maxlength="25" placeholder="<?= e($f['phonePlaceholder'] ?? '') ?>" value="<?= e($old['phone'] ?? '') ?>"><?= $err('phone') ?></div>
      <div class="gd-field"><label for="f-service"><?= e($f['service']) ?></label>
        <select <?= $fieldAttrs('service') ?> required>
          <option value=""><?= e($f['servicePlaceholder']) ?></option>
          <?php foreach (FORM_SERVICE_KEYS as $k): ?>
            <option value="<?= $k ?>" <?= $preService === $k ? 'selected' : '' ?>><?= e($t['services']['items'][$k]['title']) ?></option>
          <?php endforeach; ?>
        </select><?= $err('service') ?></div>
      <div class="gd-field"><label for="f-devices"><?= e($f['devices']) ?></label>
        <select <?= $fieldAttrs('devices') ?> required>
          <option value=""><?= e($f['devicesPlaceholder']) ?></option>
          <?php foreach ($f['devicesOptions'] as $opt): ?>
            <option value="<?= e($opt) ?>"<?= ($old['devices'] ?? '') === $opt ? ' selected' : '' ?>><?= e($opt) ?></option>
          <?php endforeach; ?>
        </select><?= $err('devices') ?></div>
      <div class="gd-field gd-field--full"><label for="f-contact_pref"><?= e($f['contactPref']) ?></label>
        <select <?= $fieldAttrs('contact_pref') ?> required>
          <option value=""><?= e($f['contactPrefPlaceholder']) ?></option>
          <?php foreach ($f['contactPrefOptions'] as $val => $label): ?>
            <option value="<?= e($val) ?>"<?= ($old['contact_pref'] ?? '') === $val ? ' selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select><?= $err('contact_pref') ?></div>
      <div class="gd-field gd-field--full"><label for="f-message"><?= e($f['message']) ?></label><textarea <?= $fieldAttrs('message') ?> required maxlength="512"><?= e($old['message'] ?? '') ?></textarea><?= $err('message') ?></div>
      <div class="gd-hp" aria-hidden="true"><label for="f-website">Website</label><input id="f-website" name="website" tabindex="-1" autocomplete="off"></div>
      <p class="gd-consent gd-field--full"><?= e($f['privacy']) ?> <a href="<?= e(url('privacidad.php', $lang)) ?>"><?= e($f['privacyLink']) ?></a>.</p>

      <div id="gd-form-status" class="gd-field--full" role="status" aria-live="polite">
        <?php if ($flash && ($flash['status'] ?? '') === 'ok'): ?>
          <div class="gd-alert gd-alert--ok"><?= e($f['success']) ?></div>
        <?php elseif ($flash && in_array($flash['status'] ?? '', ['not_configured', 'error', 'spam', 'rate'], true)): ?>
          <div class="gd-alert gd-alert--err"><?= e(match ($flash['status']) {
              'not_configured' => $f['notConfigured'], 'spam' => $f['errors']['spam'], 'rate' => $f['errors']['rate'], default => $f['failure'] }) ?>
            <a href="mailto:ventas@geodisia.com">ventas@geodisia.com</a> · <a href="tel:+524426794874">442 679 48 74</a> · <a href="<?= e(wa_link($t['whatsapp']['message'])) ?>" target="_blank" rel="noopener">WhatsApp</a></div>
        <?php endif; ?>
      </div>
      <template id="gd-tpl-ok"><div class="gd-alert gd-alert--ok"><?= e($f['success']) ?></div></template>
      <template id="gd-tpl-err"><div class="gd-alert gd-alert--err"><span data-msg></span> <a href="mailto:ventas@geodisia.com">ventas@geodisia.com</a> · <a href="tel:+524426794874">442 679 48 74</a> · <a href="<?= e(wa_link($t['whatsapp']['message'])) ?>" target="_blank" rel="noopener">WhatsApp</a></div></template>
      <script type="application/json" id="gd-msgs"><?= json_encode(['not_configured' => $f['notConfigured'], 'error' => $f['failure'], 'spam' => $f['errors']['spam'], 'rate' => $f['errors']['rate']], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

      <div class="gd-field--full"><button type="submit" class="gd-btn gd-btn--primary"><?= e($f['submit']) ?></button></div>
    </form>
  </div>
</section>
<?php require $includesDir . '/footer.php'; ?>
