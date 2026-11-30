<?php
/**
 * <head> metadata: title, description, canonical, Open Graph, Twitter and
 * JSON-LD structured data. Expects $page (array) from the calling page.
 */

defined('APP_ROOT') || exit('No direct access.');

$page        = $page ?? [];
$seo_siteName    = config('site_name');
$seo_title       = !empty($page['title']) ? $page['title'] . ' | Adv. ' . $seo_siteName : config('default_title');
$seo_description = $page['description'] ?? config('default_description');
$seo_path        = $page['path'] ?? current_path();
$seo_canonical   = absolute_url($seo_path === '' ? '' : $seo_path);
$seo_ogImage     = absolute_url($page['og_image'] ?? config('og_image'));
$seo_noindex     = !empty($page['noindex']);
$seo_offices     = data('office-information');
$seo_office      = $seo_offices['offices'][0] ?? null;

// ---------------------------------------------------------------------
// Structured data — factual only (no ratings, reviews or claims).
// ---------------------------------------------------------------------
$seo_graph = [];
$seo_graph[] = [
    '@type' => 'WebSite',
    '@id'   => absolute_url('#website'),
    'url'   => absolute_url(),
    'name'  => 'Adv. ' . $seo_siteName,
    'inLanguage' => 'en-IN',
];
$seo_legal = [
    '@type'  => 'LegalService',
    '@id'    => absolute_url('#practice'),
    'name'   => 'Adv. ' . $seo_siteName . ' — ' . config('advocate.designation'),
    'url'    => absolute_url(),
    'image'  => absolute_url(config('og_image')),
    'areaServed' => 'IN',
    'knowsAbout' => array_map(fn($a) => $a['title'], data('practice-areas')),
    'founder' => ['@id' => absolute_url('#advocate')],
];
if ($seo_office) {
    $seo_legal['address'] = [
        '@type'           => 'PostalAddress',
        'streetAddress'   => $seo_office['street'],
        'addressLocality' => $seo_office['locality'],
        'addressRegion'   => $seo_office['region'],
        'postalCode'      => $seo_office['postcode'],
        'addressCountry'  => $seo_office['country'],
    ];
}
if (!empty($seo_offices['phones'][0])) {
    $seo_legal['telephone'] = $seo_offices['phones'][0]['number'];
}
if (!empty($seo_offices['emails'][0])) {
    $seo_legal['email'] = $seo_offices['emails'][0]['address'];
}
$seo_graph[] = $seo_legal;
$seo_graph[] = [
    '@type'    => 'Person',
    '@id'      => absolute_url('#advocate'),
    'name'     => config('advocate.display'),
    'jobTitle' => config('advocate.designation'),
    'worksFor' => ['@id' => absolute_url('#practice')],
    'url'      => absolute_url('about'),
];
if (!empty($page['breadcrumbs'])) {
    $seo_items = [];
    foreach ($page['breadcrumbs'] as $i => $seo_crumb) {
        $seo_items[] = [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'name'     => $seo_crumb['label'],
            'item'     => absolute_url($seo_crumb['path'] ?? ''),
        ];
    }
    $seo_graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $seo_items];
}
$seo_jsonLd = ['@context' => 'https://schema.org', '@graph' => $seo_graph];
?>
    <title><?= e($seo_title) ?></title>
    <meta name="description" content="<?= e($seo_description) ?>">
    <link rel="canonical" href="<?= e($seo_canonical) ?>">
<?php if ($seo_noindex): ?>
    <meta name="robots" content="noindex, follow">
<?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Adv. <?= e($seo_siteName) ?>">
    <meta property="og:locale" content="<?= e(config('locale')) ?>">
    <meta property="og:title" content="<?= e($seo_title) ?>">
    <meta property="og:description" content="<?= e($seo_description) ?>">
    <meta property="og:url" content="<?= e($seo_canonical) ?>">
    <meta property="og:image" content="<?= e($seo_ogImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Adv. Jwalin J. Desai — Advocate &amp; Legal Advisor">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($seo_title) ?>">
    <meta name="twitter:description" content="<?= e($seo_description) ?>">
    <meta name="twitter:image" content="<?= e($seo_ogImage) ?>">
    <script type="application/ld+json"><?= json_encode($seo_jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
