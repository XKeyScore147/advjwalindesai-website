<?php
/**
 * Local preview router for PHP's built-in web server — mirrors the
 * clean-URL rules in .htaccess. Not used by Apache in production.
 *
 *     php -S localhost:8000 router.php
 *
 * Then open http://localhost:8000
 */

if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$root = __DIR__;
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');

// Block internal directories and dot-files, as .htaccess does.
if (preg_match('#^/(includes|data)(/|$)|/\.|^/README\.md$|^/router\.php$#i', $path)) {
    $_SERVER['SCRIPT_NAME'] = '/404.php';
    require $root . '/404.php';
    return true;
}

// Serve existing static files directly.
if ($path !== '/' && is_file($root . $path) && !preg_match('/\.php$/i', $path)) {
    return false;
}

$run = function (string $file, array $get = []) use ($root) {
    $_GET = array_merge($_GET, $get);
    $_SERVER['SCRIPT_NAME'] = '/' . $file;
    chdir($root);
    require $root . '/' . $file;
    return true;
};

$clean = trim($path, '/');

if ($clean === '' || $clean === 'index.php') {
    return $run('index.php');
}
if (preg_match('#^practice-areas/([a-z0-9-]+)$#i', $clean, $m)) {
    return $run('practice-area.php', ['slug' => $m[1]]);
}
if (preg_match('#^sector-expertise/([a-z0-9-]+)$#i', $clean, $m)) {
    return $run('sector.php', ['slug' => $m[1]]);
}
if (preg_match('#^[a-z0-9-]+$#i', $clean) && is_file("$root/$clean.php")) {
    return $run("$clean.php");
}
if (preg_match('#^[a-z0-9-]+\.php$#i', $clean) && is_file("$root/$clean")) {
    return $run($clean);
}

return $run('404.php');
