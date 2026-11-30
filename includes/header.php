<?php
/**
 * Document head and site header. Include at the top of every page after
 * defining $page.
 */

defined('APP_ROOT') || exit('No direct access.');

$page = $page ?? [];
$hdr_bodyClass = trim('page ' . ($page['body_class'] ?? ''));
$hdr_logoImage = config('brand.logo_image');
$hdr_disclaimer = config('disclaimer');
?><!doctype html>
<html lang="en-IN" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <script>document.documentElement.className=document.documentElement.className.replace('no-js','js');</script>
<?php require APP_ROOT . '/includes/seo.php'; ?>
    <meta name="theme-color" content="#101D2D">
    <meta name="format-detection" content="telephone=no">
    <link rel="icon" href="<?= e(url('favicon.ico')) ?>" sizes="any">
    <link rel="icon" href="<?= e(url('assets/images/branding/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="apple-touch-icon" href="<?= e(url('assets/images/branding/apple-touch-icon.png')) ?>">
    <link rel="manifest" href="<?= e(url('site.webmanifest')) ?>">
    <link rel="preload" href="<?= e(url('assets/fonts/cormorant-garamond-latin-500-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= e(url('assets/fonts/inter-latin-400-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<?php if (!empty($page['preload_image'])): ?>
    <link rel="preload" as="image" href="<?= e($page['preload_image']['src']) ?>" imagesrcset="<?= e($page['preload_image']['srcset']) ?>" imagesizes="100vw" fetchpriority="high">
<?php endif; ?>
<?= stylesheet_tags() ?>    <script src="<?= e(asset('js/vendor/gsap.min.js')) ?>" defer></script>
    <script src="<?= e(asset('js/vendor/ScrollTrigger.min.js')) ?>" defer></script>
    <script src="<?= e(asset('js/main.js')) ?>" defer></script>
    <script src="<?= e(asset('js/animations.js')) ?>" defer></script>
</head>
<body class="<?= e($hdr_bodyClass) ?>"<?php if (!empty($hdr_disclaimer['enabled'])): ?> data-disclaimer-days="<?= (int) $hdr_disclaimer['remember_days'] ?>" data-disclaimer-version="<?= e($hdr_disclaimer['version']) ?>" data-disclaimer-decline="<?= e($hdr_disclaimer['decline_url']) ?>"<?php endif; ?>>
<a class="skip-link" href="#main">Skip to main content</a>

<header class="site-header" id="site-header">
    <div class="site-header__inner container container--wide">
        <a class="brand" href="<?= e(url()) ?>" aria-label="<?= e(config('advocate.display')) ?> — Home">
            <?php if ($hdr_logoImage): ?>
                <img class="brand__logo" src="<?= e(url('assets/images/' . $hdr_logoImage)) ?>" alt="" width="48" height="30">
            <?php endif; ?>
            <span class="brand__text">
                <span class="brand__name"><?= e(config('brand.wordmark_line1')) ?></span>
                <span class="brand__tag"><?= e(config('brand.wordmark_line2')) ?></span>
            </span>
        </a>

        <?php require APP_ROOT . '/includes/navigation.php'; ?>

        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" data-menu-toggle>
            <span class="sr-only">Menu</span>
            <span class="menu-toggle__bars" aria-hidden="true"><span></span><span></span></span>
        </button>
    </div>
</header>

<main id="main" tabindex="-1">
