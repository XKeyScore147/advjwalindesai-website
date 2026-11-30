<?php
if (!defined('APP_ROOT')) {
    define('APP_ROOT', __DIR__);
    require APP_ROOT . '/includes/functions.php';
    http_response_code(404);
}

$page = [
    'title'       => 'Page Not Found',
    'description' => 'The page you are looking for could not be found.',
    'path'        => current_path(),
    'noindex'     => true,
    'body_class'  => 'page--404',
];

require APP_ROOT . '/includes/header.php';
?>

<section class="error-page" data-header-theme="dark">
    <div class="container">
        <p class="error-page__code" aria-hidden="true">404</p>
        <p class="eyebrow eyebrow--light" style="margin-top: var(--space-lg)">Page not found</p>
        <h1>This page could not be found.</h1>
        <p>The address may have been mistyped, or the page may have moved. The links below lead to the main sections of the website.</p>
        <div class="hero__actions">
            <a class="btn btn--primary" href="<?= e(url()) ?>">Return Home <?= icon('arrow-right', 'icon icon--sm') ?></a>
            <a class="link-arrow link-arrow--light" href="<?= e(url('practice-areas')) ?>">Practice Areas <?= icon('arrow-right', 'icon icon--sm') ?></a>
            <a class="link-arrow link-arrow--light" href="<?= e(url('contact')) ?>">Contact <?= icon('arrow-right', 'icon icon--sm') ?></a>
        </div>
    </div>
</section>

<?php require APP_ROOT . '/includes/footer.php'; ?>
