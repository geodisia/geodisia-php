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
        </ul>
      </div>
      <div>
        <h4><?= e($t['footer']['contact']) ?></h4>
        <ul>
          <li><a href="mailto:ventas@geodisia.com">ventas@geodisia.com</a></li>
          <li><a href="tel:+524421814995">442 181 49 95</a></li>
          <li><a href="https://www.geodisia.com" target="_blank" rel="noopener">www.geodisia.com</a></li>
          <li><a href="<?= e(wa_link($t['whatsapp']['message'])) ?>" target="_blank" rel="noopener">WhatsApp: +52 442 181 49 95</a></li>
          <li><a href="<?= e(url('privacidad.php', $lang)) ?>"><?= e($t['footer']['privacy']) ?></a></li>
        </ul>
      </div>
    </div>
    <div class="gd-footer__bottom">
      <span>© <?= date('Y') ?> GeoDisIA. <?= e($t['footer']['rights']) ?></span>
      <a href="<?= e(url('privacidad.php', $lang)) ?>"><?= e($t['footer']['privacy']) ?></a>
    </div>
  </div>
</footer>
<a class="gd-wa" href="<?= e(wa_link($t['whatsapp']['message'])) ?>" target="_blank" rel="noopener"
   aria-label="<?= e($t['whatsapp']['label']) ?>" title="<?= e($t['whatsapp']['label']) ?>"><?= $ICONS['whatsapp'] ?></a>
<script src="assets/js/main.js" defer></script>
</body>
</html>
