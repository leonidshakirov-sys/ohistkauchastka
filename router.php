<?php
declare(strict_types=1);

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$file = __DIR__ . $uri;

if ($uri === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    return true;
}
if ($uri === '/robots.txt') {
    require __DIR__ . '/robots.php';
    return true;
}
if ($uri !== '/' && is_file($file)) {
    return false;
}
$dir = rtrim($file, '/');
if (is_dir($dir) && is_file($dir . '/index.php')) {
    require $dir . '/index.php';
    return true;
}
if ($uri === '/') {
    require __DIR__ . '/index.php';
    return true;
}
http_response_code(404);
require __DIR__ . '/404.php';
return true;
