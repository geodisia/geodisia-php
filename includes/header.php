<?php
/** @var array $t @var string $lang @var string $pageTitle @var string $pageDescription @var string $page */
$self = match ($page) { 'privacy' => 'privacidad.php', 'thanks' => 'gracias.php', default => 'index.php' };
$base = rtrim((string) ($CONFIG['site_url'] ?? 'https://www.geodisia.com'), '/');
?><!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <link rel="canonical" href="<?= e($base . '/' . $self . '?lang=' . $lang) ?>">
  <link rel="alternate" hreflang="es" href="<?= e($base . '/' . $self . '?lang=es') ?>">
  <link rel="alternate" hreflang="en" href="<?= e($base . '/' . $self . '?lang=en') ?>">
  <link rel="alternate" hreflang="x-default" href="<?= e($base . '/' . $self) ?>">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="<?= $lang === 'es' ? 'es_MX' : 'en_US' ?>">
  <meta property="og:image" content="<?= e($base . '/assets/img/hero.jpg') ?>">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" type="image/png" href="favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&display=swap">
  <link rel="stylesheet" href="assets/css/site.css?v=20261123_1">
  <script>window.dataLayer = window.dataLayer || [];</script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Organization",
        "@id": "<?= e($base) ?>/#organization",
        "name": "GeoDisIA",
        "url": "<?= e($base) ?>",
        "logo": {
          "@type": "ImageObject",
          "url": "<?= e($base) ?>/assets/img/LogoVerticalBlanco.png"
        },
        "description": "<?= e($pageDescription) ?>",
        "email": "ventas@geodisia.com",
        "telephone": "+52-442-679-4874",
        "sameAs": [
          "https://www.facebook.com/share/19ifv52jCa",
          "https://www.instagram.com/geodisia",
          "https://www.youtube.com/@GeoDisIA"
        ],
        "areaServed": [
          { "@type": "Country", "name": "Mexico" },
          { "@type": "Country", "name": "United States" },
          { "@type": "Country", "name": "Canada" }
        ]
      },
      {
        "@type": "WebSite",
        "@id": "<?= e($base) ?>/#website",
        "url": "<?= e($base) ?>",
        "name": "GeoDisIA",
        "inLanguage": "<?= $lang === 'es' ? 'es-MX' : 'en-US' ?>",
        "publisher": { "@id": "<?= e($base) ?>/#organization" }
      }
    ]
  }
  </script>
</head>
<body class="gd" style="margin:0">
<a class="gd-skip" href="#main"><?= e($t['nav']['skip']) ?></a>
<header class="gd-header">
  <div class="gd-container gd-header__inner">
    <a href="<?= e(url('index.php', $lang)) ?>" class="gd-logo">
      <img src="assets/img/LogoHorizontalBlanco.png" alt="<?= e($t['nav']['logoAlt']) ?>" width="170" height="62">
    </a>
    <button class="gd-burger" type="button" aria-expanded="false" aria-controls="gd-nav"
            aria-label="<?= e($t['nav']['menu']) ?>" data-label-open="<?= e($t['nav']['menu']) ?>" data-label-close="<?= e($t['nav']['close']) ?>"><span></span></button>
    <nav id="gd-nav" class="gd-nav" aria-label="<?= $lang === 'es' ? 'Principal' : 'Main' ?>">
      <ul class="gd-nav__links">
        <li><a href="<?= e(url('index.php', $lang, 'inicio')) ?>"><?= e($t['nav']['home']) ?></a></li>
        <li><a href="<?= e(url('index.php', $lang, 'servicios')) ?>"><?= e($t['nav']['services']) ?></a></li>
        <li><a href="<?= e(url('index.php', $lang, 'video')) ?>"><?= e($t['nav']['video']) ?></a></li>
        <li><a href="<?= e(url('index.php', $lang, 'plataforma')) ?>"><?= e($t['nav']['platform']) ?></a></li>
        <li><a href="<?= e(url('index.php', $lang, 'cobertura')) ?>"><?= e($t['nav']['coverage']) ?></a></li>
        <li><a href="<?= e(url('index.php', $lang, 'beneficios')) ?>"><?= e($t['nav']['benefits']) ?></a></li>
        <li><a href="<?= e(url('index.php', $lang, 'contacto')) ?>"><?= e($t['nav']['contact']) ?></a></li>
      </ul>
      <div class="gd-lang" role="group" aria-label="<?= e($t['nav']['lang']) ?>">
        <a href="<?= e($self) ?>?lang=es" lang="es" hreflang="es" <?= $lang === 'es' ? 'aria-current="true"' : '' ?>>ES</a>
        <a href="<?= e($self) ?>?lang=en" lang="en" hreflang="en" <?= $lang === 'en' ? 'aria-current="true"' : '' ?>>EN</a>
      </div>
      <a href="<?= e(url('index.php', $lang, 'contacto')) ?>" class="gd-btn gd-btn--primary gd-btn--sm"><?= e($t['nav']['cta']) ?></a>
    </nav>
  </div>
</header>
<main id="main" class="gd-main">
