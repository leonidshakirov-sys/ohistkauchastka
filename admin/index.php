<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/inc/functions.php';

admin_boot();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    if (!admin_csrf_ok()) {
        $_SESSION['admin_flash'] = 'Сессия устарела. Обновите страницу и повторите вход.';
        header('Location: ' . admin_safe_back((string) ($_POST['back'] ?? '/admin/')));
        exit;
    }

    if ($action === 'login') {
        $ok = admin_try_login(
            trim((string) ($_POST['login'] ?? '')),
            (string) ($_POST['password'] ?? '')
        );
        if ($ok) {
            header('Location: ' . admin_safe_back((string) ($_POST['back'] ?? '/admin/')));
            exit;
        }
        if (empty($_SESSION['admin_flash'])) {
            $_SESSION['admin_flash'] = 'Неверный логин или пароль.';
        }
        header('Location: ' . admin_safe_back((string) ($_POST['back'] ?? '/admin/')));
        exit;
    }

    if ($action === 'logout') {
        admin_logout();
        header('Location: ' . url_path('/'));
        exit;
    }

    if (!admin_logged_in()) {
        $_SESSION['admin_flash'] = 'Нужно войти в админ-панель.';
        header('Location: ' . url_path('/admin/'));
        exit;
    }

    if ($action === 'save_texts') {
        if (admin_save_texts($_POST)) {
            $_SESSION['admin_flash'] = 'Тексты сохранены.';
            $_SESSION['admin_flash_ok'] = 1;
        } else {
            $_SESSION['admin_flash'] = 'Не удалось записать тексты. Проверьте права на папку inc/storage.';
        }
        header('Location: ' . url_path('/admin/'));
        exit;
    }

    if ($action === 'save_photos') {
        $errors = [];
        $saved = 0;
        $files = $_FILES['photo'] ?? null;
        foreach (array_keys(photo_slots()) as $slot) {
            if (!is_array($files) || !isset($files['error'][$slot])) {
                continue;
            }
            if ((int) $files['error'][$slot] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $file = [
                'name' => (string) ($files['name'][$slot] ?? ''),
                'type' => (string) ($files['type'][$slot] ?? ''),
                'tmp_name' => (string) ($files['tmp_name'][$slot] ?? ''),
                'error' => (int) $files['error'][$slot],
                'size' => (int) ($files['size'][$slot] ?? 0),
            ];
            $err = admin_save_photo($slot, $file);
            if ($err !== '') {
                $errors[] = photo_slots()[$slot] . ': ' . $err;
            } else {
                $saved++;
            }
        }
        if ($errors !== []) {
            $_SESSION['admin_flash'] = implode(' ', $errors);
        } elseif ($saved === 0) {
            $_SESSION['admin_flash'] = 'Файлы не выбраны.';
        } else {
            $_SESSION['admin_flash'] = 'Фотографии обновлены: ' . $saved . '.';
            $_SESSION['admin_flash_ok'] = 1;
        }
        header('Location: ' . url_path('/admin/') . '#photos');
        exit;
    }
}

header('X-Robots-Tag: noindex, nofollow');

$page = [
    'path' => '/admin/',
    'title' => 'Админ-панель — тексты и фото | Чистый Участок',
    'description' => 'Редактирование текстов и фотографий сайта.',
    'robots' => 'noindex,nofollow',
    'hide_form' => true,
    'body_class' => 'is-admin-page',
    'ld' => [],
];

ob_start();
$logged = admin_logged_in();
?>
<section class="cms">
    <div class="wrap">
        <p class="cms__kicker">Админ-панель</p>
        <h1>Тексты и фотографии сайта</h1>
        <?php if (!$logged): ?>
            <p class="lead">Войдите в верхней панели сайта (логин <strong>admin</strong>) — после входа здесь можно править тексты и заменить фото.</p>
            <form class="cms__login" method="post" action="<?= e(url_path('/admin/')) ?>" autocomplete="on">
                <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
                <input type="hidden" name="action" value="login">
                <input type="hidden" name="back" value="/admin/">
                <label>Логин <input type="text" name="login" value="admin" autocomplete="username"></label>
                <label>Пароль <input type="password" name="password" autocomplete="current-password"></label>
                <button class="btn btn--primary" type="submit">Войти</button>
            </form>
        <?php else: ?>
            <p class="lead">Изменения сразу появляются на сайте. Телефон и минимальный заказ подставляются в шапку, подвал и форму.</p>

            <form class="cms__form" method="post" action="<?= e(url_path('/admin/')) ?>">
                <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
                <input type="hidden" name="action" value="save_texts">
                <?php foreach (admin_text_groups() as $section => $group): ?>
                    <fieldset class="cms__box">
                        <legend><?= e($group['title']) ?></legend>
                        <?php foreach ($group['fields'] as $key => $field): ?>
                            <?php
                            $id = $section . '_' . $key;
                            $value = content($section . '.' . $key, '');
                            $type = $field['type'] ?? 'text';
                            ?>
                            <label class="cms__field" for="<?= e($id) ?>"><?= e($field['label']) ?></label>
                            <?php if ($type === 'textarea'): ?>
                                <textarea id="<?= e($id) ?>" name="<?= e($section) ?>[<?= e($key) ?>]" rows="<?= (int) ($field['rows'] ?? 4) ?>"><?= e($value) ?></textarea>
                            <?php else: ?>
                                <input id="<?= e($id) ?>" type="text" name="<?= e($section) ?>[<?= e($key) ?>]" value="<?= e($value) ?>">
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </fieldset>
                <?php endforeach; ?>
                <button class="btn btn--primary btn--lg" type="submit">Сохранить тексты</button>
            </form>

            <form class="cms__form" id="photos" method="post" action="<?= e(url_path('/admin/')) ?>" enctype="multipart/form-data">
                <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
                <input type="hidden" name="action" value="save_photos">
                <fieldset class="cms__box">
                    <legend>Фотографии</legend>
                    <p class="muted">JPG, PNG или WEBP, до 12 МБ. Картинка сжимается автоматически. Пустой слот не меняет текущее фото.</p>
                    <div class="cms__photos">
                        <?php foreach (photo_slots() as $slot => $label): ?>
                            <?php $preview = admin_photo_preview($slot); ?>
                            <label class="cms__photo">
                                <span><?= e($label) ?></span>
                                <?php if ($preview !== ''): ?>
                                    <img src="<?= e($preview) ?>" alt="">
                                <?php endif; ?>
                                <input type="file" name="photo[<?= e($slot) ?>]" accept="image/jpeg,image/png,image/webp">
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <button class="btn btn--orange btn--lg" type="submit">Сохранить фото</button>
            </form>
        <?php endif; ?>
    </div>
</section>
<?php
$page['content'] = ob_get_clean();
require dirname(__DIR__) . '/inc/layout.php';
