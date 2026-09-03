<?php
declare(strict_types=1);
/** @var array $page */
$formTitle = $page['form_title'] ?? 'Получите расчёт стоимости';
$formLead = $page['form_lead'] ?? 'Пришлите информацию об участке — предварительно оценим объём работ.';
$formService = $page['form_service'] ?? '';
[$formTs, $formSig] = form_token();
$services = [
    'Расчистка участка',
    'Мульчирование',
    'Фрезеровка',
    'Большая территория',
    'Другое',
];
?>
<section class="section section--form" id="lead-form">
    <div class="wrap wrap--narrow">
        <div class="form-card">
            <h2><?= e($formTitle) ?></h2>
            <p class="lead"><?= e($formLead) ?></p>
            <form class="lead-form js-lead-form" method="post" action="<?= e(url_path('/api/send-lead.php')) ?>" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="ts" value="<?= e($formTs) ?>">
                <input type="hidden" name="sig" value="<?= e($formSig) ?>">
                <input type="hidden" name="page_url" value="<?= e(abs_url($page['path'] ?? current_path())) ?>">
                <input type="hidden" name="utm_source" value="">
                <input type="hidden" name="utm_medium" value="">
                <input type="hidden" name="utm_campaign" value="">
                <input type="hidden" name="utm_content" value="">
                <input type="hidden" name="utm_term" value="">
                <div class="hp" aria-hidden="true">
                    <label>Не заполняйте <input type="text" name="hp_field" tabindex="-1" autocomplete="off"></label>
                </div>
                <div class="grid-2">
                    <label class="field">
                        <span>Имя</span>
                        <input type="text" name="name" maxlength="80" autocomplete="name" placeholder="Как к вам обращаться">
                    </label>
                    <label class="field">
                        <span>Телефон*</span>
                        <input type="tel" name="phone" required maxlength="22" autocomplete="tel" inputmode="tel" placeholder="+7 916 000-00-00">
                    </label>
                </div>
                <div class="grid-2">
                    <label class="field">
                        <span>Населённый пункт</span>
                        <input type="text" name="place" maxlength="120" placeholder="Город, посёлок или округ">
                    </label>
                    <label class="field">
                        <span>Площадь</span>
                        <input type="text" name="area" maxlength="40" placeholder="Например: 15 соток">
                    </label>
                </div>
                <label class="field">
                    <span>Услуга</span>
                    <select name="service">
                        <option value="">Выберите услугу</option>
                        <?php foreach ($services as $s): ?>
                            <option value="<?= e($s) ?>"<?= $formService === $s ? ' selected' : '' ?>><?= e($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">
                    <span>Описание</span>
                    <textarea name="comment" rows="4" maxlength="2000" placeholder="Что растёт на участке, подъезд, задача"></textarea>
                </label>
                <label class="field field--file">
                    <span>Фото участка</span>
                    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                    <small>JPG, PNG или WEBP, до 5 файлов, каждый не больше 8 МБ</small>
                </label>
                <label class="check">
                    <input type="checkbox" name="consent" value="1" required>
                    <span>Я согласен на обработку персональных данных и принимаю <a href="<?= e(url_path('/privacy/')) ?>">Политику конфиденциальности</a> и <a href="<?= e(url_path('/consent/')) ?>">Согласие на обработку ПДн</a>.</span>
                </label>
                <button class="btn btn--primary btn--lg btn--block" type="submit">Получить расчёт</button>
                <p class="form-note">Или позвоните: <a class="js-phone" href="<?= e(phone_href()) ?>"><?= e(PHONE_DISPLAY) ?></a></p>
                <p class="form-status" role="status" aria-live="polite" hidden></p>
            </form>
        </div>
    </div>
</section>
