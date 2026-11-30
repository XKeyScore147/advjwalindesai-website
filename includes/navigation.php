<?php
/**
 * Primary navigation with accessible dropdowns.
 * On desktop the dropdowns open on hover/focus; the chevron buttons toggle
 * them for keyboard and touch users. On mobile they become accordions inside
 * the off-canvas menu.
 */

defined('APP_ROOT') || exit('No direct access.');

$navAreas   = data('practice-areas');
$navSectors = data('sectors');
$navInfo = data('office-information');
$navAria    = fn(string $section) => is_active($section) ? ' aria-current="page"' : '';
$navCls     = fn(string $section) => is_active($section) ? ' is-active' : '';
?>
<nav class="nav" id="primary-nav" aria-label="Primary" data-nav>
    <ul class="nav__list" role="list">
        <li class="nav__item<?= $navCls('') ?>"><a class="nav__link" href="<?= e(url()) ?>"<?= $navAria('') ?>>Home</a></li>
        <li class="nav__item<?= $navCls('about') ?>"><a class="nav__link" href="<?= e(url('about')) ?>"<?= $navAria('about') ?>>About</a></li>

        <li class="nav__item nav__item--has-dropdown nav__item--mega<?= $navCls('practice-areas') ?>" data-dropdown>
            <a class="nav__link" href="<?= e(url('practice-areas')) ?>"<?= is_active('practice-areas') && current_path() === 'practice-areas' ? ' aria-current="page"' : '' ?>>Practice Areas</a>
            <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="dd-practice" data-dropdown-toggle>
                <span class="sr-only">Show practice areas</span><?= icon('chevron-down', 'icon icon--xs') ?>
            </button>
            <div class="dropdown dropdown--mega" id="dd-practice">
                <div class="dropdown__inner">
                    <div class="dropdown__intro">
                        <p class="dropdown__label">Practice Areas</p>
                        <p class="dropdown__text">Ten areas of practice spanning corporate, commercial, regulatory, technology and individual legal matters.</p>
                        <a class="link-arrow" href="<?= e(url('practice-areas')) ?>">View all <?= icon('arrow-right', 'icon icon--sm') ?></a>
                    </div>
                    <ul class="dropdown__list dropdown__list--cols" role="list">
                        <?php foreach ($navAreas as $i => $a): ?>
                            <li><a href="<?= e(url('practice-areas/' . $a['slug'])) ?>"<?= current_path() === 'practice-areas/' . $a['slug'] ? ' aria-current="page"' : '' ?>><span class="dropdown__num"><?= idx($i + 1) ?></span><?= e($a['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </li>

        <li class="nav__item nav__item--has-dropdown<?= $navCls('sector-expertise') ?>" data-dropdown>
            <a class="nav__link" href="<?= e(url('sector-expertise')) ?>"<?= current_path() === 'sector-expertise' ? ' aria-current="page"' : '' ?>>Sector Expertise</a>
            <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="dd-sectors" data-dropdown-toggle>
                <span class="sr-only">Show sectors</span><?= icon('chevron-down', 'icon icon--xs') ?>
            </button>
            <div class="dropdown" id="dd-sectors">
                <div class="dropdown__inner">
                    <ul class="dropdown__list" role="list">
                        <?php foreach ($navSectors as $s): ?>
                            <li><a href="<?= e(url('sector-expertise/' . $s['slug'])) ?>"<?= current_path() === 'sector-expertise/' . $s['slug'] ? ' aria-current="page"' : '' ?>><?= icon($s['icon'], 'icon icon--sm') ?><?= e($s['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </li>

        <li class="nav__item<?= $navCls('contact') ?>"><a class="nav__link" href="<?= e(url('contact')) ?>"<?= $navAria('contact') ?>>Contact</a></li>
    </ul>

    <div class="nav__mobile-meta">
        <?php if (!empty($navInfo['phones'][0])): ?>
            <a href="<?= e(tel_href($navInfo['phones'][0]['number'])) ?>"><?= icon('phone', 'icon icon--sm') ?><?= e($navInfo['phones'][0]['display']) ?></a>
        <?php endif; ?>
        <?php if (!empty($navInfo['emails'][0])): ?>
            <a href="mailto:<?= email_html($navInfo['emails'][0]['address']) ?>"><?= icon('mail', 'icon icon--sm') ?><?= email_html($navInfo['emails'][0]['address']) ?></a>
        <?php endif; ?>
    </div>
</nav>
