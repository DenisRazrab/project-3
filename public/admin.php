<?php
require_once 'config.php';
require_admin();
$current_page = 'admin';

$tabs = array('records', 'items', 'users');
$tab = $_GET['tab'] ?? 'records';
if (!in_array($tab, $tabs, true)) {
    $tab = 'records';
}

// Эти проверки помогают старой базе работать с расширенной админкой.
function column_exists($pdo, $table, $column) {
    $stmt = $pdo->prepare('SHOW COLUMNS FROM `' . $table . '` LIKE ?');
    $stmt->execute(array($column));
    return (bool)$stmt->fetch();
}

if (!column_exists($pdo, 'users', 'is_blocked')) {
    $pdo->exec('ALTER TABLE users ADD is_blocked TINYINT(1) NOT NULL DEFAULT 0');
}

if (!column_exists($pdo, 'items', 'is_active')) {
    $pdo->exec('ALTER TABLE items ADD is_active TINYINT(1) NOT NULL DEFAULT 1');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $return_tab = $_POST['return_tab'] ?? 'records';

    if (!in_array($return_tab, $tabs, true)) {
        $return_tab = 'records';
    }

    if ($action === 'update_status') {
        $application_id = (int)($_POST['application_id'] ?? 0);
        $status = trim($_POST['status'] ?? '');
        $cancel_reason = trim($_POST['cancel_reason'] ?? '');

        if ($application_id > 0 && in_array($status, site('statuses'), true)) {
            if ($status !== 'Отменено') {
                $cancel_reason = '';
            }

            $stmt = $pdo->prepare('UPDATE applications SET status = ?, cancel_reason = ? WHERE id = ?');
            $stmt->execute(array($status, $cancel_reason, $application_id));
            flash('success', 'Статус записи обновлен.');
        }
    }

    if ($action === 'add_item') {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)str_replace(',', '.', $_POST['price'] ?? '0');

        if ($title !== '') {
            $stmt = $pdo->prepare('INSERT INTO items (title, description, category, price, is_active) VALUES (?, ?, ?, ?, 1)');
            $stmt->execute(array($title, $description, $category, $price));
            flash('success', 'Позиция каталога добавлена.');
        } else {
            flash('error', 'Укажите название позиции.');
        }
    }

    if ($action === 'update_item') {
        $item_id = (int)($_POST['item_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)str_replace(',', '.', $_POST['price'] ?? '0');

        if ($item_id > 0 && $title !== '') {
            $stmt = $pdo->prepare('UPDATE items SET title = ?, description = ?, category = ?, price = ? WHERE id = ?');
            $stmt->execute(array($title, $description, $category, $price, $item_id));
            flash('success', 'Позиция каталога обновлена.');
        }
    }

    if ($action === 'toggle_item') {
        $item_id = (int)($_POST['item_id'] ?? 0);

        if ($item_id > 0) {
            $stmt = $pdo->prepare('UPDATE items SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?');
            $stmt->execute(array($item_id));
            flash('success', 'Видимость позиции изменена.');
        }
    }

    if ($action === 'update_user') {
        $user_id = (int)($_POST['user_id'] ?? 0);
        $role = $_POST['role'] ?? 'user';
        $is_blocked = isset($_POST['is_blocked']) ? 1 : 0;

        if ($user_id !== (int)$_SESSION['user_id'] && in_array($role, array('user', 'admin'), true)) {
            $stmt = $pdo->prepare('UPDATE users SET role = ?, is_blocked = ? WHERE id = ?');
            $stmt->execute(array($role, $is_blocked, $user_id));
            flash('success', 'Пользователь обновлен.');
        }
    }

    redirect('admin.php?tab=' . urlencode($return_tab));
}

$filter = trim($_GET['status'] ?? '');
$params = array();
$sql = 'SELECT a.*, u.full_name, u.phone, u.email, i.title AS item_title, i.category
        FROM applications a
        JOIN users u ON u.id = a.user_id
        JOIN items i ON i.id = a.item_id';

if ($filter !== '') {
    $sql .= ' WHERE a.status = ?';
    $params[] = $filter;
}

$sql .= ' ORDER BY a.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll();

$items = $pdo->query('SELECT * FROM items ORDER BY is_active DESC, title')->fetchAll();
$users = $pdo->query('SELECT id, full_name, phone, email, login, role, is_blocked, created_at FROM users ORDER BY created_at DESC')->fetchAll();
$stats = $pdo->query('SELECT status, COUNT(*) AS total FROM applications GROUP BY status ORDER BY status')->fetchAll();
$total_items = $pdo->query('SELECT COUNT(*) FROM items')->fetchColumn();
$total_users = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель</title>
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
            <a href="applications.php">Мои записи</a>
            <a href="admin.php" class="active">Админ-панель</a>
            <a href="logout.php">Выход</a>
        </nav>
    </div>
</header>

<main class="main">
    <section class="page-card admin-hero">
        <div class="section-head">
            <div>
                <p class="eyebrow">Управление</p>
                <h1>Админ-панель</h1>
                <p class="muted">Разделы вынесены во вкладки: записи, каталог и пользователи. Так страница остается понятной даже при расширенном функционале.</p>
            </div>
            <a class="btn btn-secondary" href="catalog.php">Открыть каталог</a>
        </div>
        <?php show_flash(); ?>

        <div class="stats-grid">
            <div class="stat-card"><span>Пользователи</span><strong><?php echo (int)$total_users; ?></strong></div>
            <div class="stat-card"><span>Позиции каталога</span><strong><?php echo (int)$total_items; ?></strong></div>
            <?php foreach ($stats as $stat): ?>
                <div class="stat-card"><span><?php echo e($stat['status']); ?></span><strong><?php echo (int)$stat['total']; ?></strong></div>
            <?php endforeach; ?>
        </div>

        <nav class="admin-tabs" aria-label="Разделы админ-панели">
            <a href="admin.php?tab=records" class="<?php echo $tab === 'records' ? 'active' : ''; ?>">Записи</a>
            <a href="admin.php?tab=items" class="<?php echo $tab === 'items' ? 'active' : ''; ?>">Каталог</a>
            <a href="admin.php?tab=users" class="<?php echo $tab === 'users' ? 'active' : ''; ?>">Пользователи</a>
        </nav>
    </section>

    <?php if ($tab === 'records'): ?>
        <section class="page-card admin-panel">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Записи</p>
                    <h2>Заявки, заказы и бронирования</h2>
                    <p class="muted">Здесь меняется статус записи и при необходимости указывается причина отмены.</p>
                </div>
                <form class="toolbar" method="get">
                    <input type="hidden" name="tab" value="records">
                    <select name="status">
                        <option value="">Все статусы</option>
                        <?php foreach (site('statuses') as $status): ?>
                            <option value="<?php echo e($status); ?>" <?php echo $filter === $status ? 'selected' : ''; ?>><?php echo e($status); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-small" type="submit">Показать</button>
                </form>
            </div>

            <input class="table-search" type="search" data-table-search placeholder="Поиск по пользователю, позиции или статусу">
            <div class="table-wrap admin-table-card">
                <table data-table>
                    <thead><tr><th>Пользователь</th><th>Позиция</th><th>Дата</th><th>Статус</th><th>Действие</th></tr></thead>
                    <tbody>
                    <?php foreach ($applications as $row): ?>
                        <tr>
                            <td><strong><?php echo e($row['full_name']); ?></strong><br><small><?php echo e($row['phone']); ?></small></td>
                            <td><?php echo e($row['item_title']); ?><br><small><?php echo e($row['category']); ?></small></td>
                            <td><?php echo e($row['desired_date']); ?> <?php echo e(substr($row['desired_time'], 0, 5)); ?></td>
                            <td><span class="status <?php echo e(status_class($row['status'])); ?>"><?php echo e($row['status']); ?></span></td>
                            <td>
                                <form class="mini-form status-form" method="post">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="return_tab" value="records">
                                    <input type="hidden" name="application_id" value="<?php echo (int)$row['id']; ?>">
                                    <select name="status" data-status-select>
                                        <?php foreach (site('statuses') as $status): ?>
                                            <option value="<?php echo e($status); ?>" <?php echo $row['status'] === $status ? 'selected' : ''; ?>><?php echo e($status); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div data-cancel-reason <?php echo $row['status'] === 'Отменено' ? '' : 'hidden'; ?>>
                                        <textarea name="cancel_reason" rows="2" placeholder="Причина отмены"><?php echo e($row['cancel_reason']); ?></textarea>
                                    </div>
                                    <button class="btn btn-small" type="submit">Сохранить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($tab === 'items'): ?>
        <section class="page-card admin-panel">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Каталог</p>
                    <h2>Позиции сайта</h2>
                    <p class="muted">Одна таблица <code>items</code> может хранить услуги, курсы, товары, автомобили, специалистов или ресурсы.</p>
                </div>
            </div>

            <div class="admin-layout">
                <form class="admin-side-card form" method="post">
                    <input type="hidden" name="action" value="add_item">
                    <input type="hidden" name="return_tab" value="items">
                    <h3>Добавить позицию</h3>
                    <label class="field"><span>Название</span><input type="text" name="title" required></label>
                    <label class="field"><span>Категория</span><input type="text" name="category" placeholder="Услуги, обучение, аренда"></label>
                    <label class="field"><span>Цена</span><input type="number" name="price" min="0" step="0.01" value="0"></label>
                    <label class="field"><span>Описание</span><textarea name="description" rows="4"></textarea></label>
                    <button class="btn" type="submit">Добавить в каталог</button>
                </form>

                <div class="admin-list">
                    <?php foreach ($items as $item): ?>
                        <article class="admin-item-card">
                            <div class="item-card-head">
                                <div>
                                    <span class="badge"><?php echo e($item['category']); ?></span>
                                    <h3><?php echo e($item['title']); ?></h3>
                                </div>
                                <span class="status <?php echo $item['is_active'] ? 'status-success' : 'status-danger'; ?>">
                                    <?php echo $item['is_active'] ? 'Показывается' : 'Скрыта'; ?>
                                </span>
                            </div>

                            <form method="post" class="form compact-edit">
                                <input type="hidden" name="action" value="update_item">
                                <input type="hidden" name="return_tab" value="items">
                                <input type="hidden" name="item_id" value="<?php echo (int)$item['id']; ?>">
                                <label class="field"><span>Название</span><input type="text" name="title" value="<?php echo e($item['title']); ?>" required></label>
                                <label class="field"><span>Категория</span><input type="text" name="category" value="<?php echo e($item['category']); ?>"></label>
                                <label class="field"><span>Цена</span><input type="number" name="price" step="0.01" min="0" value="<?php echo e($item['price']); ?>"></label>
                                <label class="field full"><span>Описание</span><textarea name="description" rows="3"><?php echo e($item['description']); ?></textarea></label>
                                <div class="form-actions full">
                                    <button class="btn btn-small" type="submit">Сохранить</button>
                                </div>
                            </form>

                            <form method="post" class="inline-action">
                                <input type="hidden" name="action" value="toggle_item">
                                <input type="hidden" name="return_tab" value="items">
                                <input type="hidden" name="item_id" value="<?php echo (int)$item['id']; ?>">
                                <button class="btn btn-secondary btn-small" type="submit"><?php echo $item['is_active'] ? 'Скрыть позицию' : 'Показать позицию'; ?></button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($tab === 'users'): ?>
        <section class="page-card admin-panel">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Пользователи</p>
                    <h2>Роли и доступ</h2>
                    <p class="muted">Администратор может просматривать аккаунты, менять роль и блокировать вход в систему.</p>
                </div>
            </div>

            <input class="table-search" type="search" data-table-search placeholder="Поиск по имени, логину или email">
            <div class="table-wrap admin-table-card">
                <table data-table>
                    <thead><tr><th>Пользователь</th><th>Контакты</th><th>Роль</th><th>Доступ</th><th>Действие</th></tr></thead>
                    <tbody>
                    <?php foreach ($users as $user_row): ?>
                        <?php $is_self = (int)$user_row['id'] === (int)$_SESSION['user_id']; ?>
                        <tr>
                            <td><strong><?php echo e($user_row['full_name']); ?></strong><br><small><?php echo e($user_row['login']); ?></small></td>
                            <td><?php echo e($user_row['phone']); ?><br><small><?php echo e($user_row['email']); ?></small></td>
                            <td><span class="badge"><?php echo e($user_row['role']); ?></span></td>
                            <td><span class="status <?php echo $user_row['is_blocked'] ? 'status-danger' : 'status-success'; ?>"><?php echo $user_row['is_blocked'] ? 'Заблокирован' : 'Активен'; ?></span></td>
                            <td>
                                <form class="mini-form user-form" method="post">
                                    <input type="hidden" name="action" value="update_user">
                                    <input type="hidden" name="return_tab" value="users">
                                    <input type="hidden" name="user_id" value="<?php echo (int)$user_row['id']; ?>">
                                    <select name="role" <?php echo $is_self ? 'disabled' : ''; ?>>
                                        <option value="user" <?php echo $user_row['role'] === 'user' ? 'selected' : ''; ?>>user</option>
                                        <option value="admin" <?php echo $user_row['role'] === 'admin' ? 'selected' : ''; ?>>admin</option>
                                    </select>
                                    <label class="check-line">
                                        <input type="checkbox" name="is_blocked" value="1" <?php echo $user_row['is_blocked'] ? 'checked' : ''; ?> <?php echo $is_self ? 'disabled' : ''; ?>>
                                        Заблокирован
                                    </label>
                                    <button class="btn btn-small" type="submit" <?php echo $is_self ? 'disabled' : ''; ?>>Сохранить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>
</main>
</body>
</html>