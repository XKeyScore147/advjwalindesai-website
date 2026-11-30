<?php
define('APP_ROOT', __DIR__);
require APP_ROOT . '/includes/functions.php';

$areas   = data('practice-areas');
$sectors = data('sectors');
$info    = data('office-information');
$office  = $info['offices'][0] ?? null;

$heroWidths = [640, 1280, 1920];
$heroSrcset = implode(', ', array_map(fn($w) => url("assets/images/hero/colonnade-{$w}.webp") . " {$w}w", $heroWidths));

$page = [
    'path'          => '',
    'body_class'    => 'page--home',
    'preload_image' => ['src' => url('assets/images/hero/colonnade-1280.webp'), 'srcset' => $heroSrcset],
];

require APP_ROOT . '/includes/header.php';
?>

<!-- ============================ HERO ============================ -->
<section class="hero" data-header-theme="dark" aria-labelledby="hero-title">
    <div class="hero__media" aria-hidden="true">
        <?= picture('hero/colonnade', $heroWidths, ['alt' => '', 'lazy' => false, 'sizes' => '100vw', 'width' => 1920, 'height' => 1200]) ?>
    </div>
    <span class="hero__frame" aria-hidden="true"></span>

    <div class="container container--wide hero__inner">
        <div class="hero__content">
            <p class="eyebrow eyebrow--light" data-hero><?= e(config('advocate.designation')) ?> &middot; Ahmedabad</p>
            <h1 class="hero__title" id="hero-title">
                <span class="line"><span>Law.</span></span>
                <span class="line"><span>Business.</span></span>
                <span class="line"><span><em>Perspectives.</em></span></span>
            </h1>
            <p class="hero__text">A multidisciplinary legal practice encompassing corporate, commercial, regulatory, technological and individual legal matters.</p>
            <div class="hero__actions" data-hero>
                <a class="btn btn--primary" href="<?= e(url('practice-areas')) ?>">Explore Practice Areas <?= icon('arrow-right', 'icon icon--sm') ?></a>
                <a class="link-arrow link-arrow--light" href="<?= e(url('about')) ?>">About the Practice <?= icon('arrow-right', 'icon icon--sm') ?></a>
            </div>
        </div>

        <div class="hero__aside" data-hero>
            <ul class="hero__disciplines" role="list" aria-label="Areas of law">
                <li>Corporate</li>
                <li>Commercial</li>
                <li>Regulatory</li>
                <li>Technology</li>
                <li>Individual</li>
            </ul>
            <a class="scroll-cue" href="#practice">
                Scroll
                <span class="scroll-cue__line" aria-hidden="true"></span>
            </a>
        </div>
    </div>
</section>

<!-- ============================ ABOUT THE PRACTICE ============================ -->
<section class="section section--ivory" id="practice" aria-labelledby="about-title">
    <div class="container">
        <div class="split">
            <div class="split__media">
                <div class="media-frame">
                    <div class="media-frame__img" data-image-reveal>
                        <?= picture('hero/arcade', [600, 900, 1200], ['alt' => 'Architectural study of receding stone arches', 'sizes' => '(max-width: 1023px) 90vw, 40vw', 'width' => 1200, 'height' => 1500]) ?>
                    </div>
                    <p class="media-frame__caption">Ahmedabad &middot; Gujarat</p>
                </div>
            </div>
            <div class="split__body">
                <p class="eyebrow" data-reveal><span class="eyebrow__num">01</span>The Practice</p>
                <h2 id="about-title" data-split>A practice built around law, business and the questions in between.</h2>
                <div class="prose" data-reveal>
                    <p>Adv. Jwalin J. Desai leads a full-service legal and advisory practice that serves the evolving needs of businesses, entrepreneurs, institutions and individuals.</p>
                    <p>The practice brings together ten areas of law with focused sector knowledge, so that advice is grounded in the legal framework and attentive to the commercial context in which it will be applied.</p>
                </div>
                <ul class="pillars" role="list" data-stagger>
                    <li class="pillars__item">
                        <p class="pillars__title">Preventive Legal Structuring</p>
                        <p class="pillars__text">Identifying legal risks early in transactions and arrangements.</p>
                    </li>
                    <li class="pillars__item">
                        <p class="pillars__title">Risk Mitigation &amp; Dispute Management</p>
                        <p class="pillars__text">Considered handling of conflicts at every stage.</p>
                    </li>
                    <li class="pillars__item">
                        <p class="pillars__title">Regulatory Compliance</p>
                        <p class="pillars__text">Guidance through approvals, licensing and ongoing obligations.</p>
                    </li>
                    <li class="pillars__item">
                        <p class="pillars__title">IP Commercialisation &amp; Asset Protection</p>
                        <p class="pillars__text">Protecting intellectual assets and putting them to commercial use.</p>
                    </li>
                </ul>
                <p style="margin-top: var(--space-xl)" data-reveal><a class="link-arrow" href="<?= e(url('about')) ?>">More about the practice <?= icon('arrow-right', 'icon icon--sm') ?></a></p>
            </div>
        </div>
    </div>
</section>

<!-- ============================ PRACTICE AREAS ============================ -->
<section class="section section--white" id="practice-areas" aria-labelledby="areas-title">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow" data-reveal><span class="eyebrow__num">02</span>Practice Areas</p>
                <h2 id="areas-title" data-split style="margin-top: var(--space-md)">Ten areas of practice, one integrated perspective.</h2>
            </div>
            <p class="section-head__lead" data-reveal>From land and co-operative societies to technology, finance and disputes, each area is approached with attention to the applicable law and to its practical consequences.</p>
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

<!-- ============================ SECTOR EXPERTISE ============================ -->
<section class="section section--dark" id="sectors" aria-labelledby="sectors-title">
    <div class="container container--wide">
        <div class="section-head">
            <div>
                <p class="eyebrow" data-reveal><span class="eyebrow__num">03</span>Sector Expertise</p>
                <h2 id="sectors-title" data-split style="margin-top: var(--space-md)">Industry context, applied to legal questions.</h2>
            </div>
            <p class="section-head__lead" data-reveal>Sector-specific regulation shapes how legal issues arise and are resolved. The practice gives particular attention to three sectors.</p>
        </div>

        <div class="sector-panels" data-stagger>
            <?php foreach ($sectors as $i => $s): ?>
                <article class="sector-panel">
                    <div class="sector-panel__media" aria-hidden="true">
                        <?= picture('sectors/' . $s['slug'], [640, 1280], ['alt' => '', 'sizes' => '(max-width: 1023px) 100vw, 33vw', 'width' => 1280, 'height' => 880]) ?>
                    </div>
                    <span class="sector-panel__num" aria-hidden="true"><?= idx($i + 1) ?></span>
                    <span class="sector-panel__icon" aria-hidden="true"><?= icon($s['icon'], 'icon', 1.25) ?></span>
                    <h3><?= e($s['short']) ?></h3>
                    <p class="sector-panel__tagline"><?= e($s['tagline']) ?></p>
                    <p class="sector-panel__text"><?= e($s['summary']) ?></p>
                    <div class="sector-panel__focus">
                        <ul role="list">
                            <?php foreach (array_slice($s['focus'], 0, 4) as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                    <span class="link-arrow link-arrow--light" aria-hidden="true">Explore sector <?= icon('arrow-right', 'icon icon--sm') ?></span>
                    <a class="sector-panel__cover" href="<?= e(url('sector-expertise/' . $s['slug'])) ?>"><span class="sr-only">Explore <?= e($s['title']) ?></span></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================ PROFESSIONAL PROFILE ============================ -->
<section class="section section--ivory" id="profile" aria-labelledby="profile-title">
    <div class="container">
        <div class="profile">
            <div class="media-frame media-frame--left">
                <?php if (config('advocate.portrait')): ?>
                    <div class="media-frame__img" data-image-reveal>
                        <img src="<?= e(url('assets/images/' . config('advocate.portrait'))) ?>" alt="Portrait of <?= e(config('advocate.display')) ?>" width="1200" height="1500" loading="lazy">
                    </div>
                <?php else: ?>
                    <div class="monogram" data-image-reveal>
                        <?= picture('profiles/steps', [600, 900, 1200], ['alt' => '', 'sizes' => '(max-width: 1023px) 90vw, 38vw', 'width' => 1200, 'height' => 1500]) ?>
                        <p class="monogram__letters" aria-hidden="true">J<span>J</span>D</p>
                        <p class="monogram__name"><?= e(config('advocate.display')) ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <div>
                <p class="eyebrow" data-reveal><span class="eyebrow__num">04</span>Professional Profile</p>
                <h2 class="profile__name" id="profile-title" data-split><?= e(config('advocate.display')) ?></h2>
                <p class="profile__role" data-reveal><?= e(config('advocate.designation')) ?></p>
                <div class="prose profile__body" data-reveal>
                    <p>Adv. Jwalin J. Desai practises from chambers in Navrangpura, Ahmedabad, as an advocate and legal advisor to businesses, entrepreneurs, institutions and individuals.</p>
                    <p>The practice combines advisory and documentation work with representation in disputes, and is oriented towards understanding each matter in its legal, regulatory and commercial setting.</p>
                </div>
                <dl class="profile__meta" data-reveal>
                    <dt>Practice</dt>
                    <dd>Corporate, commercial, regulatory, technology and individual legal matters</dd>
                    <dt>Sectors</dt>
                    <dd><?= e(implode(' · ', array_column($sectors, 'short'))) ?></dd>
                    <dt>Chambers</dt>
                    <dd>Ahmedabad, Gujarat</dd>
                    <?php if (config('advocate.qualifications')): ?>
                        <dt>Qualifications</dt>
                        <dd><?= e(implode('; ', config('advocate.qualifications'))) ?></dd>
                    <?php endif; ?>
                </dl>
                <blockquote class="quote" data-reveal>
                    <p>Sound legal advice anticipates problems as well as it resolves them — and is given with clarity, discretion and care.</p>
                </blockquote>
                <p style="margin-top: var(--space-xl)" data-reveal><a class="link-arrow" href="<?= e(url('about')) ?>">Read the full profile <?= icon('arrow-right', 'icon icon--sm') ?></a></p>
            </div>
        </div>
    </div>
</section>

<!-- ============================ PROFESSIONAL APPROACH ============================ -->
<section class="section section--white" id="approach" aria-labelledby="approach-title">
    <div class="container">
        <div class="approach">
            <div class="approach__head">
                <p class="eyebrow" data-reveal><span class="eyebrow__num">05</span>Approach</p>
                <h2 id="approach-title" data-split style="margin-top: var(--space-md)">How the practice works.</h2>
                <p data-reveal>Every matter is different. These principles describe the way in which each is approached.</p>
            </div>
            <ol class="principles" role="list" data-stagger>
                <li class="principle">
                    <span class="principle__num">i.</span>
                    <div>
                        <h3 class="principle__title">Legal and regulatory understanding</h3>
                        <p class="principle__text">Advice begins with a careful reading of the statutes, rules, regulatory directions and judicial decisions that apply to the matter.</p>
                    </div>
                </li>
                <li class="principle">
                    <span class="principle__num">ii.</span>
                    <div>
                        <h3 class="principle__title">A multidisciplinary practice</h3>
                        <p class="principle__text">Many matters cut across disciplines — property and finance, technology and data, corporate and regulatory. Working across practice areas allows these connections to be addressed together.</p>
                    </div>
                </li>
                <li class="principle">
                    <span class="principle__num">iii.</span>
                    <div>
                        <h3 class="principle__title">Commercial awareness</h3>
                        <p class="principle__text">Legal options are considered alongside their practical, commercial and personal implications, so that advice can be acted upon.</p>
                    </div>
                </li>
                <li class="principle">
                    <span class="principle__num">iv.</span>
                    <div>
                        <h3 class="principle__title">Confidentiality</h3>
                        <p class="principle__text">Information shared in the course of a professional engagement is treated with strict confidence, consistent with an advocate’s professional obligations.</p>
                    </div>
                </li>
                <li class="principle">
                    <span class="principle__num">v.</span>
                    <div>
                        <h3 class="principle__title">Professional responsibility</h3>
                        <p class="principle__text">The practice is conducted in accordance with the Advocates Act, 1961 and the Bar Council of India Rules, including the duties owed to clients, to the court and to the profession.</p>
                    </div>
                </li>
            </ol>
        </div>
    </div>
</section>

<!-- ============================ OFFICE ============================ -->
<?php if ($office): ?>
<section class="section section--dark" id="office" aria-labelledby="office-title">
    <div class="container">
        <div class="office">
            <div>
                <p class="eyebrow" data-reveal><span class="eyebrow__num">06</span>Office</p>
                <h2 id="office-title" class="sr-only">Office information</h2>
                <address class="office__address" data-reveal>
                    <?= e($office['address_lines'][0]) ?>,<br>
                    <?= e($office['address_lines'][1]) ?>, <?= e($office['address_lines'][2]) ?>,<br>
                    <?= e($office['address_lines'][3]) ?>
                </address>
                <p style="margin-top: var(--space-xl)" data-reveal>
                    <a class="btn btn--ghost-light" href="<?= e(directions_url($office)) ?>" target="_blank" rel="noopener"><?= icon('map-pin', 'icon icon--sm') ?> Get Directions<span class="sr-only"> (opens Google Maps in a new tab)</span></a>
                </p>
            </div>
            <ul class="detail-rows office__details" role="list" data-stagger>
                <li class="detail-row">
                    <?= icon('map-pin', 'icon icon--sm') ?>
                    <span class="detail-row__label">Location</span>
                    <span class="detail-row__value"><?= e($office['name']) ?>, <?= e($office['region']) ?></span>
                </li>
                <?php foreach ($info['phones'] as $p): ?>
                    <li class="detail-row">
                        <?= icon('phone', 'icon icon--sm') ?>
                        <span class="detail-row__label"><?= e($p['label']) ?></span>
                        <span class="detail-row__value"><a href="<?= e(tel_href($p['number'])) ?>"><?= e($p['display']) ?></a></span>
                    </li>
                <?php endforeach; ?>
                <?php foreach ($info['emails'] as $m): ?>
                    <li class="detail-row">
                        <?= icon('mail', 'icon icon--sm') ?>
                        <span class="detail-row__label">Email</span>
                        <span class="detail-row__value"><a href="mailto:<?= email_html($m['address']) ?>"><?= email_html($m['address']) ?></a></span>
                    </li>
                <?php endforeach; ?>
                <?php if (!empty($office['hours'])): ?>
                    <li class="detail-row">
                        <?= icon('clock', 'icon icon--sm') ?>
                        <span class="detail-row__label">Hours</span>
                        <span class="detail-row__value"><?php foreach ($office['hours'] as $h): ?><?= e($h[0]) ?> <small><?= e($h[1]) ?></small><?php endforeach; ?></span>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>
