<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/functions.php';
header('Content-Type: text/plain; charset=utf-8');
$origin = origin();
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /api/\n";
echo "Disallow: /admin/\n";
echo "Disallow: /inc/\n";
echo "Disallow: /config.php\n";
echo "Disallow: /config.example.php\n";
echo "Disallow: /router.php\n";
echo "Disallow: /assets/originals/\n";
echo "Disallow: /assets/fonts/\n";
echo "\n";
echo "Sitemap: {$origin}/sitemap.xml\n";
