<?php
declare(strict_types=1);
/** @var array $page */
$path = $page['path'] ?? current_path();
$title = $page['title'] ?? (BRAND_NAME . ' — ' . AREA_SERVED);
$description = $page['description'] ?? '';
$robots = $page['robots'] ?? 'index,follow';
$canonical = abs_url($path);
$ogImage = og_image_url();
$ogType = $page['og_type'] ?? 'website';
$bodyClass = trim('has-admin-bar ' . ($page['body_class'] ?? ''));
$ld = $page['ld'] ?? [org_ld()];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta name="robots" content="<?= e($robots) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="<?= e(BRAND_NAME) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($title) ?>">
    <meta name="twitter:description" content="<?= e($description) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <meta name="theme-color" content="#1C1F24">
    <meta name="format-detection" content="telephone=yes">
    <link rel="icon" href="<?= e(asset('icons/favicon.ico')) ?>" sizes="any">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('icons/favicon.svg')) ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('icons/favicon-32.png')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset('icons/apple-touch-180.png')) ?>">
    <link rel="manifest" href="<?= e(url_path('/manifest.webmanifest')) ?>">
    <link rel="preload" href="<?= e(asset('fonts/manrope-cyrillic-700.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= e(asset('fonts/manrope-cyrillic-400.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/main.css')) ?>">
    <?= $ld !== [] ? jsonld($ld) : '' ?>
    <script>
      window.SITE = {
        metrikaId: <?= json_encode(METRIKA_COUNTER_ID) ?>,
        phone: <?= json_encode(phone_href()) ?>,
        api: <?= json_encode(url_path('/api/send-lead.php')) ?>,
        path: <?= json_encode($path) ?>
      };
    </script>
<?php if (METRIKA_COUNTER_ID !== ''): ?>
    <script>
      (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
      m[i].l=1*new Date();
      k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
      (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");
      ym(<?= (int) METRIKA_COUNTER_ID ?>, "init", {clickmap:true,accurateTrackBounce:true,webvisor:false});
    </script>
<?php endif; ?>
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip" href="#main">К содержанию</a>
<div class="site-top">
<?php require __DIR__ . '/admin-bar.php'; ?>
<header class="header" id="top">
    <div class="header__bar">
        <a class="logo" href="<?= e(url_path('/')) ?>">
            <span class="logo__mark" aria-hidden="true"></span>
            <span class="logo__text">
                <strong><?= e(BRAND_NAME) ?></strong>
                <span><?= e(AREA_SERVED_SHORT) ?></span>
            </span>
        </a>
        <nav class="nav" id="site-nav" aria-label="Основное меню">
            <?php foreach (main_nav() as $item): ?>
                <a href="<?= e(nav_href($item)) ?>"<?= ($item['hash'] ?? '') === '' ? ' class="' . e(nav_active($item['url'])) . '"' : '' ?>><?= e($item['name']) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="header__cta">
            <a class="header__phone js-phone" href="<?= e(phone_href()) ?>"><?= e(phone_display()) ?></a>
            <a class="btn btn--primary btn--sm js-cta-calculate" href="#lead-form">Рассчитать</a>
            <button class="burger" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Открыть меню">
                <span></span>
            </button>
        </div>
    </div>
</header>
</div>
<main id="main">
