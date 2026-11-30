<?php
define('APP_ROOT', __DIR__);
require APP_ROOT . '/includes/functions.php';

$areas = data('practice-areas');

$page = [
    'title'       => 'Practice Areas',
    'description' => 'Practice areas of Adv. Jwalin J. Desai: land and real estate, intellectual property, co-operative societies, banking, corporate, technology and data, litigation, regulatory, criminal defence and family law.',
    'path'        => 'practice-areas',
    'breadcrumbs' => [['label' => 'Home', 'path' => ''], ['label' => 'Practice Areas', 'path' => 'practice-areas']],
];

require APP_ROOT . '/includes/header.php';

page_hero([
    'eyebrow' => 'Practice Areas',
    'title'   => 'Ten areas of practice.',
    'intro'   => 'Corporate, commercial, regulatory, technological and individual legal matters — each approached with attention to the applicable law and to its practical consequences.',
    'image'   => 'practice-areas/corporate-commercial-advisory',
    'crumbs'  => [['label' => 'Home', 'url' => url()], ['label' => 'Practice Areas']],
]);
?>

<section class="section section--ivory" aria-label="All practice areas">
    <div class="container">
        <div class="practice-grid" data-stagger>
            <?php foreach ($areas as $i => $a): ?>
                <article class="practice-tile">
                    <div class="practice-tile__top">
                        <span class="practice-tile__num"><?= idx($i + 1) ?></span>
                        <span class="practice-tile__icon" aria-hidden="true"><?= icon($a['icon'], 'icon icon--lg', 1.1) ?></span>
                    </div>
                    <h2><?= e($a['title']) ?></h2>
                    <p><?= e($a['summary']) ?></p>
                    <ul role="list" aria-label="Selected services">
                        <?php foreach (array_slice($a['scope'], 0, 3) as $s): ?><li><?= e($s) ?></li><?php endforeach; ?>
                    </ul>
                    <span class="link-arrow" aria-hidden="true">View practice area <?= icon('arrow-right', 'icon icon--sm') ?></span>
                    <a class="practice-tile__cover" href="<?= e(url('practice-areas/' . $a['slug'])) ?>"><span class="sr-only">View <?= e($a['title']) ?></span></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cta-band" aria-labelledby="cta-title">
    <div class="container cta-band__inner">
        <div>
            <h2 id="cta-title">Sector-specific perspective.</h2>
            <p>Sports, renewable energy and financial technology raise particular legal and regulatory considerations.</p>
        </div>
        <a class="btn btn--primary" href="<?= e(url('sector-expertise')) ?>">Sector Expertise <?= icon('arrow-right', 'icon icon--sm') ?></a>
    </div>
</section>

<?php require APP_ROOT . '/includes/footer.php'; ?>
