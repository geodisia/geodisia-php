<?php
if (!function_exists('deco')) {
    function deco(string $style): void { ?>
<svg class="gd-deco" style="<?= htmlspecialchars($style, ENT_QUOTES) ?>" viewBox="0 0 600 300" width="600" height="300" aria-hidden="true">
  <path d="M10 250 C 140 250, 160 90, 300 110 S 470 40, 590 60" stroke="#00A8F4"/>
  <path d="M40 290 C 200 270, 260 190, 380 200 S 520 150, 590 170" stroke="#00E4A7"/>
  <circle cx="300" cy="110" r="6" fill="#fff" stroke="#00A8F4"/>
  <circle cx="590" cy="60" r="4" fill="#00A8F4" stroke="#00A8F4"/>
  <circle cx="380" cy="200" r="6" fill="#fff" stroke="#00E4A7"/>
  <circle cx="10" cy="250" r="4" fill="#00E4A7" stroke="#00E4A7"/>
</svg>
<?php }
}
