<?php require __DIR__ . '/deco.php'; ?>
</main>
<footer class="gd-footer">
  <?php deco('right:-80px;top:-40px;opacity:.35'); ?>
  <div class="gd-container">
    <div class="gd-footer__grid">
      <div>
        <span class="gd-footer__logo"><img src="assets/img/LogoVerticalBlanco.png" alt="<?= e($t['nav']['logoAlt']) ?>" width="120" height="120" loading="lazy"></span>
        <p class="gd-footer__slogan"><?= e($t['slogan']) ?></p>
      </div>
      <div>
        <h4><?= e($t['footer']['services']) ?></h4>
        <ul>
          <?php foreach (SERVICE_KEYS as $k): ?>
            <li><a href="<?= e(url('index.php', $lang, 'servicios')) ?>"><?= e($t['services']['items'][$k]['title']) ?></a></li>
          <?php endforeach; ?>
          <li><a href="<?= e(url('index.php', $lang, 'video')) ?>"><?= e($t['nav']['video']) ?></a></li>
        </ul>
      </div>
      <div>
        <h4><?= e($t['footer']['contact']) ?></h4>
        <ul>
          <li><a href="mailto:ventas@geodisia.com">ventas@geodisia.com</a></li>
          <li><a href="tel:+524426794874">442 679 48 74</a></li>
          <li><a href="https://www.geodisia.com" target="_blank" rel="noopener">www.geodisia.com</a></li>
          <li><a href="<?= e(wa_link($t['whatsapp']['message'])) ?>" target="_blank" rel="noopener">WhatsApp: +52 442 679 48 74</a></li>
          <li><a href="<?= e(url('privacidad.php', $lang)) ?>"><?= e($t['footer']['privacy']) ?></a></li>
        </ul>
      </div>
      <div>
        <h4><?= e($t['footer']['social']) ?></h4>
        <ul class="gd-footer__social" style="list-style:none;padding:0;margin:0;display:grid;gap:.75rem;">
          <li>
            <a href="https://www.facebook.com/share/19ifv52jCa" target="_blank" rel="noopener noreferrer" class="gd-footer__social-link" style="display:inline-flex;align-items:center;gap:.65rem;text-decoration:none;">
              <span class="gd-footer__social-icon" style="width:32px;height:32px;min-width:32px;min-height:32px;max-width:32px;max-height:32px;border-radius:8px;background:#ffffff;border:1px solid #dbe6f0;display:inline-flex;align-items:center;justify-content:center;color:#3b5266;flex-shrink:0;overflow:hidden;">
                <?= $ICONS['facebook'] ?>
              </span>
              <span><?= e($t['footer']['facebook']) ?></span>
            </a>
          </li>
          <li>
            <a href="https://www.instagram.com/geodisia" target="_blank" rel="noopener noreferrer" class="gd-footer__social-link" style="display:inline-flex;align-items:center;gap:.65rem;text-decoration:none;">
              <span class="gd-footer__social-icon" style="width:32px;height:32px;min-width:32px;min-height:32px;max-width:32px;max-height:32px;border-radius:8px;background:#ffffff;border:1px solid #dbe6f0;display:inline-flex;align-items:center;justify-content:center;color:#3b5266;flex-shrink:0;overflow:hidden;">
                <?= $ICONS['instagram'] ?>
              </span>
              <span><?= e($t['footer']['instagram']) ?></span>
            </a>
          </li>
          <li>
            <a href="https://www.youtube.com/@GeoDisIA" target="_blank" rel="noopener noreferrer" class="gd-footer__social-link" style="display:inline-flex;align-items:center;gap:.65rem;text-decoration:none;">
              <span class="gd-footer__social-icon" style="width:32px;height:32px;min-width:32px;min-height:32px;max-width:32px;max-height:32px;border-radius:8px;background:#ffffff;border:1px solid #dbe6f0;display:inline-flex;align-items:center;justify-content:center;color:#3b5266;flex-shrink:0;overflow:hidden;">
                <?= $ICONS['youtube'] ?>
              </span>
              <span><?= e($t['footer']['youtube']) ?></span>
            </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="gd-footer__bottom">
      <span>© <?= date('Y') ?> GeoDisIA. <?= e($t['footer']['rights']) ?></span>
      <a href="<?= e(url('privacidad.php', $lang)) ?>"><?= e($t['footer']['privacy']) ?></a>
    </div>
    <div class="gd-footer__credit">
      <span><?= e($t['footer']['madeBy']) ?></span>
      <a href="https://desintegra-ai.com" target="_blank" rel="noopener" aria-label="Desintegra AI"><img src="assets/img/desintegra-ai-horizontal.jpg" alt="Desintegra AI — Marketing digital · Sistemas · Inteligencia artificial" width="1024" height="341" loading="lazy"></a>
    </div>
  </div>
</footer>
<a class="gd-wa" href="<?= e(wa_link($t['whatsapp']['message'])) ?>" target="_blank" rel="noopener"
   aria-label="<?= e($t['whatsapp']['label']) ?>" title="<?= e($t['whatsapp']['label']) ?>"><?= $ICONS['whatsapp'] ?></a>
<script src="assets/js/main.js?v=20261109_1" defer></script>
</body>
</html>
