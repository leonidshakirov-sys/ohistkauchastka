<?php
declare(strict_types=1);
admin_boot();
$adminOn = admin_logged_in();
$adminMsg = (string) ($_SESSION['admin_flash'] ?? '');
$adminOk = !empty($_SESSION['admin_flash_ok']);
unset($_SESSION['admin_flash'], $_SESSION['admin_flash_ok']);
?>
<div class="admin-bar<?= $adminOn ? ' is-on' : '' ?>">
    <div class="admin-bar__inner">
        <strong class="admin-bar__title">Админ-панель</strong>
        <?php if ($adminOn): ?>
            <span class="admin-bar__ok">Вы вошли</span>
            <a href="<?= e(url_path('/admin/')) ?>">Тексты и фото</a>
            <a href="<?= e(url_path('/admin/')) ?>#photos">Заменить фото</a>
            <form class="admin-bar__out" method="post" action="<?= e(url_path('/admin/')) ?>">
                <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
                <input type="hidden" name="action" value="logout">
                <button type="submit">Выйти</button>
            </form>
        <?php else: ?>
            <form class="admin-bar__login" method="post" action="<?= e(url_path('/admin/')) ?>" autocomplete="on">
                <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
                <input type="hidden" name="action" value="login">
                <input type="hidden" name="back" value="<?= e(current_path()) ?>">
                <label class="admin-bar__sr"><span>Логин</span> <input type="text" name="login" value="admin" placeholder="Логин" autocomplete="username"></label>
                <label class="admin-bar__sr"><span>Пароль</span> <input type="password" name="password" placeholder="Пароль" autocomplete="current-password"></label>
                <button type="submit">Войти</button>
            </form>
        <?php endif; ?>
    </div>
    <?php if ($adminMsg !== ''): ?>
        <p class="admin-bar__msg<?= $adminOk ? ' is-ok' : ' is-err' ?>"><?= e($adminMsg) ?></p>
    <?php endif; ?>
</div>
