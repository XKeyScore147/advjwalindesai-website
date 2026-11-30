<?php
define('APP_ROOT', __DIR__);
require APP_ROOT . '/includes/functions.php';

$sectors = data('sectors');

$page = [
    'title'       => 'Sector Expertise',
    'description' => 'Sector focus of the practice of Adv. Jwalin J. Desai: sports law, renewable energy and fintech — legal and regulatory considerations in each sector.',
    'path'        => 'sector-expertise',
    'breadcrumbs' => [['label' => 'Home', 'path' => ''], ['label' => 'Sector Expertise', 'path' => 'sector-expertise']],
];

require APP_ROOT . '/includes/header.php';

page_hero([
    'eyebrow' => 'Sector Expertise',
    'title'   => 'Industry context, applied to legal questions.',
    'intro'   => 'Sector-specific regulation shapes how legal issues arise and are resolved. The practice gives particular attention to sport, renewable energy and financial technology.',
    'image'   => 'sectors/fintech',
    'crumbs'  => [['label' => 'Home', 'url' => url()], ['label' => 'Sector Expertise']],
]);
?>

<section class="section section--ivory" aria-label="Sectors">
    <div class="container">
        <?php foreach ($sectors as $i => $s): ?>
            <article class="sector-feature" aria-labelledby="sector-<?= e($s['slug']) ?>">
                <div class="sector-feature__media" data-image-reveal>
                    <?= picture('sectors/' . $s['slug'], [640, 1280, 1600], ['alt' => $s['image_alt'], 'sizes' => '(max-width: 1023px) 100vw, 58vw', 'width' => 1600, 'height' => 1100]) ?>
                    <span class="sector-feature__num" aria-hidden="true"><?= idx($i + 1) ?></span>
                </div>
                <div>
                    <p class="eyebrow" data-reveal><?= icon($s['icon'], 'icon icon--sm', 1.5) ?> Sector</p>
                    <h2 id="sector-<?= e($s['slug']) ?>" data-split><?= e($s['title']) ?></h2>
                    <p class="sector-feature__tagline" data-reveal><?= e($s['tagline']) ?></p>
                    <p class="sector-feature__text" data-reveal><?= e($s['summary']) ?></p>
                    <ul class="ruled-list" role="list" data-stagger>
                        <?php foreach (array_slice($s['focus'], 0, 4) as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
                    </ul>
                    <a class="link-arrow" href="<?= e(url('sector-expertise/' . $s['slug'])) ?>" data-reveal>Explore <?= e($s['short']) ?> <?= icon('arrow-right', 'icon icon--sm') ?></a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="cta-band" aria-labelledby="cta-title">
    <div class="container cta-band__inner">
        <div>
            <h2 id="cta-title">Ten areas of practice.</h2>
            <p>The sector work draws on the full range of the practice — from corporate and regulatory advisory to disputes.</p>
        </div>
        <a class="btn btn--primary" href="<?= e(url('practice-areas')) ?>">Practice Areas <?= icon('arrow-right', 'icon icon--sm') ?></a>
    </div>
</section>

<?php require APP_ROOT . '/includes/footer.php'; ?>
