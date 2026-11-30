<?php
define('APP_ROOT', __DIR__);
require APP_ROOT . '/includes/functions.php';

$areas   = data('practice-areas');
$sectors = data('sectors');
$adv     = config('advocate');

$page = [
    'title'       => 'About',
    'description' => 'About Adv. Jwalin J. Desai, advocate and legal advisor in Ahmedabad, and the multidisciplinary legal practice — its areas of practice, sector focus and professional approach.',
    'path'        => 'about',
    'breadcrumbs' => [['label' => 'Home', 'path' => ''], ['label' => 'About', 'path' => 'about']],
];

require APP_ROOT . '/includes/header.php';

page_hero([
    'eyebrow' => 'About',
    'title'   => 'Adv. Jwalin J. Desai',
    'intro'   => 'Advocate and legal advisor, leading a multidisciplinary practice from Ahmedabad.',
    'image'   => 'hero/colonnade',
    'widths'  => [640, 1280, 1920],
    'crumbs'  => [['label' => 'Home', 'url' => url()], ['label' => 'About']],
]);
?>

<section class="section section--ivory" aria-labelledby="intro-title">
    <div class="container">
        <div class="profile">
            <div class="media-frame media-frame--left">
                <?php if (!empty($adv['portrait'])): ?>
                    <div class="media-frame__img" data-image-reveal>
                        <img src="<?= e(url('assets/images/' . $adv['portrait'])) ?>" alt="Portrait of <?= e($adv['display']) ?>" width="1200" height="1500">
                    </div>
                <?php else: ?>
                    <div class="monogram" data-image-reveal>
                        <?= picture('profiles/steps', [600, 900, 1200], ['alt' => '', 'sizes' => '(max-width: 1023px) 90vw, 38vw', 'width' => 1200, 'height' => 1500]) ?>
                        <p class="monogram__letters" aria-hidden="true">J<span>J</span>D</p>
                        <p class="monogram__name"><?= e($adv['designation']) ?></p>
                    </div>
                <?php endif; ?>
            </div>
            <div>
                <p class="eyebrow" data-reveal>Introduction</p>
                <h2 id="intro-title" data-split style="margin-top: var(--space-md)">A legal practice for a changing landscape.</h2>
                <div class="prose" style="margin-top: var(--space-lg)" data-reveal>
                    <p class="lead">Adv. Jwalin J. Desai leads a full-service legal and advisory practice built to serve businesses, entrepreneurs, institutions and individuals.</p>
                    <p>The practice brings together ten areas of law — from land, revenue and co-operative society matters to corporate and commercial advisory, banking and finance, intellectual property, technology and data protection, regulatory compliance, litigation, criminal defence and family and succession law.</p>
                    <p>Alongside these areas, the practice gives particular attention to sports, renewable energy and financial technology, where sector-specific regulation shapes how legal questions arise.</p>
                    <p>The aim throughout is advice that is legally sound, clearly expressed and grounded in the practical context of each matter — whether that involves structuring a transaction, meeting a regulatory requirement or resolving a dispute.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--white" aria-labelledby="credentials-title">
    <div class="container">
        <div class="approach">
            <div class="approach__head">
                <p class="eyebrow" data-reveal>Professional Background</p>
                <h2 id="credentials-title" data-split style="margin-top: var(--space-md)">Profile at a glance.</h2>
            </div>
            <div>
                <dl class="profile__meta" style="margin-top: 0" data-reveal>
                    <dt>Name</dt>
                    <dd><?= e($adv['display']) ?></dd>
                    <dt>Designation</dt>
                    <dd><?= e($adv['designation']) ?></dd>
                    <dt>Chambers</dt>
                    <dd>Navrangpura, Ahmedabad, Gujarat</dd>
                    <?php if (!empty($adv['qualifications'])): ?>
                        <dt>Qualifications</dt>
                        <dd><?php foreach ($adv['qualifications'] as $q): ?><?= e($q) ?><br><?php endforeach; ?></dd>
                    <?php endif; ?>
                    <?php if (!empty($adv['enrolment'])): ?>
                        <dt>Enrolment</dt>
                        <dd><?= e($adv['enrolment']) ?></dd>
                    <?php endif; ?>
                    <?php if (!empty($adv['memberships'])): ?>
                        <dt>Memberships</dt>
                        <dd><?php foreach ($adv['memberships'] as $m): ?><?= e($m) ?><br><?php endforeach; ?></dd>
                    <?php endif; ?>
                    <?php if (!empty($adv['courts'])): ?>
                        <dt>Courts &amp; Forums</dt>
                        <dd><?php foreach ($adv['courts'] as $c): ?><?= e($c) ?><br><?php endforeach; ?></dd>
                    <?php endif; ?>
                    <dt>Practice</dt>
                    <dd>Advisory, documentation and dispute resolution across corporate, commercial, regulatory, technology and individual legal matters</dd>
                    <dt>Sectors</dt>
                    <dd><?= e(implode(' · ', array_column($sectors, 'title'))) ?></dd>
                </dl>
            </div>
        </div>
    </div>
</section>

<section class="section section--ivory" aria-labelledby="areas-title">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow" data-reveal>Areas of Practice</p>
                <h2 id="areas-title" data-split style="margin-top: var(--space-md)">Ten areas of practice.</h2>
            </div>
            <p class="section-head__lead" data-reveal>Each area is described in detail on its own page, including the scope of practice and the principal legal frameworks involved.</p>
        </div>
        <ol class="practice-index" role="list" data-stagger>
            <?php foreach ($areas as $i => $a): ?>
                <li>
                    <a class="practice-row" href="<?= e(url('practice-areas/' . $a['slug'])) ?>">
                        <span class="practice-row__num"><?= idx($i + 1) ?></span>
                        <span class="practice-row__icon"><?= icon($a['icon'], 'icon', 1.25) ?></span>
                        <h3 class="practice-row__title"><?= e($a['title']) ?></h3>
                        <span class="practice-row__text"><?= e($a['summary']) ?></span>
                        <span class="practice-row__arrow" aria-hidden="true"><?= icon('arrow-right', 'icon icon--sm') ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="section section--white" aria-labelledby="philosophy-title">
    <div class="container">
        <div class="split split--reverse">
            <div class="split__media">
                <div class="media-frame">
                    <div class="media-frame__img" data-image-reveal>
                        <?= picture('hero/arcade', [600, 900, 1200], ['alt' => 'Architectural study of receding stone arches', 'sizes' => '(max-width: 1023px) 90vw, 40vw', 'width' => 1200, 'height' => 1500]) ?>
                    </div>
                </div>
            </div>
            <div>
                <p class="eyebrow" data-reveal>Professional Philosophy</p>
                <h2 id="philosophy-title" data-split style="margin-top: var(--space-md)">Clarity, discretion and care.</h2>
                <div class="prose" style="margin-top: var(--space-lg)" data-reveal>
                    <p>Legal questions rarely arise in isolation. A property transaction may raise financing and revenue issues; a technology product may raise questions of data protection, intellectual property and consumer law. The practice is organised to address such connections together.</p>
                    <p>Preventive structuring is preferred wherever possible — careful documentation and early identification of risk often avoid disputes altogether. Where disputes do arise, they are approached with a clear assessment of the record, the forum and the available options.</p>
                    <p>Every engagement is conducted in accordance with the Advocates Act, 1961 and the Bar Council of India Rules, with strict regard for confidentiality and for the duties owed to clients, to the court and to the profession.</p>
                </div>
                <blockquote class="quote" data-reveal>
                    <p>Sound legal advice anticipates problems as well as it resolves them.</p>
                </blockquote>
            </div>
        </div>
    </div>
</section>

<section class="cta-band" aria-labelledby="cta-title">
    <div class="container cta-band__inner">
        <div>
            <h2 id="cta-title">Office information and contact details.</h2>
            <p>Address, telephone and email details for the chambers in Ahmedabad.</p>
        </div>
        <a class="btn btn--primary" href="<?= e(url('contact')) ?>">Contact Details <?= icon('arrow-right', 'icon icon--sm') ?></a>
    </div>
</section>

<?php require APP_ROOT . '/includes/footer.php'; ?>
