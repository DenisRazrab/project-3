<?php
session_start();

$host = 'MySQL-8.0';
$dbname = 'exam_universal_portal';
$user = 'root';
$pass = '';

$pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $user,
    $pass,
    array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    )
);

$site = array(
    'name' => 'Универсальный портал',
    'description' => 'Каталог позиций и оформление пользовательских записей в едином интерфейсе.',
    'item_word' => 'позиция',
    'item_word_plural' => 'позиции',
    'application_word' => 'запись',
    'application_word_plural' => 'записи',
    'create_application' => 'Создать запись',
    'my_applications' => 'Мои записи',
    'address_label' => 'Адрес, место или дополнительная информация',
    'date_label' => 'Дата',
    'time_label' => 'Время',
    'comment_label' => 'Комментарий',
    'payment_types' => array('Наличные', 'Банковская карта', 'Перевод'),
    'statuses' => array('Новая', 'В работе', 'Выполнено', 'Отменено'),
    'final_statuses' => array('Выполнено')
);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function site($key) {
    global $site;
    return isset($site[$key]) ? $site[$key] : '';
}

function redirect($path) {
    header('Location: ' . $path);
    exit;
}

function flash($type, $message) {
    $_SESSION['flash'] = array('type' => $type, 'message' => $message);
}

function show_flash() {
    if (empty($_SESSION['flash'])) {
        return;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    echo '<div class="alert alert-' . e($flash['type']) . '" data-flash="4000">'
        . e($flash['message']) . '</div>';
}

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function is_admin() {
    return !empty($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_auth() {
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function require_admin() {
    if (!is_admin()) {
        redirect('login.php');
    }
}

function nav_class($page, $current) {
    return $page === $current ? ' class="active"' : '';
}

function price_format($value) {
    return number_format((float)$value, 0, ',', ' ') . ' ₽';
}

function status_class($status) {
    if ($status === 'Выполнено') return 'success';
    if ($status === 'Отменено') return 'danger';
    if ($status === 'В работе') return 'process';
    return 'new';
}
?>