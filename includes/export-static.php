<?php
/**
 * Static export for preview hosting (Vercel, Netlify, any static host).
 *
 *     php includes/export-static.php [output-dir]
 *
 * Renders every page through PHP's built-in server (using router.php) and
 * writes plain HTML plus assets to output-dir (default: ./dist). The export
 * is a snapshot: re-run it after editing content. Production hosting on
 * Apache + PHP does not need this step.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$out  = rtrim($argv[1] ?? $root . '/dist', '/');
$port = 8765;

// Collect URLs from the sitemap.
preg_match_all('#<loc>https?://[^/]+(/[^<]*)</loc>#', file_get_contents($root . '/sitemap.xml'), $m);
$paths = array_unique(array_merge(['/'], $m[1]));

// Start the PHP built-in server.
$cmd = sprintf('php -S 127.0.0.1:%d %s', $port, escapeshellarg($root . '/router.php'));
$proc = proc_open($cmd, [['pipe', 'r'], ['file', '/dev/null', 'w'], ['file', '/dev/null', 'w']], $pipes, $root);
if (!is_resource($proc)) {
    fwrite(STDERR, "Could not start PHP built-in server.\n");
    exit(1);
}
for ($i = 0; $i < 50 && !@fsockopen('127.0.0.1', $port); $i++) {
    usleep(100000);
}

$fetch = function (string $path) use ($port): string {
    $ctx = stream_context_create(['http' => ['ignore_errors' => true, 'timeout' => 20]]);
    $html = file_get_contents('http://127.0.0.1:' . $port . $path, false, $ctx);
    if ($html === false) {
        throw new RuntimeException("Failed to fetch $path");
    }
    return $html;
};

$write = function (string $file, string $content) {
    if (!is_dir(dirname($file))) {
        mkdir(dirname($file), 0755, true);
    }
    file_put_contents($file, $content);
};

$copy = function (string $src, string $dst) use (&$copy) {
    if (is_dir($src)) {
        foreach (scandir($src) as $f) {
            if ($f !== '.' && $f !== '..' && $f[0] !== '.') {
                $copy("$src/$f", "$dst/$f");
            }
        }
        return;
    }
    if (!is_dir(dirname($dst))) {
        mkdir(dirname($dst), 0755, true);
    }
    copy($src, $dst);
};

try {
    if (!is_dir($out)) {
        mkdir($out, 0755, true);
    }
    foreach ($paths as $path) {
        $file = $path === '/' ? '/index.html' : rtrim($path, '/') . '.html';
        $write($out . $file, $fetch($path));
        echo "  $path → " . ltrim($file, '/') . "\n";
    }
    $write($out . '/404.html', $fetch('/this-page-does-not-exist'));
    echo "  404 → 404.html\n";

    foreach (['assets', 'favicon.ico', 'robots.txt', 'sitemap.xml', 'site.webmanifest'] as $item) {
        $copy("$root/$item", "$out/$item");
    }
    // Source CSS is not needed when the bundle is inlined; keep it anyway for fallback links.
    echo "Static export written to $out\n";
} finally {
    proc_terminate($proc);
    proc_close($proc);
}
