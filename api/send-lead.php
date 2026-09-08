<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'method']);
    exit;
}

require_once dirname(__DIR__) . '/inc/settings.php';

$configFile = dirname(__DIR__) . '/config.php';
if (!is_file($configFile)) {
    http_response_code(503);
    echo json_encode(['ok' => false, 'error' => 'not_configured']);
    exit;
}
require $configFile;

if (
    !defined('TELEGRAM_BOT_TOKEN') || !defined('TELEGRAM_CHAT_ID') ||
    TELEGRAM_BOT_TOKEN === '' || TELEGRAM_CHAT_ID === '' ||
    str_contains((string) TELEGRAM_BOT_TOKEN, 'ВСТАВЬТЕ') ||
    str_contains((string) TELEGRAM_CHAT_ID, 'ВСТАВЬТЕ')
) {
    http_response_code(503);
    echo json_encode(['ok' => false, 'error' => 'not_configured']);
    exit;
}

$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
if (!rate_allow($ip) || rate_too_soon_success($ip)) {
    http_response_code(429);
    echo json_encode(['ok' => false, 'error' => 'rate']);
    exit;
}

$honeypot = trim((string) ($_POST['hp_field'] ?? $_POST['website'] ?? ''));
if ($honeypot !== '') {
    echo json_encode(['ok' => true]);
    exit;
}

$ts = (string) ($_POST['ts'] ?? '');
$sig = (string) ($_POST['sig'] ?? '');
$expected = hash_hmac('sha256', $ts, FORM_SALT);
if ($ts === '' || !hash_equals($expected, $sig) || abs(time() - (int) $ts) > 86400) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'token']);
    exit;
}

if (empty($_POST['consent'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'consent']);
    exit;
}

$phoneRaw = trim((string) ($_POST['phone'] ?? ''));
$phone = normalize_phone($phoneRaw);
if ($phone === null) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'phone']);
    exit;
}

$name = clip((string) ($_POST['name'] ?? ''), 80);
$place = clip((string) ($_POST['place'] ?? ''), 120);
$area = clip((string) ($_POST['area'] ?? ''), 40);
$service = clip((string) ($_POST['service'] ?? ''), 60);
$comment = clip((string) ($_POST['comment'] ?? ''), 2000);
$pageUrl = clip((string) ($_POST['page_url'] ?? ''), 300);
$utmSource = clip((string) ($_POST['utm_source'] ?? ''), 80);
$utmMedium = clip((string) ($_POST['utm_medium'] ?? ''), 80);
$utmCampaign = clip((string) ($_POST['utm_campaign'] ?? ''), 120);
$utmContent = clip((string) ($_POST['utm_content'] ?? ''), 120);
$utmTerm = clip((string) ($_POST['utm_term'] ?? ''), 80);

$now = new DateTimeImmutable('now', new DateTimeZone('Europe/Moscow'));
$text = "НОВАЯ ЗАЯВКА — РАСЧИСТКА\n\n"
    . "Имя: " . dash($name) . "\n"
    . "Телефон: " . $phone . "\n"
    . "Населённый пункт: " . dash($place) . "\n"
    . "Площадь: " . dash($area) . "\n"
    . "Услуга: " . dash($service) . "\n"
    . "Описание: " . dash($comment) . "\n"
    . "URL страницы: " . dash($pageUrl) . "\n"
    . "UTM Source: " . dash($utmSource) . "\n"
    . "UTM Medium: " . dash($utmMedium) . "\n"
    . "UTM Campaign: " . dash($utmCampaign) . "\n"
    . "UTM Content: " . dash($utmContent) . "\n"
    . "UTM Term: " . dash($utmTerm) . "\n"
    . "Дата: " . $now->format('d.m.Y') . "\n"
    . "Время: " . $now->format('H:i:s') . "\n"
    . "IP: " . $ip;

$photos = collect_photos();
$msg = telegram('sendMessage', [
    'chat_id' => TELEGRAM_CHAT_ID,
    'text' => $text,
]);
if (!$msg['ok']) {
    http_response_code(502);
    echo json_encode(['ok' => false, 'error' => 'telegram']);
    exit;
}
rate_mark_success($ip);

if ($photos) {
    if (count($photos) === 1) {
        telegram_file('sendPhoto', $photos[0], [
            'chat_id' => TELEGRAM_CHAT_ID,
            'caption' => 'Фото участка · ' . $phone,
        ]);
    } else {
        $media = [];
        $files = [];
        foreach ($photos as $i => $photo) {
            $attach = 'photo' . $i;
            $item = [
                'type' => 'photo',
                'media' => 'attach://' . $attach,
            ];
            if ($i === 0) {
                $item['caption'] = 'Фото участка · ' . $phone;
            }
            $media[] = $item;
            $files[$attach] = $photo;
        }
        telegram_media_group($media, $files);
    }
}

echo json_encode(['ok' => true]);
exit;

function clip(string $s, int $max): string
{
    $s = trim(preg_replace('/\s+/u', ' ', $s) ?? $s);
    if (function_exists('mb_substr')) {
        return mb_substr($s, 0, $max);
    }
    return substr($s, 0, $max);
}

function dash(string $s): string
{
    return $s === '' ? '—' : $s;
}

function normalize_phone(string $raw): ?string
{
    $d = preg_replace('/\D+/', '', $raw) ?? '';
    if (strlen($d) === 11 && ($d[0] === '7' || $d[0] === '8')) {
        return '+7' . substr($d, 1);
    }
    if (strlen($d) === 10) {
        return '+7' . $d;
    }
    return null;
}

function rate_allow(string $ip): bool
{
    $dir = dirname(__DIR__) . '/inc/storage/rate';
    if (!is_dir($dir) && !mkdir($dir, 0750, true) && !is_dir($dir)) {
        return true;
    }
    $file = $dir . '/' . hash('sha256', $ip) . '.json';
    $now = time();
    $data = ['hits' => [], 'ok_at' => 0];
    if (is_file($file)) {
        $raw = json_decode((string) file_get_contents($file), true);
        if (is_array($raw)) {
            $data = $raw + $data;
        }
    }
    $hits = array_values(array_filter($data['hits'] ?? [], static fn ($t) => ($now - (int) $t) < 600));
    if (count($hits) >= 20) {
        return false;
    }
    $hits[] = $now;
    $data['hits'] = $hits;
    file_put_contents($file, json_encode($data), LOCK_EX);
    return true;
}

function rate_mark_success(string $ip): void
{
    $dir = dirname(__DIR__) . '/inc/storage/rate';
    $file = $dir . '/' . hash('sha256', $ip) . '.json';
    $data = ['hits' => [], 'ok_at' => time()];
    if (is_file($file)) {
        $raw = json_decode((string) file_get_contents($file), true);
        if (is_array($raw)) {
            $data = $raw + $data;
        }
    }
    $data['ok_at'] = time();
    file_put_contents($file, json_encode($data), LOCK_EX);
}

function rate_too_soon_success(string $ip): bool
{
    $file = dirname(__DIR__) . '/inc/storage/rate/' . hash('sha256', $ip) . '.json';
    if (!is_file($file)) {
        return false;
    }
    $raw = json_decode((string) file_get_contents($file), true);
    $okAt = (int) ($raw['ok_at'] ?? 0);
    return $okAt > 0 && (time() - $okAt) < 45;
}

function collect_photos(): array
{
    if (empty($_FILES['photos'])) {
        return [];
    }
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];
    $out = [];
    $names = $_FILES['photos']['name'] ?? [];
    $tmps = $_FILES['photos']['tmp_name'] ?? [];
    $errs = $_FILES['photos']['error'] ?? [];
    $sizes = $_FILES['photos']['size'] ?? [];
    if (!is_array($names)) {
        $names = [$names];
        $tmps = [$tmps];
        $errs = [$errs];
        $sizes = [$sizes];
    }
    $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
    $n = min(count($tmps), UPLOAD_MAX_FILES);
    for ($i = 0; $i < $n; $i++) {
        if ((int) $errs[$i] !== UPLOAD_ERR_OK) {
            continue;
        }
        if ((int) $sizes[$i] <= 0 || (int) $sizes[$i] > UPLOAD_MAX_BYTES) {
            continue;
        }
        $tmp = $tmps[$i];
        if (!is_uploaded_file($tmp)) {
            continue;
        }
        $mime = $finfo ? (string) finfo_file($finfo, $tmp) : (string) (mime_content_type($tmp) ?: '');
        if (!isset($allowed[$mime])) {
            continue;
        }
        $out[] = [
            'path' => $tmp,
            'name' => 'photo-' . ($i + 1) . '.' . $allowed[$mime],
            'mime' => $mime,
        ];
    }
    if ($finfo) {
        finfo_close($finfo);
    }
    return $out;
}

function telegram(string $method, array $params): array
{
    return telegram_request($method, $params, []);
}

function telegram_file(string $method, array $photo, array $params): array
{
    $params['photo'] = new CURLFile($photo['path'], $photo['mime'], $photo['name']);
    return telegram_request($method, $params, []);
}

function telegram_media_group(array $media, array $files): array
{
    $params = [
        'chat_id' => TELEGRAM_CHAT_ID,
        'media' => json_encode($media, JSON_UNESCAPED_UNICODE),
    ];
    foreach ($files as $field => $photo) {
        $params[$field] = new CURLFile($photo['path'], $photo['mime'], $photo['name']);
    }
    return telegram_request('sendMediaGroup', $params, []);
}

function telegram_request(string $method, array $params, array $extra): array
{
    $url = 'https://api.telegram.org/bot' . TELEGRAM_BOT_TOKEN . '/' . $method;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $params,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT => 25,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
    ]);
    $raw = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($raw === false) {
        log_tg($method, $code, $err);
        return ['ok' => false];
    }
    $json = json_decode($raw, true);
    if (!is_array($json) || empty($json['ok'])) {
        log_tg($method, $code, $raw);
        return ['ok' => false];
    }
    return $json;
}

function log_tg(string $method, int $code, string $body): void
{
    $dir = dirname(__DIR__) . '/inc/storage';
    if (!is_dir($dir)) {
        return;
    }
    $line = date('c') . " {$method} HTTP{$code} " . substr($body, 0, 500) . "\n";
    @file_put_contents($dir . '/telegram.log', $line, FILE_APPEND | LOCK_EX);
}
