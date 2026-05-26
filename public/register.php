<?php
require_once 'config.php';
$current_page = 'register';
$errors = array();
$values = array(
    'full_name' => '',
    'phone' => '',
    'email' => '',
    'login' => ''
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['full_name'] = trim($_POST['full_name'] ?? '');
    $values['phone'] = trim($_POST['phone'] ?? '');
    $values['email'] = trim($_POST['email'] ?? '');
    $values['login'] = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($values['full_name'] === '' || !preg_match('/^[А-Яа-яЁё\s-]+$/u', $values['full_name'])) {
        $errors[] = 'ФИО заполняется кириллицей, допускаются пробелы и дефис.';
    }
    if (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $values['phone'])) {
        $errors[] = 'Телефон указывается в формате 8(999)999-99-99.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный адрес электронной почты.';
    }
    if (!preg_match('/^[A-Za-z0-9]{6,}$/', $values['login'])) {
        $errors[] = 'Логин должен состоять из латиницы и цифр, минимум 6 символов.';
    }
    if (mb_strlen($password) < 8) {
        $errors[] = 'Пароль должен содержать минимум 8 символов.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE login = ? LIMIT 1');
        $stmt->execute(array($values['login']));

        if ($stmt->fetch()) {
            $errors[] = 'Пользователь с таким логином уже существует.';
        }
    }

    if (!$errors) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (full_name, phone, email, login, password_hash, role) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute(array($values['full_name'], $values['phone'], $values['email'], $values['login'], $password_hash, 'user'));

        flash('success', 'Аккаунт создан. Теперь можно войти.');
        redirect('login.php');
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/script.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="site-logo" href="index.php"><span class="logo-mark">P</span><span class="logo-text"><?php echo e(site('name')); ?></span></a>
        <nav class="site-nav">
            <a href="index.php">Главная</a>
            <a href="catalog.php">Каталог</a>
            <a href="register.php" class="active">Регистрация</a>
            <a href="login.php">Вход</a>
        </nav>
    </div>
</header>

<main class="main auth-page">
    <section class="auth-card">
        <p class="eyebrow">Новый аккаунт</p>
        <h1>Регистрация</h1>
        <p class="muted">Заполните данные пользователя. После регистрации можно создавать записи и отслеживать их статус.</p>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <b>Проверьте поля формы:</b>
                <ul>
                    <?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="form" method="post" data-check-required>
            <div class="form-grid">
                <label class="field">
                    <span>ФИО</span>
                    <input type="text" name="full_name" value="<?php echo e($values['full_name']); ?>" required>
                    <small class="hint">Кириллица, пробелы и дефис.</small>
                </label>
                <label class="field">
                    <span>Телефон</span>
                    <input type="text" name="phone" value="<?php echo e($values['phone']); ?>" placeholder="8(999)999-99-99" data-phone required>
                    <small class="hint">Формат: 8(999)999-99-99.</small>
                </label>
                <label class="field">
                    <span>Email</span>
                    <input type="email" name="email" value="<?php echo e($values['email']); ?>" required>
                    <small class="hint">Например: user@mail.ru.</small>
                </label>
                <label class="field">
                    <span>Логин</span>
                    <input type="text" name="login" value="<?php echo e($values['login']); ?>" required>
                    <small class="hint">Латиница и цифры, минимум 6 символов.</small>
                </label>
                <label class="field field-wide">
                    <span>Пароль</span>
                    <input type="password" name="password" required>
                    <small class="hint">Минимум 8 символов.</small>
                </label>
            </div>
            <div class="form-actions">
                <button class="btn" type="submit">Зарегистрироваться</button>
                <a class="btn btn-secondary" href="login.php">Уже есть аккаунт</a>
            </div>
        </form>
    </section>
</main>
</body>
</html>