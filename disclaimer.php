<?php
define('APP_ROOT', __DIR__);
require APP_ROOT . '/includes/functions.php';

$page = [
    'title'       => 'Website Disclaimer',
    'description' => 'Website disclaimer for advjwalindesai.com in accordance with the Bar Council of India Rules — information only, no solicitation, no legal advice.',
    'path'        => 'disclaimer',
    'breadcrumbs' => [['label' => 'Home', 'path' => ''], ['label' => 'Website Disclaimer', 'path' => 'disclaimer']],
];

require APP_ROOT . '/includes/header.php';

page_hero([
    'eyebrow' => 'Legal',
    'title'   => 'Website Disclaimer',
    'crumbs'  => [['label' => 'Home', 'url' => url()], ['label' => 'Website Disclaimer']],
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
                <p class="lead">The Bar Council of India does not permit advocates to solicit work or advertise in any manner. This website has been designed only to provide general information about Adv. Jwalin J. Desai and the legal practice.</p>

                <p>By accessing this website, you acknowledge and confirm that:</p>
                <ol>
                    <li>You are seeking information relating to Adv. Jwalin J. Desai and the legal practice of your own accord, for your own information and use.</li>
                    <li>There has been no advertisement, personal communication, solicitation, invitation or inducement of any sort whatsoever from the advocate, or from anyone on the advocate’s behalf, to solicit any work through this website.</li>
                    <li>The information on this website is provided only at your specific request, and any information obtained or material downloaded from it is entirely at your own volition.</li>
                    <li>Any transmission, receipt or use of this website does not create an advocate–client relationship.</li>
                    <li>This website is not intended to be a source of advertising or solicitation, and its contents should not be construed as legal advice in any manner whatsoever.</li>
                </ol>

                <h2>No legal advice</h2>
                <p>The material on this website is general in nature and is not a substitute for legal advice on specific facts. Laws and regulations change frequently, and the information presented may not reflect the most recent legal developments. You should not act, or refrain from acting, on the basis of any content on this website without seeking appropriate professional advice.</p>

                <h2>No liability</h2>
                <p>Adv. Jwalin J. Desai is not liable for the consequences of any action taken by any person relying on material or information provided on this website. Where you require assistance, you must seek independent legal advice.</p>

                <h2>Communications</h2>
                <p>Contacting the chambers by telephone or email does not create an advocate–client relationship. Please do not send confidential information until such a relationship has been formally established.</p>

                <h2>External links</h2>
                <p>Links to external websites, such as map services, are provided for convenience only. Adv. Jwalin J. Desai does not endorse and is not responsible for the content of external websites.</p>

                <h2>Intellectual property</h2>
                <p>The content of this website is the intellectual property of Adv. Jwalin J. Desai unless stated otherwise. See the <a href="<?= e(url('terms-of-use')) ?>">Terms of Use</a>.</p>

                <p class="legal-meta" style="margin-top: var(--space-xl)">Last updated: November 2026</p>
            </div>
        </div>
    </div>
</section>

<?php require APP_ROOT . '/includes/footer.php'; ?>
