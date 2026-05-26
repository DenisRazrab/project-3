<?php
require_once 'config.php';
$current_page = 'catalog';

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$cat_stmt = $pdo->query('SELECT DISTINCT category FROM items WHERE is_active = 1 AND category IS NOT NULL AND category <> "" ORDER BY category');
$categories = $cat_stmt->fetchAll();

$sql = 'SELECT * FROM items WHERE is_active = 1';
$params = array();

if ($search !== '') {
    $sql .= ' AND (title LIKE ? OR description LIKE ? OR category LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($category !== '') {
    $sql .= ' AND category = ?';
    $params[] = $category;
}

$sql .= ' ORDER BY category, title';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/script.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="site-logo" href="index.php"><span class="logo-mark">P</span><span class="logo-text"><?php echo e(site('name')); ?></span></a>
        <nav class="site-nav">
            <a href="index.php">Главная</a>
            <a href="catalog.php" class="active">Каталог</a>
            <?php if (is_logged_in()): ?>
                <a href="application.php"><?php echo e(site('create_application')); ?></a>
                <a href="applications.php"><?php echo e(site('my_applications')); ?></a>
                <?php if (is_admin()): ?><a href="admin.php">Админ-панель</a><?php endif; ?>
                <a href="logout.php">Выход</a>
            <?php else: ?>
                <a href="register.php">Регистрация</a>
                <a href="login.php" class="nav-accent">Вход</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="main">
    <section class="container page-card">
        <div class="section-head section-head-row">
            <div>
                <p class="eyebrow">Каталог</p>
                <h1>Выберите <?php echo e(site('item_word')); ?></h1>
                <p class="muted">Каталог берёт данные из таблицы <code>items</code>. Названия и категории можно менять под тип сайта.</p>
            </div>
            <?php if (is_logged_in()): ?>
                <a class="btn" href="application.php"><?php echo e(site('create_application')); ?></a>
            <?php endif; ?>
        </div>

        <?php show_flash(); ?>

        <form class="toolbar" method="get">
            <label class="field">
                <span>Поиск</span>
                <input type="search" name="search" value="<?php echo e($search); ?>" placeholder="Название, описание или категория">
            </label>
            <label class="field">
                <span>Категория</span>
                <select name="category">
                    <option value="">Все категории</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo e($cat['category']); ?>" <?php echo $category === $cat['category'] ? 'selected' : ''; ?>><?php echo e($cat['category']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button class="btn" type="submit">Показать</button>
        </form>

        <?php if (!$items): ?>
            <div class="empty-state">По выбранным условиям ничего не найдено.</div>
        <?php endif; ?>

        <div class="catalog-grid">
            <?php foreach ($items as $item): ?>
                <article class="catalog-card">
                    <div class="card-top">
                        <span class="badge"><?php echo e($item['category']); ?></span>
                        <span class="price"><?php echo number_format((float)$item['price'], 0, ',', ' ') . ' ₽'; ?></span>
                    </div>
                    <h2><?php echo e($item['title']); ?></h2>
                    <p><?php echo e($item['description']); ?></p>
                    <div class="card-actions">
                        <?php if (is_logged_in()): ?>
                            <a class="btn" href="application.php?item_id=<?php echo (int)$item['id']; ?>">Оформить</a>
                        <?php else: ?>
                            <a class="btn btn-secondary" href="login.php">Войти для оформления</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
</body>
</html>