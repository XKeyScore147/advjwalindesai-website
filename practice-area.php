<?php
/**
 * Reusable practice-area detail template.
 * URL: /practice-areas/{slug}  (rewritten to practice-area.php?slug={slug})
 * Content: /data/practice-areas.php
 */
define('APP_ROOT', __DIR__);
require APP_ROOT . '/includes/functions.php';

$slug  = preg_replace('/[^a-z0-9-]/', '', strtolower((string) ($_GET['slug'] ?? '')));
$area  = $slug !== '' ? practice_area($slug) : null;
if (!$area) {
    render_404();
}

$areas   = data('practice-areas');
$index   = array_search($slug, array_column($areas, 'slug'), true);
$sectors = array_values(array_filter(data('sectors'), fn($s) => in_array($slug, $s['practice_areas'], true)));
$related = array_values(array_filter(array_map('practice_area', $area['related'])));

$page = [
    'title'       => $area['title'],
    'description' => $area['summary'] . ' Practice area of Adv. Jwalin J. Desai, Ahmedabad.',
    'path'        => 'practice-areas/' . $slug,
    'breadcrumbs' => [
        ['label' => 'Home', 'path' => ''],
        ['label' => 'Practice Areas', 'path' => 'practice-areas'],
        ['label' => $area['title'], 'path' => 'practice-areas/' . $slug],
    ],
];

require APP_ROOT . '/includes/header.php';

page_hero([
    'eyebrow' => 'Practice Area',
    'index'   => idx($index + 1),
    'title'   => $area['title'],
    'intro'   => $area['summary'],
    'image'   => 'practice-areas/' . $slug,
    'crumbs'  => [
        ['label' => 'Home', 'url' => url()],
        ['label' => 'Practice Areas', 'url' => url('practice-areas')],
        ['label' => $area['title']],
    ],
]);
?>

<section class="section section--white">
    <div class="container">
        <div class="detail">
            <aside class="sidebar" aria-label="Practice areas">
                <div class="sidebar__nav">
                    <p class="sidebar__title">Practice Areas</p>
                    <ul class="sidebar__list" role="list">
                        <?php foreach ($areas as $i => $a): ?>
                            <li><a href="<?= e(url('practice-areas/' . $a['slug'])) ?>"<?= $a['slug'] === $slug ? ' aria-current="page"' : '' ?>><span><?= idx($i + 1) ?></span><?= e($a['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="jump-nav">
                    <label class="sidebar__title" for="jump-practice" style="display:block">Browse practice areas</label>
                    <select id="jump-practice" class="select" data-jump>
                        <?php foreach ($areas as $i => $a): ?>
                            <option value="<?= e(url('practice-areas/' . $a['slug'])) ?>"<?= $a['slug'] === $slug ? ' selected' : '' ?>><?= idx($i + 1) ?> — <?= e($a['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="sidebar__box sidebar__nav">
                    <p class="sidebar__box-title">Contact details</p>
                    <p>Office address, telephone and email for the chambers in Ahmedabad.</p>
                    <a class="link-arrow link-arrow--light" href="<?= e(url('contact')) ?>">Contact <?= icon('arrow-right', 'icon icon--sm') ?></a>
                </div>
            </aside>

            <article class="detail__main">
                <div class="detail__block detail__intro" data-reveal>
                    <h2 class="sr-only">Overview</h2>
                    <?php foreach ($area['overview'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
                </div>

                <figure class="detail__figure" data-image-reveal>
                    <?= picture('practice-areas/' . $slug, [640, 1280, 1600], ['alt' => 'Architectural study accompanying ' . $area['title'], 'sizes' => '(max-width: 1023px) 100vw, 60vw', 'width' => 1600, 'height' => 1000]) ?>
                </figure>

                <div class="detail__block">
                    <p class="eyebrow" data-reveal>Scope of Practice</p>
                    <h2 style="margin-top: var(--space-sm)" data-split>Matters within this practice area.</h2>
                    <ul class="ruled-list ruled-list--grid" role="list" style="margin-top: var(--space-lg)" data-stagger>
                        <?php foreach ($area['scope'] as $s): ?><li><?= e($s) ?></li><?php endforeach; ?>
                    </ul>
                </div>

                <?php if (!empty($area['frameworks'])): ?>
                <div class="detail__block">
                    <p class="eyebrow" data-reveal>Legal Frameworks</p>
                    <h2 style="margin-top: var(--space-sm)" data-split>Principal legislation.</h2>
                    <ol class="frameworks" role="list" style="margin-top: var(--space-lg)" data-stagger>
                        <?php foreach ($area['frameworks'] as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
                    </ol>
                    <p class="legal-note" style="margin-top: var(--space-lg)" data-reveal>This list is indicative and provided for general information. The legislation applicable to a particular matter depends on its facts and may include rules, notifications and judicial decisions not listed here.</p>
                </div>
                <?php endif; ?>

                <?php if (!empty($area['industries'])): ?>
                <div class="detail__block" data-reveal>
                    <p class="eyebrow">Industries</p>
                    <ul class="tags" role="list" style="margin-top: var(--space-md)">
                        <?php foreach ($area['industries'] as $ind): ?><li><?= e($ind) ?></li><?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <?php if ($sectors): ?>
                <div class="detail__block" data-reveal>
                    <p class="eyebrow">Related Sectors</p>
                    <ul class="ruled-list" role="list" style="margin-top: var(--space-md)">
                        <?php foreach ($sectors as $s): ?>
                            <li><a class="link-arrow" style="background-image:none" href="<?= e(url('sector-expertise/' . $s['slug'])) ?>"><?= e($s['title']) ?> <?= icon('arrow-right', 'icon icon--sm') ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </article>
        </div>
    </div>
</section>

<?php if ($related): ?>
<section class="section section--ivory section--tight" aria-labelledby="related-title">
    <div class="container">
        <div class="section-head" style="margin-bottom: var(--space-xl)">
            <div>
                <p class="eyebrow" data-reveal>Related Practice Areas</p>
                <h2 id="related-title" data-split style="margin-top: var(--space-sm); font-size: var(--fs-h3)">Connected areas of law.</h2>
            </div>
        </div>
        <div class="related-grid" data-stagger>
            <?php foreach ($related as $r): ?>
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
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>
