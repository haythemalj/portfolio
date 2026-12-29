<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

// Kit downloads are static files, so the built-in server would send them with
// no X-Robots-Tag. Serve /downloads/ here and leave every other path unchanged.
if (is_string($uri) && strpos($uri, '/downloads/') === 0) {
    $relative = substr($uri, strlen('/downloads/'));
    $downloadsRoot = realpath(__DIR__.'/public/downloads');
    $requested = $downloadsRoot !== false && $relative !== '' && strpos($relative, "\0") === false
        ? realpath($downloadsRoot.DIRECTORY_SEPARATOR.$relative)
        : false;

    if (
        $requested === false
        || ! is_file($requested)
        || strpos($requested, $downloadsRoot.DIRECTORY_SEPARATOR) !== 0
    ) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=UTF-8');
        header('X-Robots-Tag: noindex');
        echo 'Not Found';
        exit;
    }

    $extension = strtolower(pathinfo($requested, PATHINFO_EXTENSION));
    $types = [
        'zip' => 'application/zip',
        'pdf' => 'application/pdf',
    ];
    $type = $types[$extension] ?? 'application/octet-stream';

    header('Content-Type: '.$type);
    header('Content-Length: '.filesize($requested));
    header('X-Robots-Tag: noindex');

    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
        readfile($requested);
    }
    exit;
}

// This file allows us to emulate Apache's "mod_rewrite" functionality from the
// built-in PHP web server. This provides a convenient way to test a Laravel
// application without having installed a "real" web server software here.
if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false;
}

require_once __DIR__.'/public/index.php';
