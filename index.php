<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/functions.php';

$faq = home_faq();
$page = [
    'path' => '/',
    'title' => 'Расчистка и фрезеровка участков в Москве и МО | Чистый Участок',
    'description' => 'Расчистка заросших участков, покос высокой травы и борщевика трактором с мульчером. Фрезеровка и культивация почвы. Москва и Московская область. Расчёт по фото.',
    'form_title' => 'Получите расчёт по фото',
    'form_lead' => 'Пришлите фото + площадь + адрес — предварительно рассчитаем стоимость.',
    'ld' => [
        org_ld(),
        faq_ld($faq),
        service_ld(
            'Расчистка участков трактором с мульчером',
            '/raschistka-uchastkov/',
            'Покос высокой травы, борщевика и бурьяна, расчистка заросших участков и мульчирование растительности.'
        ),
        service_ld(
            'Фрезеровка и подготовка почвы',
            '/frezerovka-uchastka/',
            'Фрезеровка участка, культивация, рыхление земли и подготовка под газон, огород и благоустройство.'
        ),
    ],
];

$works = [
    ['t' => 'Высокая трава', 'd' => 'Механизированный покос там, где обычная косилка уже не справляется.'],
    ['t' => 'Борщевик', 'd' => 'Покос и измельчение борщевика, если техника может безопасно заехать на участок.'],
    ['t' => 'Бурьян', 'd' => 'Убираем плотные заросли сорняков и оставляем измельчённую массу на месте.'],
    ['t' => 'Заросший участок', 'd' => 'Расчистка территории, которая несколько сезонов стояла без ухода.'],
    ['t' => 'Мелкая поросль', 'd' => 'Удаляем мелкую поросль и кустарник в пределах возможностей мульчера.'],
    ['t' => 'Мульчирование', 'd' => 'Растительность измельчается во время прохода — без вывоза каждого стебля.'],
    ['t' => 'Фрезеровка земли', 'd' => 'Фрезерование почвы трактором: рыхлим слой под дальнейшую работу с участком.'],
    ['t' => 'Культивация', 'd' => 'Обработка земли после расчистки или на участке с плотной дерниной.'],
    ['t' => 'Рыхление почвы', 'd' => 'Делаем грунт доступным для газона, грядок и посадок.'],
    ['t' => 'Подготовка под газон', 'd' => 'После покоса и фрезеровки участок проще ровнять и засевать.'],
    ['t' => 'Подготовка под огород', 'd' => 'Рыхлая обработанная почва под грядки и посадки, если грунт позволяет.'],
    ['t' => 'После расчистки', 'd' => 'Сначала мульчер, затем фреза — когда участок и грунт готовы ко второму проходу.'],
];

ob_start();
?>
<section class="hero">
    <div class="wrap hero__grid">
        <div>
            <p class="hero__brand"><?= e(t('home.brand')) ?></p>
            <h1><?= e(t('home.h1')) ?></h1>
            <p class="lead"><?= e(t('home.lead')) ?></p>
            <p class="hero__price">Минимальный заказ <?= e(min_order_text()) ?></p>
            <?= list_html(t_lines('home.checks'), 'checks') ?>
            <div class="btn-row">
                <a class="btn btn--primary btn--lg js-cta-calculate" href="#lead-form" data-service="Расчистка">Рассчитать расчистку</a>
                <a class="btn btn--orange btn--lg js-cta-calculate" href="#lead-form" data-service="Фрезеровка">Рассчитать фрезеровку</a>
                <a class="btn btn--ghost btn--lg js-phone" href="<?= e(phone_href()) ?>"><?= e(phone_display()) ?></a>
            </div>
        </div>
        <div class="hero__photo">
            <?= picture('hero', 'Компактный трактор с мульчером Peruzzo FOX на заросшем участке: виден результат после прохода', [640, 960, 1280, 1920], '(max-width: 980px) 100vw, 560px', ['lazy' => false, 'priority' => true, 'width' => 1280, 'height' => 720]) ?>
        </div>
    </div>
</section>

<section class="section" id="uslugi">
    <div class="wrap">
        <h2><?= e(t('home.services_h2')) ?></h2>
        <p class="lead"><?= e(t('home.services_lead')) ?></p>
        <div class="duo">
            <article class="duo__card">
                <div class="duo__img"><?= picture('hero', 'Компактный трактор и зелёный мульчер Peruzzo FOX на расчистке высокой травы', [640, 960, 1280], '(max-width: 980px) 100vw, 560px', ['width' => 960, 'height' => 540]) ?></div>
                <div class="duo__body">
                    <h3><?= e(t('home.clear_h3')) ?></h3>
                    <?= list_html(t_lines('home.clear_list')) ?>
                    <a class="btn btn--primary" href="<?= e(url_path('/raschistka-uchastkov/')) ?>">Подробнее о расчистке</a>
                </div>
            </article>
            <article class="duo__card">
                <div class="duo__img"><?= picture('tractor-portrait', 'Компактный трактор для фрезеровки и обработки почвы на участке', [400, 600, 800, 1200], '(max-width: 980px) 100vw, 560px', ['width' => 800, 'height' => 600]) ?></div>
                <div class="duo__body">
                    <h3><?= e(t('home.mill_h3')) ?></h3>
                    <?= list_html(t_lines('home.mill_list')) ?>
                    <a class="btn btn--orange" href="<?= e(url_path('/frezerovka-uchastka/')) ?>">Подробнее о фрезеровке</a>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section section--alt" id="chto-mozhem">
    <div class="wrap">
        <h2><?= e(t('home.works_h2')) ?></h2>
        <div class="works">
            <?php foreach ($works as $w): ?>
                <article class="works__item">
                    <h3><?= e($w['t']) ?></h3>
                    <p><?= e($w['d']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" id="do-posle">
    <div class="wrap">
        <h2><?= e(t('home.ba_h2')) ?></h2>
        <p class="lead"><?= e(t('home.ba_lead')) ?></p>
        <div class="ba">
            <article class="ba__case">
                <p class="ba__tag">Расчистка</p>
                <div class="ba__pair">
                    <figure>
                        <?= picture('clear-before', 'До расчистки: высокая трава, бурьян и заросли на участке', [400, 640, 960], '(max-width: 980px) 50vw, 480px', ['width' => 640, 'height' => 960]) ?>
                        <figcaption>До: высокая трава, бурьян, заросли</figcaption>
                    </figure>
                    <figure>
                        <?= picture('clear-after', 'После расчистки мульчером: измельчённая растительность и очищенная территория', [400, 640, 960], '(max-width: 980px) 50vw, 480px', ['width' => 640, 'height' => 960]) ?>
                        <figcaption>После: измельчённая растительность и очищенная территория</figcaption>
                    </figure>
                </div>
            </article>
            <article class="ba__case">
                <p class="ba__tag ba__tag--soil">Фрезеровка</p>
                <div class="ba__pair">
                    <figure>
                        <?= picture('mill-before', 'До фрезеровки: плотная дернина и необработанная земля', [640, 960, 1280], '(max-width: 980px) 50vw, 480px', ['width' => 960, 'height' => 540]) ?>
                        <figcaption>До: дернина или необработанная плотная земля</figcaption>
                    </figure>
                    <figure>
                        <?= picture('mill-after', 'После фрезеровки: рыхлая обработанная почва под газон или огород', [640, 960, 1280], '(max-width: 980px) 50vw, 480px', ['width' => 960, 'height' => 540]) ?>
                        <figcaption>После: рыхлая обработанная почва</figcaption>
                    </figure>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section section--alt" id="tehnika">
    <div class="wrap">
        <div class="cards-2" style="align-items:center">
            <div>
                <h2><?= e(t('home.tech_h2')) ?></h2>
                <p><?= e(t('home.tech_p1')) ?></p>
                <p><?= e(t('home.tech_p2')) ?></p>
                <h3>Навесное оборудование</h3>
                <ul class="plain checks">
                    <li><strong>Peruzzo FOX</strong> — профессиональная мульчерная косилка для высокой травы, бурьяна, борщевика и мелкой растительности.</li>
                    <li><strong>Почвенная фреза</strong> — для рыхления и подготовки земли.</li>
                </ul>
                <ul class="params">
                    <li>компактные размеры</li>
                    <li>подходит для частных участков</li>
                    <li>удобен между строениями и деревьями</li>
                    <li>доставка на автомобильном прицепе</li>
                    <li>мобильный выезд на разные объекты</li>
                    <li>профессиональное навесное оборудование</li>
                </ul>
            </div>
            <div class="media-grid">
                <?= picture('tractor-portrait', 'Компактный трактор Kubota NeoStar — собственная техника', [400, 600, 800, 1200], '(max-width: 980px) 100vw, 360px', ['width' => 800, 'height' => 1020]) ?>
                <?= picture('mulcher-portrait', 'Навесной мульчер Peruzzo FOX крупным планом', [400, 600, 800], '(max-width: 980px) 100vw, 280px', ['width' => 600, 'height' => 800]) ?>
                <?= picture('work-side', 'Трактор с мульчером во время расчистки заросшего участка', [640, 960, 1280], '(max-width: 980px) 100vw, 360px', ['width' => 960, 'height' => 820]) ?>
            </div>
        </div>
    </div>
</section>

<section class="section" id="ceny">
    <div class="wrap wrap--text">
        <h2><?= e(t('home.price_h2')) ?></h2>
        <div class="price-box">
            <p class="hero__price">Минимальный заказ — <?= e(min_order_text()) ?></p>
            <p><?= e(t('home.price_p1')) ?></p>
            <p><?= e(t('home.price_p2')) ?></p>
            <a class="btn btn--primary js-cta-calculate" href="#lead-form">Пришлите фото + площадь + адрес — предварительно рассчитаем стоимость.</a>
        </div>
    </div>
</section>

<section class="section section--alt" id="kak-rabotaem">
    <div class="wrap">
        <h2><?= e(t('home.how_h2')) ?></h2>
        <div class="steps steps--5">
            <article class="step"><span class="num">1</span><p>Присылаете фото или видео участка.</p></article>
            <article class="step"><span class="num">2</span><p>Сообщаете площадь и адрес.</p></article>
            <article class="step"><span class="num">3</span><p>Оцениваем объём работ и стоимость.</p></article>
            <article class="step"><span class="num">4</span><p>Доставляем трактор на объект на прицепе.</p></article>
            <article class="step"><span class="num">5</span><p>Выполняем расчистку и при необходимости фрезеровку.</p></article>
        </div>
        <figure class="media-wide">
            <?= picture('equipment', 'Компактный трактор с оборудованием: техника выезжает на разные объекты', [640, 960, 1280, 1920], '100vw', ['width' => 1280, 'height' => 720]) ?>
            <figcaption class="caption">Технику привозим на автомобильном прицепе — так удобнее заезжать на частные участки по Москве и области.</figcaption>
        </figure>
    </div>
</section>

<section class="section" id="geo">
    <div class="wrap">
        <h2><?= e(t('home.geo_h2')) ?></h2>
        <p class="lead"><?= e(t('home.geo_lead')) ?></p>
        <div class="chips">
            <?php foreach (local_chips() as $chip): ?>
                <?php if ($chip['url'] !== ''): ?>
                    <a href="<?= e(url_path($chip['url'])) ?>"><?= e($chip['name']) ?></a>
                <?php else: ?>
                    <span><?= e($chip['name']) ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <p class="muted">Отдельные страницы есть у Житнево, Красного Пути, Барыбино, Гальчино, Матчино, Белых Столбов и Домодедова. По остальным населённым пунктам округа тоже выезжаем — напишите адрес в заявке.</p>
    </div>
</section>

<section class="section section--alt" id="faq">
    <div class="wrap wrap--text">
        <h2><?= e(t('home.faq_h2')) ?></h2>
        <div class="faq">
            <?php foreach ($faq as $item): ?>
                <details class="faq__item">
                    <summary><?= e($item['q']) ?></summary>
                    <p><?= e($item['a']) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php
$page['content'] = ob_get_clean();
require __DIR__ . '/inc/layout.php';
