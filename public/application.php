<?php
require_once 'config.php';
require_auth();
$current_page = 'application';

$errors = array();
$values = array(
    'item_id' => (int)($_GET['item_id'] ?? 0),
    'address' => '',
    'desired_date' => '',
    'desired_time' => '',
    'payment_type' => site('payment_types')[0],
    'comment' => ''
);

$items = $pdo->query('SELECT id, title, category, price FROM items WHERE is_active = 1 ORDER BY category, title')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['item_id'] = (int)($_POST['item_id'] ?? 0);
    $values['address'] = trim($_POST['address'] ?? '');
    $values['desired_date'] = trim($_POST['desired_date'] ?? '');
    $values['desired_time'] = trim($_POST['desired_time'] ?? '');
    $values['payment_type'] = trim($_POST['payment_type'] ?? '');
    $values['comment'] = trim($_POST['comment'] ?? '');

    if ($values['item_id'] <= 0) {
        $errors[] = 'Выберите позицию из каталога.';
    }
    if ($values['address'] === '') {
        $errors[] = 'Заполните поле: ' . site('address_label') . '.';
    }
    if ($values['desired_date'] === '') {
        $errors[] = 'Укажите дату.';
    }
    if ($values['desired_time'] === '') {
        $errors[] = 'Укажите время.';
    }
    if (!in_array($values['payment_type'], site('payment_types'), true)) {
        $errors[] = 'Выберите способ оплаты из списка.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO applications (user_id, item_id, address, desired_date, desired_time, payment_type, comment, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute(array(
            $_SESSION['user_id'],
            $values['item_id'],
            $values['address'],
            $values['desired_date'],
            $values['desired_time'],
            $values['payment_type'],
            $values['comment'],
            site('statuses')[0]
        ));

        flash('success', ucfirst(site('application_word')) . ' сохранена.');
        redirect('applications.php');
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(site('create_application')); ?></title>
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
            <a href="application.php" class="active"><?php echo e(site('create_application')); ?></a>
            <a href="applications.php"><?php echo e(site('my_applications')); ?></a>
            <a href="logout.php">Выход</a>
        </nav>
    </div>
</header>

<main class="main">
    <section class="container page-card narrow-card">
        <div class="section-head">
            <p class="eyebrow">Оформление</p>
            <h1><?php echo e(site('create_application')); ?></h1>
            <p class="muted">Форма создаёт новую строку в таблице <code>applications</code> и связывает её с пользователем и выбранной позицией.</p>
        </div>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <b>Нужно исправить:</b>
                <ul><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form class="form" method="post" data-check-required>
            <label class="field">
                <span><?php echo e(ucfirst(site('item_word'))); ?></span>
                <select name="item_id" required>
                    <option value="">Выберите из каталога</option>
                    <?php foreach ($items as $item): ?>
                        <option value="<?php echo (int)$item['id']; ?>" <?php echo (int)$values['item_id'] === (int)$item['id'] ? 'selected' : ''; ?>>
                            <?php echo e($item['category'] . ' — ' . $item['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span><?php echo e(site('address_label')); ?></span>
                <input type="text" name="address" value="<?php echo e($values['address']); ?>" required>
            </label>
            <div class="form-grid two-columns">
                <label class="field">
                    <span><?php echo e(site('date_label')); ?></span>
                    <input type="date" name="desired_date" value="<?php echo e($values['desired_date']); ?>" required>
                </label>
                <label class="field">
                    <span><?php echo e(site('time_label')); ?></span>
                    <input type="time" name="desired_time" value="<?php echo e($values['desired_time']); ?>" required>
                </label>
            </div>
            <label class="field">
                <span>Способ оплаты</span>
                <select name="payment_type" required>
                    <?php foreach (site('payment_types') as $type): ?>
                        <option value="<?php echo e($type); ?>" <?php echo $values['payment_type'] === $type ? 'selected' : ''; ?>><?php echo e($type); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span><?php echo e(site('comment_label')); ?></span>
                <textarea name="comment" rows="4"><?php echo e($values['comment']); ?></textarea>
            </label>
            <div class="form-actions">
                <button class="btn" type="submit">Отправить</button>
                <a class="btn btn-secondary" href="catalog.php">Вернуться в каталог</a>
            </div>
        </form>
    </section>
</main>
</body>
</html>