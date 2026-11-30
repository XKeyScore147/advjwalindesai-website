<?php
define('APP_ROOT', __DIR__);
require APP_ROOT . '/includes/functions.php';

$page = [
    'title'       => 'Terms of Use',
    'description' => 'Terms governing the use of advjwalindesai.com, the informational website of Adv. Jwalin J. Desai.',
    'path'        => 'terms-of-use',
    'breadcrumbs' => [['label' => 'Home', 'path' => ''], ['label' => 'Terms of Use', 'path' => 'terms-of-use']],
];

require APP_ROOT . '/includes/header.php';

page_hero([
    'eyebrow' => 'Legal',
    'title'   => 'Terms of Use',
    'crumbs'  => [['label' => 'Home', 'url' => url()], ['label' => 'Terms of Use']],
]);
$legalLinks = [['disclaimer', 'Website Disclaimer'], ['privacy-policy', 'Privacy Policy'], ['terms-of-use', 'Terms of Use']];
?>

<section class="section section--white">
    <div class="container">
        <div class="legal-layout">
            <aside class="sidebar" aria-label="Legal pages">
                <p class="sidebar__title">Legal</p>
                <ul class="sidebar__list" role="list">
                    <?php foreach ($legalLinks as $l): ?>
                        <li><a href="<?= e(url($l[0])) ?>"<?= current_path() === $l[0] ? ' aria-current="page"' : '' ?>><?= e($l[1]) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </aside>

            <div class="prose" data-reveal>
                <p class="lead">By accessing or using this website, you agree to these Terms of Use. If you do not agree, please do not use the website.</p>

                <h2>1. Purpose of the website</h2>
                <p>This website provides general information about Adv. Jwalin J. Desai and the legal practice. It is not intended to advertise or solicit work, and its use is subject to the <a href="<?= e(url('disclaimer')) ?>">Website Disclaimer</a>.</p>

                <h2>2. No legal advice or relationship</h2>
                <p>Nothing on this website constitutes legal advice. Use of the website, or any communication through it, does not create an advocate–client relationship.</p>

                <h2>3. Intellectual property</h2>
                <p>Unless otherwise stated, the text, design, graphics and imagery on this website are the intellectual property of Adv. Jwalin J. Desai. You may view and print pages for personal, non-commercial reference. Any other reproduction, distribution or modification requires prior written permission. Fonts and software components are used under their respective open-source licences.</p>

                <h2>4. Accuracy of information</h2>
                <p>Reasonable care is taken to keep the information on this website accurate. However, no representation or warranty is made as to its completeness, accuracy or currency, and the content may be changed at any time without notice.</p>

                <h2>5. Limitation of liability</h2>
                <p>To the fullest extent permitted by law, Adv. Jwalin J. Desai shall not be liable for any loss or damage arising from the use of, or reliance on, this website or its content, or from any interruption or unavailability of the website.</p>

                <h2>6. External links</h2>
                <p>Links to third-party websites are provided for convenience. Their content and practices are the responsibility of their operators.</p>

                <h2>7. Acceptable use</h2>
                <p>You agree not to use this website in any manner that is unlawful, that could damage or impair the website, or that interferes with any other person’s use of it.</p>

                <h2>8. Governing law and jurisdiction</h2>
                <p>These Terms are governed by the laws of India. The courts at Ahmedabad, Gujarat shall have exclusive jurisdiction over any matter arising from them.</p>

                <p class="legal-meta" style="margin-top: var(--space-xl)">Last updated: November 2026</p>
            </div>
        </div>
    </div>
</section>

<?php require APP_ROOT . '/includes/footer.php'; ?>
