<?php
require_once 'config.php';
$current_page = 'login';
$error = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $error = 'Введите логин и пароль.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE login = ? LIMIT 1');
        $stmt->execute(array($login));
        $user = $stmt->fetch();

        if ($user && (int)($user['is_blocked'] ?? 0) === 1) {
            $error = 'Учетная запись заблокирована.';
        } elseif ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            flash('success', 'Вход выполнен.');
            redirect($user['role'] === 'admin' ? 'admin.php' : 'catalog.php');
        } else {
            $error = 'Неверный логин или пароль.';
        }
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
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
            <a href="register.php">Регистрация</a>
            <a href="login.php" class="active">Вход</a>
        </nav>
    </div>
</header>

<main class="main auth-page">
    <section class="auth-card auth-card-small">
        <p class="eyebrow">Авторизация</p>
        <h1>Вход</h1>
        <p class="muted">После входа пользователь получает доступ к оформлению и истории записей.</p>

        <?php show_flash(); ?>
        <?php if ($error): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>

        <form class="form" method="post" data-check-required>
            <label class="field">
                <span>Логин</span>
                <input type="text" name="login" value="<?php echo e($login); ?>" required>
            </label>
            <label class="field">
                <span>Пароль</span>
                <input type="password" name="password" required>
            </label>
            <div class="form-actions">
                <button class="btn" type="submit">Войти</button>
                <a class="btn btn-secondary" href="register.php">Еще не зарегистрированы?</a>
            </div>
        </form>
    </section>
</main>
</body>
</html>