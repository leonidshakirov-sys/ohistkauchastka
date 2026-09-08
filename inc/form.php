<?php
declare(strict_types=1);
/** @var array $page */
$formTitle = $page['form_title'] ?? 'Получите расчёт стоимости';
$formLead = $page['form_lead'] ?? 'Пришлите фото, площадь и адрес — предварительно рассчитаем стоимость.';
$formService = $page['form_service'] ?? '';
[$formTs, $formSig] = form_token();
$services = [
    'Расчистка',
    'Фрезеровка',
    'Расчистка + фрезеровка',
    'Нужна консультация',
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
                <label class="field">
                    <span>Населённый пункт</span>
                    <input type="text" name="place" maxlength="120" placeholder="Домодедово, Житнево или другой адрес">
                </label>
                <label class="field">
                    <span>Что требуется</span>
                    <select name="service">
                        <option value="">Выберите задачу</option>
                        <?php foreach ($services as $s): ?>
                            <option value="<?= e($s) ?>"<?= $formService === $s ? ' selected' : '' ?>><?= e($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">
                    <span>Комментарий</span>
                    <textarea name="comment" rows="3" maxlength="2000" placeholder="Площадь, что на участке, удобное время"></textarea>
                </label>
                <label class="field field--file">
                    <span>Фото участка</span>
                    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                    <small>По фото предварительный расчёт точнее. До 5 файлов, до 8 МБ каждый.</small>
                </label>
                <label class="check">
                    <input type="checkbox" name="consent" value="1" required>
                    <span>Я согласен с <a href="<?= e(url_path('/privacy-policy/')) ?>">политикой конфиденциальности</a> и обработкой персональных данных.</span>
                </label>
                <button class="btn btn--primary btn--lg btn--block" type="submit">Получить расчёт</button>
                <p class="form-note">Или позвоните: <a class="js-phone" href="<?= e(phone_href()) ?>"><?= e(phone_display()) ?></a></p>
                <p class="form-status" role="status" aria-live="polite" hidden></p>
            </form>
        </div>
    </div>
</section>
