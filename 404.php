<?php
declare(strict_types=1);
http_response_code(404);
require_once __DIR__ . '/inc/functions.php';
$page = [
    'path' => current_path(),
    'title' => 'Страница не найдена — расчистка участков',
    'description' => 'Страница не найдена. Расчистка участков трактором с мульчером в Московской области.',
    'robots' => 'noindex,follow',
    'form_title' => 'Нужна расчистка участка?',
    'form_lead' => 'Оставьте заявку — свяжемся и рассчитаем работу по фото.',
    'ld' => [org_ld()],
];
ob_start();
?>
<section class="error-page">
    <div class="wrap wrap--text">
        <p class="muted">Ошибка 404</p>
        <h1>Такой страницы нет</h1>
        <p>Проверьте адрес или перейдите к услугам: <a href="<?= e(url_path('/')) ?>">на главную</a>, <a href="<?= e(url_path('/rascistka-uchastkov/')) ?>">расчистка участков</a>, <a href="<?= e(url_path('/contacts/')) ?>">контакты</a>.</p>
        <div class="btn-row" style="justify-content:center">
            <a class="btn btn--primary" href="<?= e(url_path('/')) ?>">На главную</a>
            <a class="btn btn--dark js-phone" href="<?= e(phone_href()) ?>"><?= e(PHONE_DISPLAY) ?></a>
        </div>
    </div>
</section>
<?php
$page['content'] = ob_get_clean();
require __DIR__ . '/inc/layout.php';
