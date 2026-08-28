<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
require __DIR__ . '/header.php';
echo $page['content'] ?? '';
if (empty($page['hide_form'])) {
    require __DIR__ . '/form.php';
}
require __DIR__ . '/footer.php';
