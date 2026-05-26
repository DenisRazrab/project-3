<?php
require_once 'config.php';
require_auth();
$current_page = 'applications';

$errors = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'review') {
    $application_id = (int)($_POST['application_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 0);
    $text = trim($_POST['text'] ?? '');

    if ($rating < 1 || $rating > 5) {
        $errors[] = 'Оценка должна быть от 1 до 5.';
    }
    if ($text === '') {
        $errors[] = 'Напишите текст отзыва.';
    }

    $stmt = $pdo->prepare('SELECT status FROM applications WHERE id = ? AND user_id = ?');
    $stmt->execute(array($application_id, $_SESSION['user_id']));
    $application = $stmt->fetch();

    if (!$application || !in_array($application['status'], site('final_statuses'), true)) {
        $errors[] = 'Отзыв можно оставить только после завершения записи.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO reviews (application_id, user_id, rating, text, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute(array($application_id, $_SESSION['user_id'], $rating, $text, 'На проверке'));
        flash('success', 'Отзыв отправлен.');
        redirect('applications.php');
    }
}

$stmt = $pdo->prepare(
    'SELECT a.*, i.title AS item_title, i.category, r.rating, r.text AS review_text, r.status AS review_status
     FROM applications a
     JOIN items i ON i.id = a.item_id
     LEFT JOIN reviews r ON r.application_id = a.id AND r.user_id = a.user_id
     WHERE a.user_id = ?
     ORDER BY a.created_at DESC'
);
$stmt->execute(array($_SESSION['user_id']));
$applications = $stmt->fetchAll();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(site('my_applications')); ?></title>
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
            <a href="application.php"><?php echo e(site('create_application')); ?></a>
            <a href="applications.php" class="active"><?php echo e(site('my_applications')); ?></a>
            <a href="logout.php">Выход</a>
        </nav>
    </div>
</header>

<main class="main">
    <section class="container page-card">
        <div class="section-head section-head-row">
            <div>
                <p class="eyebrow">История</p>
                <h1><?php echo e(site('my_applications')); ?></h1>
                <p class="muted">Здесь отображаются только записи текущего пользователя.</p>
            </div>
            <a class="btn" href="application.php"><?php echo e(site('create_application')); ?></a>
        </div>

        <?php show_flash(); ?>
        <?php if ($errors): ?><div class="alert alert-error"><?php echo e(implode(' ', $errors)); ?></div><?php endif; ?>

        <?php if (!$applications): ?>
            <div class="empty-state">Записей пока нет. Начните с каталога.</div>
        <?php endif; ?>

        <div class="history-list">
            <?php foreach ($applications as $row): ?>
                <article class="app-card">
                    <div class="app-card-head">
                        <div>
                            <span class="badge"><?php echo e($row['category']); ?></span>
                            <h2><?php echo e($row['item_title']); ?></h2>
                        </div>
                        <span class="status status-<?php echo e(status_class($row['status'])); ?>"><?php echo e($row['status']); ?></span>
                    </div>

                    <dl class="meta-list">
                        <div><dt>Дата</dt><dd><?php echo e($row['desired_date']); ?>, <?php echo e(substr($row['desired_time'], 0, 5)); ?></dd></div>
                        <div><dt>Оплата</dt><dd><?php echo e($row['payment_type']); ?></dd></div>
                        <div><dt>Адрес / информация</dt><dd><?php echo e($row['address']); ?></dd></div>
                    </dl>

                    <?php if ($row['comment']): ?><p class="note-text"><?php echo e($row['comment']); ?></p><?php endif; ?>
                    <?php if ($row['cancel_reason']): ?><div class="alert alert-info">Причина отмены: <?php echo e($row['cancel_reason']); ?></div><?php endif; ?>

                    <?php if ($row['review_text']): ?>
                        <div class="review-box">
                            <b>Ваш отзыв: <?php echo (int)$row['rating']; ?>/5</b>
                            <p><?php echo e($row['review_text']); ?></p>
                            <small>Статус отзыва: <?php echo e($row['review_status']); ?></small>
                        </div>
                    <?php elseif (in_array($row['status'], site('final_statuses'), true)): ?>
                        <form class="form review-form" method="post">
                            <input type="hidden" name="action" value="review">
                            <input type="hidden" name="application_id" value="<?php echo (int)$row['id']; ?>">
                            <div class="form-grid two-columns">
                                <label class="field">
                                    <span>Оценка</span>
                                    <select name="rating" required>
                                        <?php for ($i = 5; $i >= 1; $i--): ?><option value="<?php echo $i; ?>"><?php echo $i; ?></option><?php endfor; ?>
                                    </select>
                                </label>
                                <label class="field">
                                    <span>Отзыв</span>
                                    <textarea name="text" rows="2" required></textarea>
                                </label>
                            </div>
                            <button class="btn btn-secondary" type="submit">Отправить отзыв</button>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
</body>
</html>