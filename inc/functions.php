<?php
declare(strict_types=1);

require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/locals.php';
require_once __DIR__ . '/admin-lib.php';
admin_boot();

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function origin(): string
{
    if (SITE_URL !== '') {
        return rtrim(SITE_URL, '/');
    }
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $fwd = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';
    $https = $fwd === 'https'
        || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) == 443);
    return ($https ? 'https' : 'http') . '://' . $host;
}

function url_path(string $path): string
{
    $path = '/' . ltrim($path, '/');
    if ($path !== '/' && !str_ends_with($path, '/')) {
        // Keep files like /sitemap.xml intact
        if (!str_contains(basename($path), '.')) {
            $path .= '/';
        }
    }
    $base = rtrim(SITE_BASE, '/');
    return $base . $path;
}

function abs_url(string $path): string
{
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    return origin() . url_path($path);
}

function asset(string $path): string
{
    return rtrim(SITE_BASE, '/') . '/assets/' . ltrim($path, '/');
}

function current_path(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($uri, PHP_URL_PATH) ?: '/';
    $base = rtrim(SITE_BASE, '/');
    if ($base !== '' && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base)) ?: '/';
    }
    if ($path !== '/' && !str_ends_with($path, '/')) {
        if (!str_contains(basename($path), '.')) {
            $path .= '/';
        }
    }
    return $path;
}

function is_current(string $path): bool
{
    return current_path() === url_path($path) || current_path() === $path;
}

function nav_active(string $path): string
{
    $cur = current_path();
    $p = url_path($path);
    if ($p === '/' || $path === '/') {
        return $cur === '/' ? ' is-active' : '';
    }
    return str_starts_with($cur, rtrim($p, '/') ) ? ' is-active' : '';
}

function phone_display(): string
{
    $v = trim(content('site.phone_display', PHONE_DISPLAY));
    return $v !== '' ? $v : PHONE_DISPLAY;
}

function phone_href(): string
{
    $d = preg_replace('/\D+/', '', phone_display()) ?? '';
    if (strlen($d) === 11 && ($d[0] === '8' || $d[0] === '7')) {
        return 'tel:+7' . substr($d, 1);
    }
    if (strlen($d) === 10) {
        return 'tel:+7' . $d;
    }
    return 'tel:' . PHONE_TEL;
}

function min_order_text(): string
{
    $v = trim(content('site.min_order', MIN_ORDER_TEXT));
    return $v !== '' ? $v : MIN_ORDER_TEXT;
}

function og_image_url(): string
{
    $custom = content('photos.og', '');
    if ($custom !== '') {
        $abs = photo_upload_dir() . '/' . basename($custom);
        if (is_file($abs)) {
            return abs_url(asset('uploads/' . basename($custom)));
        }
    }
    return abs_url(asset('images/og.jpg'));
}

function list_html(array $items, string $class = ''): string
{
    $attr = $class !== '' ? ' class="' . e($class) . '"' : '';
    $html = '<ul' . $attr . '>';
    foreach ($items as $item) {
        $html .= '<li>' . e($item) . '</li>';
    }
    return $html . '</ul>';
}

function picture(
    string $stem,
    string $alt,
    array $widths,
    string $sizes,
    array $opts = []
): string {
    $lazy = $opts['lazy'] ?? true;
    $priority = $opts['priority'] ?? false;
    $class = $opts['class'] ?? '';
    $width = $opts['width'] ?? max($widths);
    $height = $opts['height'] ?? null;

    $attr = '';
    if ($class !== '') {
        $attr .= ' class="' . e($class) . '"';
    }
    $attr .= ' alt="' . e($alt) . '"';
    $attr .= ' width="' . (int) $width . '"';
    if ($height) {
        $attr .= ' height="' . (int) $height . '"';
    }
    $attr .= $lazy ? ' loading="lazy" decoding="async"' : ' decoding="async"';
    if ($priority) {
        $attr .= ' fetchpriority="high"';
    }

    $custom = content('photos.' . $stem, '');
    if ($custom !== '') {
        $abs = photo_upload_dir() . '/' . basename($custom);
        if (is_file($abs)) {
            $url = asset('uploads/' . basename($custom)) . '?v=' . filemtime($abs);
            return '<img src="' . e($url) . '"' . $attr . '>';
        }
    }

    $exts = $opts['exts'] ?? ['avif', 'webp', 'jpg'];
    $dir = $opts['dir'] ?? 'images';

    $html = '<picture>';
    foreach ($exts as $ext) {
        if ($ext === 'jpg') {
            continue;
        }
        $srcset = [];
        foreach ($widths as $w) {
            $srcset[] = asset($dir . '/' . $stem . '-' . $w . '.' . $ext) . ' ' . $w . 'w';
        }
        $type = $ext === 'avif' ? 'image/avif' : 'image/webp';
        $html .= '<source type="' . $type . '" srcset="' . e(implode(', ', $srcset)) . '" sizes="' . e($sizes) . '">';
    }
    $srcset = [];
    foreach ($widths as $w) {
        $srcset[] = asset($dir . '/' . $stem . '-' . $w . '.jpg') . ' ' . $w . 'w';
    }
    $fallback = asset($dir . '/' . $stem . '-' . $widths[min(1, count($widths) - 1)] . '.jpg');
    $html .= '<img src="' . e($fallback) . '" srcset="' . e(implode(', ', $srcset)) . '" sizes="' . e($sizes) . '"' . $attr . '>';
    $html .= '</picture>';
    return $html;
}

function breadcrumbs_html(array $items): string
{
    $html = '<nav class="crumbs" aria-label="Навигация по разделам"><ol>';
    $last = count($items) - 1;
    foreach ($items as $i => $item) {
        $html .= '<li>';
        if ($i < $last && !empty($item['url'])) {
            $html .= '<a href="' . e(url_path($item['url'])) . '">' . e($item['name']) . '</a>';
        } else {
            $html .= '<span aria-current="page">' . e($item['name']) . '</span>';
        }
        $html .= '</li>';
    }
    $html .= '</ol></nav>';
    return $html;
}

function breadcrumbs_ld(array $items): array
{
    $el = [];
    $pos = 1;
    foreach ($items as $item) {
        $el[] = [
            '@type' => 'ListItem',
            'position' => $pos++,
            'name' => $item['name'],
            'item' => abs_url($item['url'] ?? current_path()),
        ];
    }
    return [
        '@type' => 'BreadcrumbList',
        'itemListElement' => $el,
    ];
}

function org_ld(): array
{
    return [
        '@type' => 'LocalBusiness',
        '@id' => abs_url('/') . '#business',
        'name' => BRAND_NAME,
        'legalName' => LEGAL_NAME,
        'alternateName' => LEGAL_NAME,
        'telephone' => preg_replace('/^tel:/', '', phone_href()) ?: PHONE_TEL,
        'url' => abs_url('/'),
        'image' => og_image_url(),
        'priceRange' => min_order_text(),
        'areaServed' => [
            ['@type' => 'AdministrativeArea', 'name' => 'Московская область'],
            ['@type' => 'City', 'name' => 'Москва'],
            ['@type' => 'AdministrativeArea', 'name' => 'городской округ Домодедово'],
        ],
        'availableLanguage' => 'Russian',
    ];
}

function service_ld(string $name, string $path, string $desc): array
{
    return [
        '@type' => 'Service',
        'name' => $name,
        'serviceType' => $name,
        'description' => $desc,
        'url' => abs_url($path),
        'provider' => ['@id' => abs_url('/') . '#business'],
        'areaServed' => [
            '@type' => 'AdministrativeArea',
            'name' => 'Московская область',
        ],
    ];
}

function faq_ld(array $faq): array
{
    $main = [];
    foreach ($faq as $item) {
        $main[] = [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['a'],
            ],
        ];
    }
    return [
        '@type' => 'FAQPage',
        'mainEntity' => $main,
    ];
}

function jsonld(array $graph): string
{
    $data = [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
    return '<script type="application/ld+json">' .
        json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) .
        '</script>';
}

function form_token(): array
{
    $ts = (string) time();
    $sig = hash_hmac('sha256', $ts, FORM_SALT);
    return [$ts, $sig];
}

function home_faq(): array
{
    return [
        [
            'q' => 'Сколько стоит расчистка участка?',
            'a' => 'Минимальный заказ ' . min_order_text() . '. Точная цена рассчитывается по площади, состоянию участка и расстоянию.',
        ],
        [
            'q' => 'Можно ли рассчитать стоимость по фото?',
            'a' => 'Да. Нужны фотографии или видео, площадь и адрес.',
        ],
        [
            'q' => 'Косите ли борщевик?',
            'a' => 'Да, выполняем механизированный покос и измельчение борщевика при возможности безопасного заезда техники.',
        ],
        [
            'q' => 'Можно ли после расчистки сразу сделать фрезеровку?',
            'a' => 'Да, если состояние участка и грунта позволяет использовать почвенную фрезу.',
        ],
        [
            'q' => 'Работаете ли с большими участками?',
            'a' => 'Да. Работаем как с частными участками, так и с большими территориями.',
        ],
        [
            'q' => 'Где работаете?',
            'a' => 'Москва, Московская область, Домодедово и населённые пункты рядом с Житнево.',
        ],
    ];
}

function services_nav(): array
{
    return [
        ['url' => '/raschistka-uchastkov/', 'name' => 'Расчистка'],
        ['url' => '/frezerovka-uchastka/', 'name' => 'Фрезеровка'],
    ];
}

function main_nav(): array
{
    return [
        ['url' => '/raschistka-uchastkov/', 'name' => 'Расчистка', 'hash' => ''],
        ['url' => '/frezerovka-uchastka/', 'name' => 'Фрезеровка', 'hash' => ''],
        ['url' => '/', 'name' => 'Техника', 'hash' => 'tehnika'],
        ['url' => '/', 'name' => 'До / После', 'hash' => 'do-posle'],
        ['url' => '/', 'name' => 'Цены', 'hash' => 'ceny'],
        ['url' => '/', 'name' => 'География', 'hash' => 'geo'],
        ['url' => '/contacts/', 'name' => 'Контакты', 'hash' => ''],
    ];
}

function nav_href(array $item): string
{
    if (($item['hash'] ?? '') !== '') {
        return current_path() === '/' ? '#' . $item['hash'] : url_path('/') . '#' . $item['hash'];
    }
    return url_path($item['url']);
}
