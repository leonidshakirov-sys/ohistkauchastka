<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/inc/functions.php';
$place = local_by_slug('belye-stolby');
if ($place === null) { require dirname(__DIR__) . '/404.php'; exit; }
require dirname(__DIR__) . '/inc/local-page.php';
