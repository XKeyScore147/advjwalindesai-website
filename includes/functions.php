<?php
/**
 * Bootstrap and helper functions.
 */

defined('APP_ROOT') || exit('No direct access.');

$GLOBALS['site'] = require APP_ROOT . '/includes/config.php';
date_default_timezone_set($GLOBALS['site']['timezone'] ?? 'UTC');

/** Read a config value using dot notation, e.g. config('advocate.name'). */
function config(string $key, $default = null)
{
    $value = $GLOBALS['site'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Load a data file from /data once and cache it. */
function data(string $name): array
{
    static $cache = [];
    if (!isset($cache[$name])) {
        $file = APP_ROOT . '/data/' . basename($name) . '.php';
        $cache[$name] = is_file($file) ? require $file : [];
    }
    return $cache[$name];
}

/** HTML-escape a string. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Base path of the installation (supports deployment in a sub-directory).
 * Example: '' for the domain root, '/legal' for example.com/legal/.
 */
function base_path(): string
{
    static $base = null;
    if ($base === null) {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
        $dir = rtrim(dirname($script), '/');
        $base = ($dir === '.' || $dir === '/') ? '' : $dir;
    }
    return $base;
}

/** Build a site-relative URL: url('about') → /about */
function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return base_path() . '/' . $path;
}

/** Build an absolute canonical URL using the configured site origin. */
function absolute_url(string $path = ''): string
{
    return rtrim(config('site_url'), '/') . '/' . ltrim($path, '/');
}

/** URL of a static asset with cache-busting version. */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/')) . '?v=' . rawurlencode(config('asset_version', '1'));
}

/** Path of the current request relative to the installation root, without slashes. */
function current_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = base_path();
    if ($base !== '' && strpos($uri, $base) === 0) {
        $uri = substr($uri, strlen($base));
    }
    return trim($uri, '/');
}

/** True when the given section is the active navigation item. */
function is_active(string $section): bool
{
    $path = current_path();
    if ($section === '') {
        return $path === '' || $path === 'index.php';
    }
    return $path === $section || strpos($path, $section . '/') === 0;
}

/** Inline a Lucide SVG icon from /assets/icons. */
function icon(string $name, string $class = 'icon', float $stroke = 1.5): string
{
    static $cache = [];
    $file = APP_ROOT . '/assets/icons/' . basename($name) . '.svg';
    if (!isset($cache[$name])) {
        $cache[$name] = is_file($file) ? file_get_contents($file) : '';
    }
    $svg = $cache[$name];
    if ($svg === '') {
        return '';
    }
    $svg = preg_replace('/<!--.*?-->\s*/s', '', $svg);
    $svg = preg_replace('/\s+class="[^"]*"/', '', $svg, 1);
    $svg = preg_replace('/\s+(width|height)="24"/', '', $svg);
    $svg = preg_replace('/stroke-width="2"/', 'stroke-width="' . $stroke . '"', $svg, 1);
    $svg = preg_replace('/<svg\b/', '<svg class="' . e($class) . '" aria-hidden="true" focusable="false"', $svg, 1);
    return preg_replace('/>\s+</', '><', trim($svg));
}

/**
 * Responsive <picture> element for generated WebP image sets.
 *
 * @param string $base   Path under assets/images without size suffix, e.g. 'sectors/fintech'
 * @param int[]  $widths Available widths (files named {base}-{width}.webp)
 * @param array  $opts   alt, sizes, class, lazy (bool), width, height (intrinsic ratio)
 */
function picture(string $base, array $widths, array $opts = []): string
{
    $alt    = $opts['alt'] ?? '';
    $sizes  = $opts['sizes'] ?? '100vw';
    $class  = $opts['class'] ?? '';
    $lazy   = $opts['lazy'] ?? true;
    $width  = $opts['width'] ?? max($widths);
    $height = $opts['height'] ?? (int) round($width * 0.625);
    $srcset = [];
    foreach ($widths as $w) {
        $srcset[] = url("assets/images/{$base}-{$w}.webp") . " {$w}w";
    }
    $fallback = url("assets/images/{$base}-" . $widths[(int) floor((count($widths) - 1) / 2)] . '.webp');
    return sprintf(
        '<img src="%s" srcset="%s" sizes="%s" alt="%s" width="%d" height="%d"%s%s decoding="async"%s>',
        e($fallback),
        e(implode(', ', $srcset)),
        e($sizes),
        e($alt),
        $width,
        $height,
        $class !== '' ? ' class="' . e($class) . '"' : '',
        $lazy ? ' loading="lazy"' : '',
        $lazy ? '' : ' fetchpriority="high"'
    );
}

/** Format a phone number for a tel: link. */
function tel_href(string $number): string
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', $number);
}

/** Obfuscate an e-mail address against simple harvesters (HTML entities). */
function email_html(string $email): string
{
    $out = '';
    foreach (str_split($email) as $char) {
        $out .= '&#' . ord($char) . ';';
    }
    return $out;
}

/** Google Maps directions URL for an office. */
function directions_url(array $office): string
{
    if (!empty($office['map_url'])) {
        return $office['map_url'];
    }
    $q = $office['map_query'] ?? implode(', ', $office['address_lines'] ?? []);
    return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($q);
}

/** Two-digit index label: 1 → "01". */
function idx(int $n): string
{
    return str_pad((string) $n, 2, '0', STR_PAD_LEFT);
}

/** Find a practice area by slug. */
function practice_area(string $slug): ?array
{
    foreach (data('practice-areas') as $area) {
        if ($area['slug'] === $slug) {
            return $area;
        }
    }
    return null;
}

/** Find a sector by slug. */
function sector(string $slug): ?array
{
    foreach (data('sectors') as $s) {
        if ($s['slug'] === $slug) {
            return $s;
        }
    }
    return null;
}

/** Render a breadcrumb trail. $items = [['label' => .., 'url' => ..|null], ...] */
function breadcrumbs(array $items, string $class = ''): string
{
    $html = '<nav class="breadcrumb ' . e($class) . '" aria-label="Breadcrumb"><ol>';
    $last = count($items) - 1;
    foreach ($items as $i => $item) {
        if ($i === $last || empty($item['url'])) {
            $html .= '<li><span aria-current="page">' . e($item['label']) . '</span></li>';
        } else {
            $html .= '<li><a href="' . e($item['url']) . '">' . e($item['label']) . '</a></li>';
        }
    }
    return $html . '</ol></nav>';
}

/** Send a 404 and render the 404 page. */
function render_404(): void
{
    http_response_code(404);
    require APP_ROOT . '/404.php';
    exit;
}

/**
 * Inner-page hero.
 *
 * @param array $o title, eyebrow, intro, crumbs, image (base path), widths, alt, index
 */
function page_hero(array $o): void
{
    $hasImage = !empty($o['image']);
    ?>
    <section class="page-hero<?= $hasImage ? ' page-hero--image' : '' ?>" data-header-theme="dark">
        <?php if ($hasImage): ?>
            <div class="page-hero__media" aria-hidden="true">
                <?= picture($o['image'], $o['widths'] ?? [640, 1280, 1600], ['alt' => '', 'lazy' => false, 'sizes' => '100vw', 'class' => 'page-hero__img', 'width' => 1600, 'height' => 1000]) ?>
            </div>
        <?php endif; ?>
        <div class="container page-hero__inner">
            <?php if (!empty($o['crumbs'])) echo breadcrumbs($o['crumbs'], 'breadcrumb--light'); ?>
            <?php if (!empty($o['eyebrow'])): ?>
                <p class="eyebrow eyebrow--light" data-hero-rise><?php if (!empty($o['index'])): ?><span class="eyebrow__num"><?= e($o['index']) ?></span><?php endif; ?><?= e($o['eyebrow']) ?></p>
            <?php endif; ?>
            <h1 class="page-hero__title" data-hero-rise><?= e($o['title']) ?></h1>
            <?php if (!empty($o['intro'])): ?>
                <p class="page-hero__intro" data-hero-rise><?= e($o['intro']) ?></p>
            <?php endif; ?>
        </div>
        <span class="page-hero__rule" aria-hidden="true"></span>
    </section>
    <?php
}

/** Source stylesheets, in cascade order. */
function css_sources(): array
{
    return ['variables', 'reset', 'style', 'components', 'animations', 'responsive'];
}

/**
 * Stylesheet <link> tags.
 * Uses the combined assets/css/site.min.css when it exists and is newer than
 * every source file (generate with: php includes/build-css.php). Otherwise
 * the individual source files are linked, so CSS edits work without a build.
 */
function stylesheet_tags(): string
{
    $dir = APP_ROOT . '/assets/css/';
    $bundle = $dir . 'site.min.css';
    $useBundle = is_file($bundle);
    if ($useBundle) {
        $bundleTime = filemtime($bundle);
        foreach (css_sources() as $src) {
            if (is_file($dir . $src . '.css') && filemtime($dir . $src . '.css') > $bundleTime) {
                $useBundle = false;
                break;
            }
        }
    }
    if ($useBundle && config('inline_css')) {
        // Inline the bundle to remove the render-blocking request; asset URLs
        // are rewritten from relative (../) to absolute paths.
        $css = file_get_contents($bundle);
        $css = str_replace('url("../', 'url("' . url('assets/'), $css);
        $css = str_replace('url(../', 'url(' . url('assets/'), $css);
        return '    <style>' . $css . "</style>\n";
    }
    $files = $useBundle ? ['site.min'] : css_sources();
    $out = '';
    foreach ($files as $f) {
        $ver = is_file($dir . $f . '.css') ? substr(md5((string) filemtime($dir . $f . '.css')), 0, 8) : '1';
        $out .= '    <link rel="stylesheet" href="' . e(url("assets/css/{$f}.css")) . '?v=' . $ver . "\">\n";
    }
    return $out;
}
