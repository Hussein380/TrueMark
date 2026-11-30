<?php
// Built-in PHP web server router
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $uri;

// If requesting an existing file or directory with an index, let PHP handle it
if ($uri !== '/' && file_exists($file) && !is_dir($file)) {
    return false;
}

// Support clean URLs (e.g. /blog -> /blog.html, /blog-list -> /blog-list.html)
if (file_exists($file . '.html')) {
    require $file . '.html';
    return true;
}

// If directory with index.html
if (is_dir($file) && file_exists(rtrim($file, '/') . '/index.html')) {
    return false;
}

// Fallback to index.html for client-side routing
require __DIR__ . '/index.html';
