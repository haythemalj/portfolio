<?php

/**
 * Assets for this demo live under ./assets/. Without this index, PHP's
 * built-in server (used in production via entrypoint.sh) treats the
 * directory as a static path and returns 404 for /demos/bar-des-vedettes.
 *
 * Normalize SCRIPT_* so Laravel routes from /index.php, then forward.
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$query = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_QUERY);

// Canonical URL has no trailing slash (matches routes/web.php).
if (substr($path, -1) === '/' && $path !== '/') {
    $target = rtrim($path, '/');
    if ($query) {
        $target .= '?'.$query;
    }
    header('Location: '.$target, true, 301);
    exit;
}

$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__, 2).'/index.php';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

require dirname(__DIR__, 2).'/index.php';
