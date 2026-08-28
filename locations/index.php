<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/functions.php';

$crumbs = [
    ['name' => 'Главная', 'url' => '/'],
    ['name' => 'География работ', 'url' => '/locations/'],
];
$page = [
    'path' => '/locations/',
    'title' => 'Расчистка участков по городам Московской области',
    'description' => 'География работ: расчистка участков трактором с мульчером в городах Московской области. Выберите направление и отправьте участок на расчёт.',
    'form_title' => 'Расчёт по вашему населённому пункту',
    'form_lead' => 'Укажите город в заявке и пришлите фото территории.',
    'ld' => [org_ld(), breadcrumbs_ld($crumbs)],
];
ob_start();
?>
<section class="page-hero">
    <div class="wrap">
        <?= breadcrumbs_html($crumbs) ?>
        <h1>Расчистка участков по Московской области</h1>
        <p class="lead">Выезжаем на частные, коммерческие и производственные объекты. Откройте страницу города, чтобы отправить заявку с привязкой к направлению.</p>
    </div>
</section>
<section class="section">
    <div class="wrap">
        <div class="cities">
            <?php foreach (cities() as $c): ?>
                <a href="<?= e(url_path(city_url($c['slug']))) ?>"><?= e($c['name']) ?></a>
            <?php endforeach; ?>
        </div>
        <p class="muted" style="margin-top:24px">Не нашли населённый пункт в списке — укажите его в заявке. Работаем по Москве и Московской области при наличии подъезда для техники.</p>
    </div>
</section>
<?php
$page['content'] = ob_get_clean();
require __DIR__ . '/../inc/layout.php';
