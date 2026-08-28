<?php
declare(strict_types=1);
?>
</main>
<footer class="footer">
    <div class="wrap">
        <div class="footer__grid">
            <div>
                <p class="footer__brand"><?= e(BRAND_NAME) ?></p>
                <p><?= e(LEGAL_NAME) ?></p>
                <p>ИНН <?= e(LEGAL_INN) ?></p>
                <p><a class="js-phone footer__phone" href="<?= e(phone_href()) ?>"><?= e(PHONE_DISPLAY) ?></a></p>
                <p class="muted">Расчистка участков, мульчирование и фрезеровка в Московской области.</p>
            </div>
            <div>
                <p class="footer__h">Услуги</p>
                <ul>
                    <?php foreach (services_nav() as $item): ?>
                        <li><a href="<?= e(url_path($item['url'])) ?>"><?= e($item['name']) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="<?= e(url_path('/contacts/')) ?>">Контакты</a></li>
                </ul>
            </div>
            <div>
                <p class="footer__h">Информация</p>
                <ul>
                    <li><a href="<?= e(url_path('/locations/')) ?>">География работ</a></li>
                    <li><a href="<?= e(url_path('/privacy/')) ?>">Политика конфиденциальности</a></li>
                    <li><a href="<?= e(url_path('/consent/')) ?>">Согласие на обработку персональных данных</a></li>
                </ul>
            </div>
        </div>
        <p class="footer__copy">© <?= (int) date('Y') ?> <?= e(LEGAL_NAME) ?></p>
    </div>
</footer>
<div class="mobile-bar" role="navigation" aria-label="Быстрые действия">
    <a class="mobile-bar__call js-phone" href="<?= e(phone_href()) ?>">Позвонить</a>
    <a class="mobile-bar__calc js-cta-calculate" href="#lead-form">Рассчитать</a>
</div>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
