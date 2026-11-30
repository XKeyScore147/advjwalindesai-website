<?php
/**
 * Reusable sector detail template.
 * URL: /sector-expertise/{slug}  (rewritten to sector.php?slug={slug})
 * Content: /data/sectors.php
 */
define('APP_ROOT', __DIR__);
require APP_ROOT . '/includes/functions.php';

$slug   = preg_replace('/[^a-z0-9-]/', '', strtolower((string) ($_GET['slug'] ?? '')));
$sector = $slug !== '' ? sector($slug) : null;
if (!$sector) {
    render_404();
}

$sectors = data('sectors');
$index   = array_search($slug, array_column($sectors, 'slug'), true);
$areas   = array_values(array_filter(array_map('practice_area', $sector['practice_areas'])));
$others  = array_values(array_filter($sectors, fn($s) => $s['slug'] !== $slug));

$page = [
    'title'       => $sector['title'],
    'description' => $sector['summary'] . ' Sector focus of Adv. Jwalin J. Desai, Ahmedabad.',
    'path'        => 'sector-expertise/' . $slug,
    'breadcrumbs' => [
        ['label' => 'Home', 'path' => ''],
        ['label' => 'Sector Expertise', 'path' => 'sector-expertise'],
        ['label' => $sector['title'], 'path' => 'sector-expertise/' . $slug],
    ],
];

require APP_ROOT . '/includes/header.php';

page_hero([
    'eyebrow' => 'Sector Expertise',
    'index'   => idx($index + 1),
    'title'   => $sector['title'],
    'intro'   => $sector['tagline'],
    'image'   => 'sectors/' . $slug,
    'crumbs'  => [
        ['label' => 'Home', 'url' => url()],
        ['label' => 'Sector Expertise', 'url' => url('sector-expertise')],
        ['label' => $sector['short']],
    ],
]);
?>

<section class="section section--white">
    <div class="container">
        <div class="detail">
            <aside class="sidebar" aria-label="Sectors">
                <div class="sidebar__nav">
                    <p class="sidebar__title">Sectors</p>
                    <ul class="sidebar__list" role="list">
                        <?php foreach ($sectors as $i => $s): ?>
                            <li><a href="<?= e(url('sector-expertise/' . $s['slug'])) ?>"<?= $s['slug'] === $slug ? ' aria-current="page"' : '' ?>><span><?= idx($i + 1) ?></span><?= e($s['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="sidebar__title" style="margin-top: var(--space-xl)">Relevant Practice Areas</p>
                    <ul class="sidebar__list" role="list">
                        <?php foreach ($areas as $a): ?>
                            <li><a href="<?= e(url('practice-areas/' . $a['slug'])) ?>"><?= e($a['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="jump-nav">
                    <label class="sidebar__title" for="jump-sector" style="display:block">Browse sectors</label>
                    <select id="jump-sector" class="select" data-jump>
                        <?php foreach ($sectors as $i => $s): ?>
                            <option value="<?= e(url('sector-expertise/' . $s['slug'])) ?>"<?= $s['slug'] === $slug ? ' selected' : '' ?>><?= idx($i + 1) ?> — <?= e($s['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </aside>

            <article class="detail__main">
                <div class="detail__block detail__intro" data-reveal>
                    <h2 class="sr-only">Sector overview</h2>
                    <?php foreach ($sector['overview'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
                </div>

                <figure class="detail__figure" data-image-reveal>
                    <?= picture('sectors/' . $slug, [640, 1280, 1600], ['alt' => $sector['image_alt'], 'sizes' => '(max-width: 1023px) 100vw, 60vw', 'width' => 1600, 'height' => 1100]) ?>
                </figure>

                <div class="detail__block">
                    <p class="eyebrow" data-reveal>Areas of Focus</p>
                    <h2 style="margin-top: var(--space-sm)" data-split>Matters within this sector.</h2>
                    <ul class="ruled-list ruled-list--grid" role="list" style="margin-top: var(--space-lg)" data-stagger>
                        <?php foreach ($sector['focus'] as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
                    </ul>
                </div>

                <div class="detail__block">
                    <p class="eyebrow" data-reveal>Legal &amp; Regulatory Considerations</p>
                    <h2 style="margin-top: var(--space-sm)" data-split>The regulatory landscape.</h2>
                    <div class="considerations" style="margin-top: var(--space-lg)" data-stagger>
                        <?php foreach ($sector['considerations'] as $c): ?>
                            <div class="consideration">
                                <h3><?= e($c['title']) ?></h3>
                                <p><?= e($c['text']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="legal-note" style="margin-top: var(--space-lg)" data-reveal>This overview is provided for general information only and does not constitute legal advice. Laws and regulations in this sector change frequently; the position applicable to a particular matter should be assessed on its facts.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section section--ivory section--tight" aria-labelledby="related-title">
    <div class="container">
        <div class="section-head" style="margin-bottom: var(--space-xl)">
            <div>
                <p class="eyebrow" data-reveal>Relevant Areas of Practice</p>
                <h2 id="related-title" data-split style="margin-top: var(--space-sm); font-size: var(--fs-h3)">Practice areas engaged by this sector.</h2>
            </div>
        </div>
        <div class="related-grid" data-stagger>
            <?php foreach (array_slice($areas, 0, 3) as $r): ?>
                <a class="related-card" href="<?= e(url('practice-areas/' . $r['slug'])) ?>">
                    <?= icon($r['icon'], 'icon icon--lg', 1.1) ?>
                    <h3><?= e($r['title']) ?></h3>
                    <p><?= e($r['summary']) ?></p>
                    <span class="link-arrow" aria-hidden="true">View <?= icon('arrow-right', 'icon icon--sm') ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--dark section--tight" aria-labelledby="other-title">
    <div class="container container--wide">
        <h2 id="other-title" class="sr-only">Other sectors</h2>
        <div class="sector-panels sector-panels--two" data-stagger>
            <?php foreach ($others as $s): ?>
                <article class="sector-panel sector-panel--compact">
                    <div class="sector-panel__media" aria-hidden="true">
                        <?= picture('sectors/' . $s['slug'], [640, 1280], ['alt' => '', 'sizes' => '(max-width: 1023px) 100vw, 50vw', 'width' => 1280, 'height' => 880]) ?>
                    </div>
                    <span class="sector-panel__icon" aria-hidden="true"><?= icon($s['icon'], 'icon', 1.25) ?></span>
                    <p class="eyebrow eyebrow--light">Other sector</p>
                    <h3 style="margin-top: var(--space-sm)"><?= e($s['title']) ?></h3>
                    <p class="sector-panel__tagline"><?= e($s['tagline']) ?></p>
                    <span class="link-arrow link-arrow--light" aria-hidden="true">Explore <?= icon('arrow-right', 'icon icon--sm') ?></span>
                    <a class="sector-panel__cover" href="<?= e(url('sector-expertise/' . $s['slug'])) ?>"><span class="sr-only">Explore <?= e($s['title']) ?></span></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require APP_ROOT . '/includes/footer.php'; ?>
