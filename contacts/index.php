<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/functions.php';

$crumbs = [
    ['name' => 'Главная', 'url' => '/'],
    ['name' => 'Контакты', 'url' => '/contacts/'],
];
$page = [
    'path' => '/contacts/',
    'title' => 'Контакты — расчистка участков в Московской области',
    'description' => 'Контакты для заказа расчистки участков: ' . PHONE_DISPLAY . '. ' . LEGAL_NAME . ', ИНН ' . LEGAL_INN . '. Москва и Московская область.',
    'form_title' => 'Получить расчёт',
    'form_lead' => 'Опишите участок и оставьте телефон — свяжемся для уточнения деталей.',
    'ld' => [org_ld(), breadcrumbs_ld($crumbs)],
];
ob_start();
?>
<section class="page-hero">
    <div class="wrap">
        <?= breadcrumbs_html($crumbs) ?>
        <h1>Контакты</h1>
    </div>
</section>
<section class="section">
    <div class="wrap">
        <div class="cards-2">
            <article class="card">
                <p class="muted">Исполнитель</p>
                <h2><?= e(LEGAL_NAME) ?></h2>
                <p>ИНН: <?= e(LEGAL_INN) ?></p>
                <p>Телефон: <a class="js-phone" href="<?= e(phone_href()) ?>"><?= e(PHONE_DISPLAY) ?></a></p>
                <p>Регион работ: <?= e(AREA_SERVED) ?></p>
                <p class="muted">Адрес офиса не публикуем. Работаем с выездом на объект.</p>
                <div class="btn-row">
                    <a class="btn btn--dark js-phone" href="<?= e(phone_href()) ?>">Позвонить</a>
                    <a class="btn btn--primary js-cta-calculate" href="#lead-form">Получить расчёт</a>
                </div>
            </article>
            <div>
                <?= picture('tractor-square', 'Собственная техника для расчистки участков', [400, 600, 800], '100vw', ['width' => 800, 'height' => 800]) ?>
            </div>
        </div>
    </div>
</section>
<?php
$page['content'] = ob_get_clean();
require __DIR__ . '/../inc/layout.php';
