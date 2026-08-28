<?php
declare(strict_types=1);

require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/cities.php';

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

function phone_href(): string
{
    return 'tel:' . PHONE_TEL;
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
    $exts = $opts['exts'] ?? ['avif', 'webp', 'jpg'];
    $dir = $opts['dir'] ?? 'images';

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
        'name' => LEGAL_NAME,
        'alternateName' => BRAND_NAME,
        'telephone' => PHONE_TEL,
        'url' => abs_url('/'),
        'image' => abs_url(asset('images/og.jpg')),
        'priceRange' => '$$',
        'areaServed' => [
            [
                '@type' => 'AdministrativeArea',
                'name' => 'Московская область',
            ],
            [
                '@type' => 'City',
                'name' => 'Москва',
            ],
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
            'q' => 'Сколько стоит расчистить участок?',
            'a' => 'Фиксированной цены нет: стоимость зависит от площади, типа и плотности растительности, рельефа, подъезда и адреса. После фотографий участка и короткого описания задачи можно дать предварительную оценку.',
        ],
        [
            'q' => 'Можно ли рассчитать стоимость по фотографиям?',
            'a' => 'Да. Для предварительного расчёта пришлите фотографии или видео территории, примерную площадь, населённый пункт и кратко опишите, что нужно сделать. Если по снимкам состояние участка видно недостаточно, уточним детали по телефону.',
        ],
        [
            'q' => 'Работаете ли вы по всей Московской области?',
            'a' => 'Выезжаем на частные, коммерческие и производственные объекты в Москве и по Московской области — в том числе в Домодедово, Подольск, Видное, Чехов, Серпухов и другие городские округа.',
        ],
        [
            'q' => 'Можно ли расчистить сильно заросший участок?',
            'a' => 'Механизированная расчистка трактором с мульчером как раз рассчитана на территории, где обычного покоса недостаточно: высокая трава, кустарник и поросль. Возможность работ на конкретном объекте оценивается по состоянию участка, рельефу и подъезду.',
        ],
        [
            'q' => 'Работаете ли вы с большими территориями?',
            'a' => 'Да, берём как отдельные земельные участки, так и большие территории: коммерческие площадки, земли предприятий, склады, сельскохозяйственные угодья и общие территории СНТ. Для крупных объектов расчёт делается индивидуально.',
        ],
        [
            'q' => 'Можно ли заказать работы организации?',
            'a' => 'Да. Работаем с частными заказчиками и с юридическими лицами: строительными компаниями, предприятиями, собственниками коммерческих участков и фермерскими хозяйствами. В заявке укажите, что заказ от организации — согласуем порядок расчёта и документы.',
        ],
        [
            'q' => 'Какие данные нужны для расчёта?',
            'a' => 'Достаточно четырёх вещей: фотографии или видео участка, примерная площадь, населённый пункт или адрес и краткое описание задачи. Телефон нужен, чтобы уточнить детали и согласовать выезд.',
        ],
        [
            'q' => 'Нужен ли подъезд для техники?',
            'a' => 'Да, для трактора с навесным мульчером нужен достаточный подъезд на территорию. Если въезд узкий, есть ворота, уклон или мягкий грунт, напишите об этом в заявке и покажите на фото — оценим, возможен ли заезд.',
        ],
    ];
}

function services_nav(): array
{
    return [
        ['url' => '/rascistka-uchastkov/', 'name' => 'Расчистка участков'],
        ['url' => '/mulchirovanie/', 'name' => 'Мульчирование'],
        ['url' => '/frezerovka/', 'name' => 'Фрезеровка'],
    ];
}
