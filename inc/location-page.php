<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$slug = $citySlug ?? '';
$city = city($slug);
if (!$city) {
    http_response_code(404);
    require dirname(__DIR__) . '/404.php';
    return;
}

$crumbs = [
    ['name' => 'Главная', 'url' => '/'],
    ['name' => 'География', 'url' => '/locations/'],
    ['name' => $city['name'], 'url' => city_url($slug)],
];

$ctaVariants = [
    'south-near' => 'Ближний юг области удобен для выезда: пришлите фото — посчитаем расчистку без лишних обещаний.',
    'south' => 'На юге чаще встречаются протяжённые земли: для расчёта важны площадь и характер зарослей.',
    'east' => 'Восточное направление — от плотной застройки до открытых земель. Покажите въезд и участок на фото.',
    'east-south' => 'Юго-восток области: поля, дачи и промка. Оценка только по конкретному объекту.',
    'west' => 'Запад области часто с рельефом и ограниченным подъездом — это нужно видеть на снимках.',
    'north' => 'Север области: дачи, частный сектор и городские окраины. Напишите населённый пункт точно.',
];

$page = [
    'path' => city_url($slug),
    'title' => $city['title'],
    'description' => $city['description'],
    'robots' => !empty($city['indexable']) ? 'index,follow' : 'noindex,follow',
    'form_title' => $city['cta'],
    'form_lead' => 'Фото, площадь, населённый пункт и короткий комментарий — этого достаточно для предварительной оценки.',
    'form_service' => 'Расчистка участка',
    'ld' => array_values(array_filter([
        org_ld(),
        breadcrumbs_ld($crumbs),
        !empty($city['indexable']) ? faq_ld($city['faq']) : null,
        service_ld(
            'Расчистка участков ' . $city['prep'],
            city_url($slug),
            'Расчистка заросших участков и территорий ' . $city['prep'] . ' трактором с мульчером.'
        ),
    ])),
];

$neighbors = [];
foreach ($city['neighbors'] as $n) {
    $nc = city($n);
    if ($nc) {
        $neighbors[] = $nc;
    }
}

ob_start();
?>
<section class="page-hero">
    <div class="wrap">
        <?= breadcrumbs_html($crumbs) ?>
        <h1><?= e($city['h1']) ?></h1>
        <p class="lead"><?= e($city['lead']) ?></p>
        <div class="btn-row">
            <a class="btn btn--primary js-cta-calculate" href="#lead-form"><?= e($city['cta']) ?></a>
            <a class="btn btn--dark js-phone" href="<?= e(phone_href()) ?>"><?= e(PHONE_DISPLAY) ?></a>
        </div>
    </div>
</section>
<section class="section">
    <div class="wrap">
        <div class="cards-2" style="align-items:center">
            <div class="prose">
                <p><?= e($city['local']) ?></p>
                <?php if (!empty($city['indexable'])): ?>
                    <p><?= e($ctaVariants[$city['cluster']] ?? 'Пришлите фотографии участка — предварительно оценим объём работ и возможность заезда техники.') ?></p>
                <?php endif; ?>
            </div>
            <?= picture('equipment', 'Расчистка территорий трактором с мульчером ' . $city['prep'], [640, 960, 1280], '(max-width: 980px) 100vw, 520px', ['width' => 960, 'height' => 540]) ?>
        </div>
    </div>
</section>
<section class="section section--alt">
    <div class="wrap">
        <h2>Какие объекты берём <?= e($city['prep']) ?></h2>
        <div class="cards-4">
            <?php foreach ($city['objects'] as $obj): ?>
                <article class="card"><h3><?= e($obj) ?></h3><p>Оценка по фото и подъезду. Если техника может заехать, согласуем вид работ и дату.</p></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php if (!empty($city['indexable'])): ?>
<section class="section">
    <div class="wrap wrap--text prose">
        <h2><?= e($city['h1_mulcher']) ?></h2>
        <?php require __DIR__ . '/city-article.php'; ?>
        <h2>Как заказать расчистку <?= e($city['prep']) ?></h2>
        <p>Позвоните <?= e(PHONE_DISPLAY) ?> или заполните форму. Нужны фотографии или видео территории, примерная площадь, адрес или населённый пункт и короткое описание: высокая трава, кустарник, поросль, подготовка к стройке или большая площадь. Стоимость <?= e($city['prep']) ?> не публикуется списком — она зависит от состояния конкретного участка.</p>
        <p>После расчистки землю можно готовить к следующему этапу. Связанные услуги: <a href="<?= e(url_path('/rascistka-uchastkov/')) ?>">расчистка участков</a>, <a href="<?= e(url_path('/mulchirovanie/')) ?>">мульчирование</a>, <a href="<?= e(url_path('/frezerovka/')) ?>">фрезеровка</a>.</p>
    </div>
</section>
<?php else: ?>
<section class="section">
    <div class="wrap wrap--text prose">
        <p>Страница направления <?= e($city['name']) ?> опубликована как часть географии работ. Развёрнутый уникальный текст по этому округу ещё наполняется, поэтому страница пока не предлагается к индексации. На расчёт это не влияет: заявка с фотографиями участка обрабатывается так же, как с других страниц.</p>
        <p>Нужна расчистка <?= e($city['prep']) ?> — <a href="#lead-form">отправьте фото</a> или позвоните <?= e(PHONE_DISPLAY) ?>. Услуги: <a href="<?= e(url_path('/rascistka-uchastkov/')) ?>">расчистка</a>, <a href="<?= e(url_path('/mulchirovanie/')) ?>">мульчирование</a>, <a href="<?= e(url_path('/frezerovka/')) ?>">фрезеровка</a>.</p>
    </div>
</section>
<?php endif; ?>
<?php if ($neighbors): ?>
<section class="section section--alt">
    <div class="wrap">
        <h2>Соседние направления</h2>
        <div class="cities">
            <?php foreach ($neighbors as $n): ?>
                <a href="<?= e(url_path(city_url($n['slug']))) ?>"><?= e($n['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?php
if (!empty($city['indexable'])) {
    $faq = $city['faq'];
    $faqTitle = 'Вопросы по работам ' . $city['prep'];
    require __DIR__ . '/faq.php';
}
$page['content'] = ob_get_clean();
require __DIR__ . '/layout.php';
