<?php
declare(strict_types=1);
http_response_code(404);
require_once __DIR__ . '/inc/functions.php';
$page = [
    'path' => current_path(),
    'title' => 'Страница не найдена | Чистый Участок',
    'description' => 'Страница не найдена. Расчистка и фрезеровка участков в Москве и Московской области.',
    'robots' => 'noindex,follow',
    'form_title' => 'Нужен расчёт работ?',
    'form_lead' => 'Оставьте заявку — посчитаем расчистку или фрезеровку по фото.',
    'ld' => [org_ld()],
];
ob_start();
?>
<section class="error-page">
    <div class="wrap wrap--text">
        <p class="muted">Ошибка 404</p>
        <h1>Такой страницы нет</h1>
        <p>Перейдите <a href="<?= e(url_path('/')) ?>">на главную</a>, к <a href="<?= e(url_path('/raschistka-uchastkov/')) ?>">расчистке</a>, <a href="<?= e(url_path('/frezerovka-uchastka/')) ?>">фрезеровке</a> или <a href="<?= e(url_path('/contacts/')) ?>">контактам</a>.</p>
        <div class="btn-row" style="justify-content:center">
            <a class="btn btn--primary" href="<?= e(url_path('/')) ?>">На главную</a>
            <a class="btn btn--dark js-phone" href="<?= e(phone_href()) ?>"><?= e(phone_display()) ?></a>
        </div>
    </div>
</section>
<?php
$page['content'] = ob_get_clean();
require __DIR__ . '/inc/layout.php';
