<?php
declare(strict_types=1);
/** @var array $place */
$crumbs = [
    ['name' => 'Главная', 'url' => '/'],
    ['name' => $place['name'], 'url' => local_url($place['slug'])],
];
$faq = [
    [
        'q' => 'Выезжаете ли вы ' . $place['prep'] . '?',
        'a' => 'Да. База рядом с Житнево, ' . $place['name'] . ' — в зоне регулярных выездов по Домодедовскому округу. Нужны фото, площадь и адрес.',
    ],
    [
        'q' => 'Какие услуги доступны ' . $place['prep'] . '?',
        'a' => 'Расчистка заросшего участка мульчером и фрезеровка почвы. Можно заказать по отдельности или вместе, если грунт позволяет.',
    ],
    [
        'q' => 'Какой минимальный заказ ' . $place['prep'] . '?',
        'a' => 'Минимальный заказ ' . min_order_text() . '. Точная стоимость — по состоянию участка и расстоянию.',
    ],
];
$page = [
    'path' => local_url($place['slug']),
    'title' => $place['title'],
    'description' => $place['description'],
    'form_title' => 'Расчёт работ ' . $place['prep'],
    'form_lead' => $place['name'] . ': пришлите фото, площадь и адрес.',
    'form_service' => 'Расчистка + фрезеровка',
    'ld' => [
        org_ld(),
        service_ld('Расчистка и фрезеровка ' . $place['prep'], local_url($place['slug']), $place['lead']),
        faq_ld($faq),
        breadcrumbs_ld($crumbs),
    ],
];
ob_start();
?>
<section class="page-hero">
    <div class="wrap">
        <?= breadcrumbs_html($crumbs) ?>
        <h1><?= e($place['h1']) ?></h1>
        <p class="lead"><?= e($place['lead']) ?></p>
        <p class="hero__price">Минимальный заказ <?= e(min_order_text()) ?></p>
    </div>
</section>
<section class="section">
    <div class="wrap prose">
        <?= picture('hero', 'Расчистка и фрезеровка участков ' . $place['prep'] . ' компактным трактором', [640, 960, 1280], '100vw', ['width' => 1280, 'height' => 720]) ?>
        <p><?= e($place['local']) ?></p>
        <p><?= e($place['angle']) ?></p>
        <div class="duo duo--mini">
            <article class="card">
                <h2>Расчистка <?= e($place['prep']) ?></h2>
                <p>Покос высокой травы, борщевика и бурьяна, расчистка заросшего участка, мульчирование растительности.</p>
                <a href="<?= e(url_path('/raschistka-uchastkov/')) ?>">Подробнее о расчистке</a>
            </article>
            <article class="card">
                <h2>Фрезеровка <?= e($place['prep']) ?></h2>
                <p>Фрезерование почвы, культивация, рыхление, подготовка под газон и огород после расчистки.</p>
                <a href="<?= e(url_path('/frezerovka-uchastka/')) ?>">Подробнее о фрезеровке</a>
            </article>
        </div>
        <div class="btn-row">
            <a class="btn btn--primary js-cta-calculate" href="#lead-form" data-service="Расчистка + фрезеровка">Получить расчёт</a>
            <a class="btn btn--dark js-phone" href="<?= e(phone_href()) ?>"><?= e(phone_display()) ?></a>
        </div>
        <h2>Соседние населённые пункты</h2>
        <div class="chips">
            <?php foreach ($place['neighbors'] as $slug): ?>
                <?php $n = local_by_slug($slug); if (!$n) { continue; } ?>
                <a href="<?= e(url_path(local_url($slug))) ?>"><?= e($n['name']) ?></a>
            <?php endforeach; ?>
        </div>
        <div class="faq">
            <?php foreach ($faq as $item): ?>
                <details class="faq__item"><summary><?= e($item['q']) ?></summary><p><?= e($item['a']) ?></p></details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php
$page['content'] = ob_get_clean();
require __DIR__ . '/layout.php';
