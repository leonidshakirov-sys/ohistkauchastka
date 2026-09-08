<?php
declare(strict_types=1);

const ADMIN_USER = 'admin';
const ADMIN_PEPPER = 'cu-admin-pepper-v1';
const ADMIN_PASS_HASH = '73ca423e81d083e0fdceba86705120ff14de212feb428dab43363e42c7986ff1';

function admin_boot(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    if (PHP_SAPI === 'cli') {
        return;
    }
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
    if (
        str_ends_with($path, '/robots.txt')
        || str_ends_with($path, '/robots.php')
        || str_ends_with($path, '/sitemap.xml')
        || str_ends_with($path, '/sitemap.php')
    ) {
        return;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('cu_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function admin_logged_in(): bool
{
    admin_boot();
    return !empty($_SESSION['admin_ok']);
}

function admin_csrf(): string
{
    admin_boot();
    if (empty($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(16));
    }
    return (string) $_SESSION['admin_csrf'];
}

function admin_csrf_ok(): bool
{
    $got = (string) ($_POST['csrf'] ?? '');
    return $got !== '' && hash_equals(admin_csrf(), $got);
}

function admin_login_allowed(string $ip): bool
{
    $dir = __DIR__ . '/storage/rate';
    if (!is_dir($dir) && !@mkdir($dir, 0750, true) && !is_dir($dir)) {
        return true;
    }
    $file = $dir . '/admin-' . hash('sha256', $ip) . '.json';
    $now = time();
    $hits = [];
    if (is_file($file)) {
        $raw = json_decode((string) file_get_contents($file), true);
        $hits = is_array($raw['hits'] ?? null) ? $raw['hits'] : [];
    }
    $hits = array_values(array_filter($hits, static fn ($t) => ($now - (int) $t) < 600));
    if (count($hits) >= 8) {
        return false;
    }
    $hits[] = $now;
    @file_put_contents($file, json_encode(['hits' => $hits]), LOCK_EX);
    return true;
}

function admin_try_login(string $user, string $pass): bool
{
    admin_boot();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    if (!admin_login_allowed($ip)) {
        $_SESSION['admin_flash'] = 'Слишком много попыток входа. Подождите несколько минут.';
        return false;
    }
    $hash = hash('sha256', $pass . ADMIN_PEPPER);
    $ok = hash_equals(ADMIN_USER, $user) && hash_equals(ADMIN_PASS_HASH, $hash);
    if ($ok) {
        session_regenerate_id(true);
        $_SESSION['admin_ok'] = 1;
        unset($_SESSION['admin_fail']);
        admin_emit_session_cookie();
    }
    return $ok;
}

function admin_emit_session_cookie(): void
{
    $p = session_get_cookie_params();
    $opts = [
        'expires' => 0,
        'path' => ($p['path'] ?? '') !== '' ? $p['path'] : '/',
        'secure' => (bool) ($p['secure'] ?? false),
        'httponly' => (bool) ($p['httponly'] ?? true),
        'samesite' => ($p['samesite'] ?? '') !== '' ? $p['samesite'] : 'Lax',
    ];
    if (!empty($p['domain'])) {
        $opts['domain'] = $p['domain'];
    }
    setcookie(session_name(), session_id(), $opts);
}

function admin_logout(): void
{
    admin_boot();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'] ?? '/', $p['domain'] ?? '', (bool) ($p['secure'] ?? false), (bool) ($p['httponly'] ?? true));
    }
    session_destroy();
}

function content_file(): string
{
    return __DIR__ . '/storage/content.json';
}

function content_defaults(): array
{
    return [
        'site' => [
            'phone_display' => PHONE_DISPLAY,
            'min_order' => MIN_ORDER_TEXT,
        ],
        'home' => [
            'brand' => 'Чистый Участок · механизированная расчистка и подготовка участков',
            'h1' => 'Расчистка и фрезеровка участков в Москве и Московской области',
            'lead' => 'Покос высокой травы, борщевика и бурьяна трактором с мульчером. Фрезеровка и подготовка почвы под газон, огород и благоустройство.',
            'checks' => "Минимальный заказ от 15 000 ₽\nВыезд по Москве и Московской области\nКомпактная тракторная техника\nРасчёт стоимости по фото участка",
            'services_h2' => 'Два основных направления',
            'services_lead' => 'Не только покос травы. Работаем как с заросшими участками, так и с подготовкой земли — двумя равноправными услугами.',
            'clear_h3' => 'Расчистка участков',
            'clear_list' => "покос высокой травы\nпокос борщевика\nпокос бурьяна\nрасчистка заросших участков\nизмельчение сорной растительности\nрасчистка заброшенных территорий\nмульчирование растительности\nрасчистка от мелкой поросли и кустарника в пределах возможностей техники\nподготовка участка перед строительством\nподготовка территории перед благоустройством\nпокос больших территорий\nСНТ, частные участки, коммерческие территории, склады и производство",
            'mill_h3' => 'Фрезеровка участков',
            'mill_list' => "фрезеровка участка\nфрезерование почвы\nкультивация\nрыхление земли\nмеханизированная обработка почвы\nизмельчение дернины\nповторная фрезеровка\nобработка земли после расчистки\nподготовка под газон\nподготовка под огород и грядки\nподготовка под посадки\nподготовка территории к благоустройству",
            'works_h2' => 'Что можем сделать',
            'ba_h2' => 'До и после',
            'ba_lead' => 'На фото расчистки — реальный проход нашей техники: слева ещё заросли, справа уже измельчённая растительность. Для фрезеровки показываем, как выглядит дернина и разрыхлённая почва.',
            'tech_h2' => 'Компактная техника для участков с ограниченным заездом',
            'tech_p1' => 'Компактный трактор может работать там, где крупной технике сложно заехать и развернуться.',
            'tech_p2' => 'Используем компактный трактор Kubota NeoStar и профессиональное навесное оборудование.',
            'price_h2' => 'Стоимость работ',
            'price_p1' => 'Точная стоимость зависит от площади, состояния участка, высоты и плотности растительности, состояния грунта, количества проходов, наличия камней и крупных корней, возможности заезда и расстояния до объекта.',
            'price_p2' => 'Не публикуем приманочные цены «от 200 ₽ за сотку»: по фото и адресу считаем реальный объём.',
            'how_h2' => 'Как мы работаем',
            'geo_h2' => 'Работаем в Домодедово и ближайших населённых пунктах',
            'geo_lead' => 'Базируемся рядом с Житнево. Быстро выезжаем по Домодедовскому округу и другим районам Московской области.',
            'faq_h2' => 'Вопросы',
        ],
        'clear' => [
            'h1' => 'Расчистка участков трактором с мульчером',
            'lead' => 'Расчистка заросшего участка и покос высокой травы — не работа бытовой косилкой. Используем компактный трактор и мульчер Peruzzo FOX: скашиваем и измельчаем растительность за проход.',
            'body' => 'Берём покос высокой травы, покос борщевика и бурьяна, расчистку заброшенных территорий, мульчирование растительности и подготовку участка перед строительством или благоустройством. Мелкую поросль и кустарник убираем в пределах возможностей техники — крупные стволы и пни это другая задача.',
        ],
        'mill' => [
            'h1' => 'Фрезеровка участков и подготовка почвы',
            'lead' => 'Фрезеровка участка — это не покос. Почвенной фрезой рыхлим землю, измельчаем дернину и готовим территорию под газон, огород, грядки и благоустройство.',
            'body' => 'Заказывают фрезерование почвы после расчистки, на участке с плотной дерниной или когда землю давно не обрабатывали. Делаем культивацию, рыхление, повторную фрезеровку и подготовку под газон или огород. Услуги трактора с фрезой удобны там, где лопатой и мотоблоком уже тяжело — и на частном наделе, и на более широкой территории.',
        ],
        'photos' => [
            'hero' => '',
            'tractor-portrait' => '',
            'mulcher-portrait' => '',
            'work-side' => '',
            'clear-before' => '',
            'clear-after' => '',
            'mill-before' => '',
            'mill-after' => '',
            'equipment' => '',
            'services-duo' => '',
            'og' => '',
        ],
    ];
}

function content_all(bool $reload = false): array
{
    static $cache = null;
    if ($reload) {
        $cache = null;
    }
    if ($cache !== null) {
        return $cache;
    }
    $defaults = content_defaults();
    $file = content_file();
    $saved = [];
    if (is_file($file)) {
        $raw = json_decode((string) file_get_contents($file), true);
        if (is_array($raw)) {
            $saved = $raw;
        }
    }
    $cache = content_merge($defaults, $saved);
    return $cache;
}

function content_merge(array $base, array $over): array
{
    foreach ($over as $k => $v) {
        if (is_array($v) && isset($base[$k]) && is_array($base[$k])) {
            $base[$k] = content_merge($base[$k], $v);
        } else {
            $base[$k] = $v;
        }
    }
    return $base;
}

function content(string $key, string $default = ''): string
{
    $cur = content_all();
    foreach (explode('.', $key) as $part) {
        if (!is_array($cur) || !array_key_exists($part, $cur)) {
            return $default;
        }
        $cur = $cur[$part];
    }
    if (is_string($cur)) {
        return $cur !== '' ? $cur : $default;
    }
    return $default;
}

function t(string $key, string $default = ''): string
{
    return content($key, $default);
}

function t_lines(string $key, array $default = []): array
{
    $raw = content($key, '');
    if (trim($raw) === '') {
        return $default;
    }
    $lines = preg_split('/\R/u', $raw) ?: [];
    $out = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line !== '') {
            $out[] = $line;
        }
    }
    return $out !== [] ? $out : $default;
}

function content_save(array $data): bool
{
    $dir = dirname(content_file());
    if (!is_dir($dir) && !@mkdir($dir, 0750, true) && !is_dir($dir)) {
        return false;
    }
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    if ($json === false) {
        return false;
    }
    $ok = (bool) file_put_contents(content_file(), $json, LOCK_EX);
    if ($ok) {
        content_all(true);
    }
    return $ok;
}

function content_flush(): void
{
    content_all(true);
}

function admin_safe_back(string $back): string
{
    $path = parse_url($back, PHP_URL_PATH);
    if (!is_string($path) || $path === '' || !str_starts_with($path, '/') || str_starts_with($path, '//')) {
        return url_path('/admin/');
    }
    return url_path($path);
}

function admin_save_texts(array $post): bool
{
    $all = content_all();
    $defs = content_defaults();
    foreach (['site', 'home', 'clear', 'mill'] as $section) {
        $incoming = $post[$section] ?? null;
        if (!is_array($incoming)) {
            continue;
        }
        foreach (array_keys($defs[$section]) as $key) {
            if (array_key_exists($key, $incoming)) {
                $all[$section][$key] = (string) $incoming[$key];
            }
        }
    }
    return content_save($all);
}

function admin_text_groups(): array
{
    return [
        'site' => [
            'title' => 'Телефон и минимальный заказ',
            'fields' => [
                'phone_display' => ['label' => 'Телефон на сайте', 'type' => 'text'],
                'min_order' => ['label' => 'Минимальный заказ (как на сайте)', 'type' => 'text'],
            ],
        ],
        'home' => [
            'title' => 'Главная страница',
            'fields' => [
                'brand' => ['label' => 'Строка над заголовком', 'type' => 'text'],
                'h1' => ['label' => 'Заголовок H1', 'type' => 'text'],
                'lead' => ['label' => 'Текст под заголовком', 'type' => 'textarea', 'rows' => 3],
                'checks' => ['label' => 'Преимущества (каждый пункт с новой строки)', 'type' => 'textarea', 'rows' => 5],
                'services_h2' => ['label' => 'Заголовок блока услуг', 'type' => 'text'],
                'services_lead' => ['label' => 'Текст блока услуг', 'type' => 'textarea', 'rows' => 2],
                'clear_h3' => ['label' => 'Заголовок карточки «Расчистка»', 'type' => 'text'],
                'clear_list' => ['label' => 'Список расчистки (по строке)', 'type' => 'textarea', 'rows' => 12],
                'mill_h3' => ['label' => 'Заголовок карточки «Фрезеровка»', 'type' => 'text'],
                'mill_list' => ['label' => 'Список фрезеровки (по строке)', 'type' => 'textarea', 'rows' => 12],
                'works_h2' => ['label' => 'Заголовок «Что можем сделать»', 'type' => 'text'],
                'ba_h2' => ['label' => 'Заголовок «До и после»', 'type' => 'text'],
                'ba_lead' => ['label' => 'Текст «До и после»', 'type' => 'textarea', 'rows' => 3],
                'tech_h2' => ['label' => 'Заголовок блока техники', 'type' => 'text'],
                'tech_p1' => ['label' => 'Техника: абзац 1', 'type' => 'textarea', 'rows' => 2],
                'tech_p2' => ['label' => 'Техника: абзац 2', 'type' => 'textarea', 'rows' => 2],
                'price_h2' => ['label' => 'Заголовок блока стоимости', 'type' => 'text'],
                'price_p1' => ['label' => 'Стоимость: абзац 1', 'type' => 'textarea', 'rows' => 3],
                'price_p2' => ['label' => 'Стоимость: абзац 2', 'type' => 'textarea', 'rows' => 2],
                'how_h2' => ['label' => 'Заголовок «Как мы работаем»', 'type' => 'text'],
                'geo_h2' => ['label' => 'Заголовок географии', 'type' => 'text'],
                'geo_lead' => ['label' => 'Текст географии', 'type' => 'textarea', 'rows' => 2],
                'faq_h2' => ['label' => 'Заголовок блока вопросов', 'type' => 'text'],
            ],
        ],
        'clear' => [
            'title' => 'Страница расчистки',
            'fields' => [
                'h1' => ['label' => 'Заголовок H1', 'type' => 'text'],
                'lead' => ['label' => 'Лид под заголовком', 'type' => 'textarea', 'rows' => 3],
                'body' => ['label' => 'Основной абзац', 'type' => 'textarea', 'rows' => 4],
            ],
        ],
        'mill' => [
            'title' => 'Страница фрезеровки',
            'fields' => [
                'h1' => ['label' => 'Заголовок H1', 'type' => 'text'],
                'lead' => ['label' => 'Лид под заголовком', 'type' => 'textarea', 'rows' => 3],
                'body' => ['label' => 'Основной абзац', 'type' => 'textarea', 'rows' => 4],
            ],
        ],
    ];
}

function admin_photo_preview(string $slot): string
{
    $custom = content('photos.' . $slot, '');
    if ($custom !== '') {
        $abs = photo_upload_dir() . '/' . basename($custom);
        if (is_file($abs)) {
            return asset('uploads/' . basename($custom)) . '?v=' . filemtime($abs);
        }
    }
    if ($slot === 'og') {
        $og = dirname(__DIR__) . '/assets/images/og.jpg';
        return is_file($og) ? asset('images/og.jpg') : '';
    }
    foreach ([640, 400, 960, 800] as $w) {
        $p = dirname(__DIR__) . '/assets/images/' . $slot . '-' . $w . '.jpg';
        if (is_file($p)) {
            return asset('images/' . $slot . '-' . $w . '.jpg');
        }
    }
    return '';
}

function photo_slots(): array
{
    return [
        'hero' => 'Главное фото (первый экран)',
        'tractor-portrait' => 'Компактный трактор',
        'mulcher-portrait' => 'Мульчер крупным планом',
        'work-side' => 'Работа в поле',
        'clear-before' => 'Расчистка: до',
        'clear-after' => 'Расчистка: после',
        'mill-before' => 'Фрезеровка: до',
        'mill-after' => 'Фрезеровка: после',
        'equipment' => 'Техника / выезд',
        'services-duo' => 'Блок «Два основных направления»',
        'og' => 'Картинка для соцсетей (OG)',
    ];
}

function photo_upload_dir(): string
{
    return dirname(__DIR__) . '/assets/uploads';
}

function admin_save_photo(string $slot, array $file): string
{
    if (!isset(photo_slots()[$slot])) {
        return 'Неизвестный слот фото.';
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    if ((int) ($file['error'] ?? 1) !== UPLOAD_ERR_OK) {
        return 'Не удалось загрузить файл.';
    }
    if ((int) ($file['size'] ?? 0) > 12 * 1024 * 1024) {
        return 'Файл больше 12 МБ.';
    }
    $tmp = (string) ($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        return 'Файл не принят.';
    }
    $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
    $mime = $finfo ? (string) finfo_file($finfo, $tmp) : (string) (mime_content_type($tmp) ?: '');
    if ($finfo) {
        finfo_close($finfo);
    }
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'jpg',
        'image/webp' => 'jpg',
    ];
    if (!isset($allowed[$mime])) {
        return 'Нужен JPG, PNG или WEBP.';
    }
    $dir = photo_upload_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
        return 'Нет папки для загрузок. Проверьте права на assets/uploads.';
    }
    $name = $slot . '.jpg';
    $dest = $dir . '/' . $name;
    if (!admin_write_jpeg($tmp, $dest, $mime)) {
        return 'Не удалось обработать изображение. Нужно расширение GD на хостинге.';
    }
    $all = content_all();
    $all['photos'][$slot] = $name;
    if ($slot === 'og') {
        @copy($dest, dirname(__DIR__) . '/assets/images/og.jpg');
    }
    if (!content_save($all)) {
        return 'Фото сохранено, но не записался список файлов.';
    }
    return '';
}

function admin_write_jpeg(string $src, string $dest, string $mime): bool
{
    if (!function_exists('imagecreatetruecolor')) {
        return move_uploaded_file($src, $dest);
    }
    $im = match ($mime) {
        'image/jpeg' => @imagecreatefromjpeg($src),
        'image/png' => @imagecreatefrompng($src),
        'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($src) : false,
        default => false,
    };
    if ($im === false) {
        return move_uploaded_file($src, $dest);
    }
    $w = imagesx($im);
    $h = imagesy($im);
    $max = 1920;
    if ($w > $max) {
        $nw = $max;
        $nh = (int) round($h * ($max / $w));
        $out = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($out, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($im);
        $im = $out;
    }
    $ok = imagejpeg($im, $dest, 84);
    imagedestroy($im);
    return $ok;
}
