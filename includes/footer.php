<?php
/**
 * Site footer, back-to-top control and disclaimer modal.
 */

defined('APP_ROOT') || exit('No direct access.');

$footAreas   = data('practice-areas');
$footSectors = data('sectors');
$footInfo = data('office-information');
$footOffice = $footInfo['offices'][0] ?? null;
?>
</main>

<footer class="site-footer" data-header-theme="dark">
    <div class="container container--wide">
        <div class="site-footer__top">
            <div class="site-footer__brand">
                <a class="brand brand--footer" href="<?= e(url()) ?>">
                    <span class="brand__text">
                        <span class="brand__name"><?= e(config('brand.wordmark_line1')) ?></span>
                        <span class="brand__tag"><?= e(config('brand.wordmark_line2')) ?></span>
                    </span>
                </a>
                <p class="site-footer__intro">A multidisciplinary legal practice based in Ahmedabad, Gujarat, advising on corporate, commercial, regulatory, technology and individual legal matters.</p>
            </div>

            <nav class="site-footer__col" aria-label="Footer — site">
                <p class="site-footer__heading">Navigate</p>
                <ul role="list">
                    <li><a href="<?= e(url()) ?>">Home</a></li>
                    <li><a href="<?= e(url('about')) ?>">About</a></li>
                    <li><a href="<?= e(url('practice-areas')) ?>">Practice Areas</a></li>
                    <li><a href="<?= e(url('sector-expertise')) ?>">Sector Expertise</a></li>
                    <li><a href="<?= e(url('contact')) ?>">Contact</a></li>
                </ul>
                <p class="site-footer__heading site-footer__heading--spaced">Sectors</p>
                <ul role="list">
                    <?php foreach ($footSectors as $s): ?>
                        <li><a href="<?= e(url('sector-expertise/' . $s['slug'])) ?>"><?= e($s['short']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <nav class="site-footer__col site-footer__col--wide" aria-label="Footer — practice areas">
                <p class="site-footer__heading">Practice Areas</p>
                <ul class="site-footer__cols" role="list">
                    <?php foreach ($footAreas as $a): ?>
                        <li><a href="<?= e(url('practice-areas/' . $a['slug'])) ?>"><?= e($a['title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="site-footer__col">
                <p class="site-footer__heading">Office</p>
                <?php if ($footOffice): ?>
                    <address class="site-footer__address">
                        <?php foreach ($footOffice['address_lines'] as $line): ?><?= e($line) ?><br><?php endforeach; ?>
                    </address>
                <?php endif; ?>
                <ul class="site-footer__contact" role="list">
                    <?php foreach ($footInfo['phones'] as $p): ?>
                        <li><a href="<?= e(tel_href($p['number'])) ?>"><?= icon('phone', 'icon icon--xs') ?><?= e($p['display']) ?></a></li>
                    <?php endforeach; ?>
                    <?php foreach ($footInfo['emails'] as $m): ?>
                        <li><a href="mailto:<?= email_html($m['address']) ?>"><?= icon('mail', 'icon icon--xs') ?><?= email_html($m['address']) ?></a></li>
                    <?php endforeach; ?>
                    <?php if ($footOffice): ?>
                        <li><a href="<?= e(directions_url($footOffice)) ?>" target="_blank" rel="noopener"><?= icon('map-pin', 'icon icon--xs') ?>Directions<span class="sr-only"> (opens Google Maps in a new tab)</span></a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="site-footer__notice">
            <p>The information on this website is for general information only and does not constitute legal advice or solicitation. Accessing this website does not create an advocate–client relationship. Please read the <a href="<?= e(url('disclaimer')) ?>">Website Disclaimer</a>.</p>
        </div>

        <div class="site-footer__bottom">
            <p>&copy; <span data-year><?= date('Y') ?></span> <?= e(config('advocate.display')) ?>. All rights reserved.</p>
            <ul class="site-footer__legal" role="list">
                <li><a href="<?= e(url('disclaimer')) ?>">Website Disclaimer</a></li>
                <li><a href="<?= e(url('privacy-policy')) ?>">Privacy Policy</a></li>
                <li><a href="<?= e(url('terms-of-use')) ?>">Terms of Use</a></li>
            </ul>
        </div>
    </div>
</footer>

<button class="back-to-top" type="button" data-back-to-top aria-label="Back to top" hidden>
    <?= icon('arrow-up', 'icon icon--sm') ?>
</button>

<?php if (config('disclaimer.enabled')) require APP_ROOT . '/includes/disclaimer-modal.php'; ?>
</body>
</html>
