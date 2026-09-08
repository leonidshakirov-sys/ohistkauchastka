<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/inc/functions.php';

$crumbs = [
    ['name' => 'Главная', 'url' => '/'],
    ['name' => 'Контакты', 'url' => '/contacts/'],
];
$page = [
    'path' => '/contacts/',
    'title' => 'Контакты — Чистый Участок | расчистка и фрезеровка',
    'description' => 'Контакты Чистый Участок: ' . phone_display() . '. ' . LEGAL_NAME . ', ИНН ' . LEGAL_INN . '. Расчистка и фрезеровка участков в Москве и МО.',
    'form_title' => 'Написать нам',
    'form_lead' => 'Оставьте телефон — перезвоним и посчитаем работы по фото.',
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
                <p class="muted">Чистый Участок</p>
                <h2><?= e(LEGAL_NAME) ?></h2>
                <p>ИНН <?= e(LEGAL_INN) ?></p>
                <p>Телефон: <a class="js-phone" href="<?= e(phone_href()) ?>"><?= e(phone_display()) ?></a></p>
                <p>Регион: <?= e(AREA_SERVED) ?>, основной район — <?= e(AREA_FOCUS) ?>.</p>
                <p class="muted">Домашний адрес не публикуем. Работаем с выездом на объект, база — район Житнево.</p>
                <div class="btn-row">
                    <a class="btn btn--dark js-phone" href="<?= e(phone_href()) ?>">Позвонить</a>
                    <a class="btn btn--primary js-cta-calculate" href="#lead-form">Получить расчёт</a>
                </div>
            </article>
            <div>
                <?= picture('hero', 'Выезд на расчистку и фрезеровку участков по Московской области', [640, 960, 1280], '100vw', ['width' => 960, 'height' => 540]) ?>
            </div>
        </div>
    </div>
</section>
<?php
$page['content'] = ob_get_clean();
require dirname(__DIR__) . '/inc/layout.php';
