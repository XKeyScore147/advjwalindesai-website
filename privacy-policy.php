<?php
define('APP_ROOT', __DIR__);
require APP_ROOT . '/includes/functions.php';

$info = data('office-information');
$email = $info['emails'][0]['address'] ?? '';

$page = [
    'title'       => 'Privacy Policy',
    'description' => 'Privacy policy for advjwalindesai.com — what information this informational website processes and how it is handled.',
    'path'        => 'privacy-policy',
    'breadcrumbs' => [['label' => 'Home', 'path' => ''], ['label' => 'Privacy Policy', 'path' => 'privacy-policy']],
];

require APP_ROOT . '/includes/header.php';

page_hero([
    'eyebrow' => 'Legal',
    'title'   => 'Privacy Policy',
    'crumbs'  => [['label' => 'Home', 'url' => url()], ['label' => 'Privacy Policy']],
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
                <p class="lead">This website is informational. It has no contact forms, user accounts or client portal, and does not use advertising or analytics cookies.</p>

                <h2>Information processed when you visit</h2>
                <p>As with most websites, the web server hosting this site may automatically record technical information such as your IP address, browser type, the pages requested and the date and time of access. These server logs are used only to operate, secure and maintain the website and are retained by the hosting provider in accordance with its standard practices.</p>

                <h2>Browser storage</h2>
                <p>When you acknowledge the website disclaimer, a small record of that acknowledgement (the date and the disclaimer version) is stored in your browser’s local storage so that the disclaimer is not shown again on every visit. This record stays on your device, is not transmitted to the server and can be removed at any time by clearing your browser’s site data.</p>

                <h2>Communications</h2>
                <p>If you choose to contact the chambers by telephone or email, the information you provide will be used only to respond to your communication and, where an engagement follows, for the purposes of that engagement, subject to the professional obligations of confidentiality that apply to advocates.</p>

                <h2>Third-party services</h2>
                <p>Fonts and scripts used by this website are served from the website itself. Directions links open Google Maps, which is operated by a third party under its own privacy policy. No personal information is shared with third parties for marketing purposes.</p>

                <h2>Your rights</h2>
                <p>Subject to applicable law, including the Digital Personal Data Protection Act, 2023, you may request access to, correction of or erasure of personal data that you have provided. Requests may be sent to the email address below.</p>

                <h2>Contact</h2>
                <p>For any questions about this policy, please write to <a href="mailto:<?= email_html($email) ?>"><?= email_html($email) ?></a>.</p>

                <h2>Changes to this policy</h2>
                <p>This policy may be updated from time to time. The date below indicates when it was last revised.</p>

                <p class="legal-meta" style="margin-top: var(--space-xl)">Last updated: November 2026</p>
            </div>
        </div>
    </div>
</section>

<?php require APP_ROOT . '/includes/footer.php'; ?>
