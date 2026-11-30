<?php
define('APP_ROOT', __DIR__);
require APP_ROOT . '/includes/functions.php';

$info = data('office-information');

$page = [
    'title'       => 'Contact',
    'description' => 'Office address, telephone and email for Adv. Jwalin J. Desai — 5/C, Vardan Exclusive, near Lakhudi Circle, Navrangpura, Ahmedabad 380009, Gujarat.',
    'path'        => 'contact',
    'breadcrumbs' => [['label' => 'Home', 'path' => ''], ['label' => 'Contact', 'path' => 'contact']],
];

require APP_ROOT . '/includes/header.php';

page_hero([
    'eyebrow' => 'Contact',
    'title'   => 'Office & contact information.',
    'intro'   => 'Chambers of Adv. Jwalin J. Desai in Navrangpura, Ahmedabad.',
    'crumbs'  => [['label' => 'Home', 'url' => url()], ['label' => 'Contact']],
]);
?>

<section class="section section--ivory">
    <div class="container">
        <?php foreach ($info['offices'] as $office): ?>
        <div class="contact-grid">
            <div>
                <p class="eyebrow" data-reveal><?= e($office['label']) ?> &middot; <?= e($office['name']) ?></p>
                <h2 class="office__address" data-reveal>
                    <?= e($office['address_lines'][0]) ?>,<br>
                    <?= e($office['address_lines'][1]) ?>, <?= e($office['address_lines'][2]) ?>,<br>
                    <?= e($office['address_lines'][3]) ?>
                </h2>

                <ul class="detail-rows" role="list" style="margin-top: var(--space-xl)" data-stagger>
                    <li class="detail-row">
                        <?= icon('map-pin', 'icon icon--sm') ?>
                        <span class="detail-row__label">Address</span>
                        <address class="detail-row__value"><?= implode('<br>', array_map('e', $office['address_lines'])) ?></address>
                    </li>
                    <?php foreach ($info['phones'] as $p): ?>
                        <li class="detail-row">
                            <?= icon('phone', 'icon icon--sm') ?>
                            <span class="detail-row__label">Telephone<br><small style="letter-spacing:0.1em"><?= e($p['label']) ?></small></span>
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
                            <span class="detail-row__label">Office Hours</span>
                            <span class="detail-row__value"><?php foreach ($office['hours'] as $h): ?><?= e($h[0]) ?> <small><?= e($h[1]) ?></small><?php endforeach; ?></span>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <aside class="contact-card" aria-label="Quick actions" data-reveal>
                <p class="eyebrow eyebrow--light">Reach the chambers</p>
                <h2 style="margin-top: var(--space-md)">Visit, call or write.</h2>
                <a class="btn btn--primary" href="<?= e(directions_url($office)) ?>" target="_blank" rel="noopener"><?= icon('map-pin', 'icon icon--sm') ?> Directions in Google Maps<span class="sr-only"> (opens in a new tab)</span></a>
                <?php if (!empty($info['phones'][0])): ?>
                    <a class="btn btn--ghost-light" href="<?= e(tel_href($info['phones'][0]['number'])) ?>"><?= icon('phone', 'icon icon--sm') ?> Call <?= e($info['phones'][0]['display']) ?></a>
                <?php endif; ?>
                <?php if (!empty($info['emails'][0])): ?>
                    <a class="btn btn--ghost-light" href="mailto:<?= email_html($info['emails'][0]['address']) ?>"><?= icon('mail', 'icon icon--sm') ?> Send an Email</a>
                <?php endif; ?>
                <p>Please do not send confidential or time-sensitive information by email before an advocate–client relationship has been established. Contacting the chambers does not by itself create such a relationship.</p>
            </aside>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require APP_ROOT . '/includes/footer.php'; ?>
