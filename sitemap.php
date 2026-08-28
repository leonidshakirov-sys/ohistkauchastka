<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/functions.php';
header('Content-Type: application/xml; charset=utf-8');

$urls = [
    ['loc' => abs_url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
    ['loc' => abs_url('/rascistka-uchastkov/'), 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => abs_url('/mulchirovanie/'), 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => abs_url('/frezerovka/'), 'priority' => '0.8', 'changefreq' => 'weekly'],
    ['loc' => abs_url('/contacts/'), 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => abs_url('/privacy/'), 'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => abs_url('/consent/'), 'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => abs_url('/locations/'), 'priority' => '0.7', 'changefreq' => 'monthly'],
];

foreach (cities() as $c) {
    if (empty($c['indexable'])) {
        continue;
    }
    $urls[] = [
        'loc' => abs_url(city_url($c['slug'])),
        'priority' => '0.8',
        'changefreq' => 'monthly',
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
    echo '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
    echo '    <priority>' . $u['priority'] . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
