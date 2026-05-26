<?php
require_once 'config.php';
$current_page = 'index';
$page_title = site('name');
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/slider.js" defer></script>
    <script src="assets/js/script.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="site-logo" href="index.php">
            <span class="logo-mark">P</span>
            <span class="logo-text"><?php echo e(site('name')); ?></span>
        </a>
        <nav class="site-nav">
            <a href="index.php"<?php echo nav_class('index', $current_page); ?>>Главная</a>
            <a href="catalog.php"<?php echo nav_class('catalog', $current_page); ?>>Каталог</a>
            <?php if (is_logged_in()): ?>
                <a href="application.php"<?php echo nav_class('application', $current_page); ?>><?php echo e(site('create_application')); ?></a>
                <a href="applications.php"<?php echo nav_class('applications', $current_page); ?>><?php echo e(site('my_applications')); ?></a>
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
    <section class="home-hero">
        <div class="container hero-grid">
            <div class="hero-content">
                <span class="hero-badge">Онлайн-портал с личным кабинетом</span>
                <h1><?php echo e(site('name')); ?></h1>
                <p class="hero-text"><?php echo e(site('description')); ?></p>
                <ul class="hero-points">
                    <li>каталог доступных позиций;</li>
                    <li>оформление <?php echo e(site('application_word')); ?> через форму;</li>
                    <li>история пользователя и понятные статусы;</li>
                    <li>административная панель для обработки записей.</li>
                </ul>
                <div class="hero-actions">
                    <a class="btn" href="catalog.php">Посмотреть каталог</a>
                    <?php if (!is_logged_in()): ?>
                        <a class="btn btn-secondary" href="register.php">Создать аккаунт</a>
                    <?php else: ?>
                        <a class="btn btn-secondary" href="applications.php">Открыть мои записи</a>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="hero-panel" aria-label="Краткий обзор возможностей">
                <div class="promo-slider"
                     data-slider
                     data-base="assets/img/"
                     data-images="slide1.svg, slide2.svg, slide3.svg, slide4.svg"
                     data-kickers="Каталог|Оформление|История|Управление"
                     data-titles="Выберите нужную позицию|Заполните удобную форму|Следите за статусом|Обрабатывайте записи"
                     data-texts="Пользователь видит доступные услуги, курсы, товары или ресурсы в одном каталоге.|Форма сохраняет дату, время, контактные данные, оплату и комментарий.|После отправки запись отображается в личном разделе пользователя.|Администратор просматривает заявки, меняет статус и указывает причину отмены."
                     data-interval="3500">
                    <div class="slider-layout">
                        <div class="slider-visual">
                            <img src="assets/img/slide1.svg" alt="Иллюстрация раздела" data-slider-image>
                        </div>
                        <div class="slider-copy">
                            <span class="slider-kicker" data-slider-kicker>Каталог</span>
                            <h2 data-slider-title>Выберите нужную позицию</h2>
                            <p data-slider-text>Пользователь видит доступные услуги, курсы, товары или ресурсы в одном каталоге.</p>
                            <div class="slider-meta">
                                <span data-slider-counter>01 / 04</span>
                                <a href="catalog.php">Перейти к каталогу</a>
                            </div>
                        </div>
                    </div>
                    <button class="slider-arrow slider-arrow-prev" type="button" data-prev aria-label="Предыдущий слайд">‹</button>
                    <button class="slider-arrow slider-arrow-next" type="button" data-next aria-label="Следующий слайд">›</button>
                    <div class="slider-dots" data-slider-dots></div>
                </div>
            </aside>
        </div>
    </section>

    <section class="container page-section">
        <?php show_flash(); ?>
        <div class="info-strip">
            <div>
                <b>Единый сценарий</b>
                <span>пользователь выбирает позицию, отправляет форму и получает статус</span>
            </div>
            <div>
                <b>Гибкая предметная область</b>
                <span>одна структура подходит для услуг, обучения, заказов, бронирования и аренды</span>
            </div>
            <div>
                <b>Администрирование</b>
                <span>записи можно фильтровать, подтверждать, завершать или отменять</span>
            </div>
        </div>
    </section>

    <section class="container page-section">
        <div class="section-head-row">
            <div>
                <p class="eyebrow">Возможности</p>
                <h2>Что умеет сайт</h2>
            </div>
            <a class="link-more" href="catalog.php">Открыть каталог</a>
        </div>
        <div class="feature-grid">
            <article class="feature-card">
                <span class="card-icon">01</span>
                <h3>Каталог</h3>
                <p>Позиции можно назвать услугами, курсами, товарами, специалистами, автомобилями или ресурсами.</p>
            </article>
            <article class="feature-card">
                <span class="card-icon">02</span>
                <h3>Форма оформления</h3>
                <p>Пользователь выбирает позицию, указывает дату, время, оплату и дополнительный комментарий.</p>
            </article>
            <article class="feature-card">
                <span class="card-icon">03</span>
                <h3>Личный раздел</h3>
                <p>История показывает созданные записи, текущие статусы, детали оформления и возможность оставить отзыв.</p>
            </article>
            <article class="feature-card">
                <span class="card-icon">04</span>
                <h3>Панель администратора</h3>
                <p>Администратор видит все записи, фильтрует таблицу и меняет статус обработки.</p>
            </article>
        </div>
    </section>

    <section class="container page-section">
        <div class="section-head">
            <p class="eyebrow">Порядок работы</p>
            <h2>Как пользователь проходит сайт</h2>
        </div>
        <div class="process-grid">
            <article class="process-step">
                <span>1</span>
                <h3>Регистрация или вход</h3>
                <p>Пользователь создает аккаунт или входит по логину и паролю.</p>
            </article>
            <article class="process-step">
                <span>2</span>
                <h3>Выбор из каталога</h3>
                <p>В каталоге выбирается подходящая позиция с описанием и стоимостью.</p>
            </article>
            <article class="process-step">
                <span>3</span>
                <h3>Оформление записи</h3>
                <p>Форма сохраняет выбранную позицию, дату, время и способ оплаты.</p>
            </article>
            <article class="process-step">
                <span>4</span>
                <h3>Статус и отзыв</h3>
                <p>После обработки запись получает статус, а завершённую запись можно оценить.</p>
            </article>
        </div>
    </section>

    <section class="container page-section split-section">
        <article class="info-card">
            <p class="eyebrow">Для пользователя</p>
            <h2>Все действия в одном интерфейсе</h2>
            <p>Пользователь видит каталог, оформляет запись, проверяет историю и не теряется между страницами. Одинаковая навигация и карточки делают сайт понятным даже при смене предметной области.</p>
            <a class="btn btn-secondary" href="applications.php">Посмотреть мои записи</a>
        </article>
        <article class="info-card accent-card">
            <p class="eyebrow">Для администратора</p>
            <h2>Контроль записей и статусов</h2>
            <p>Административная панель помогает быстро проверить новые обращения, найти нужную запись, изменить статус и сохранить причину отмены, если она требуется.</p>
            <a class="btn" href="login.php">Войти в систему</a>
        </article>
    </section>

    <section class="container page-section">
        <div class="cta-card">
            <div>
                <p class="eyebrow">Начало работы</p>
                <h2>Выберите позицию и оформите <?php echo e(site('application_word')); ?></h2>
                <p>Главная страница направляет пользователя к основным действиям: каталог, регистрация, личная история и вход для администратора.</p>
            </div>
            <a class="btn" href="catalog.php">Перейти к выбору</a>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container">© <?php echo date('Y'); ?> <?php echo e(site('name')); ?></div>
</footer>
</body>
</html>