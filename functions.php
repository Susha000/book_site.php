<?php
// Функция для генерации HTML-шапки
function render_header($title) {
    ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div class="container">
        <a href="index.php" class="logo">
            <span style="font-size: 24px;">📖</span> Онлайн-библиотека
        </a>
        <nav class="nav-links">
            <a href="index.php">Главная</a>
            <a href="about.php">О нас</a>
            <a href="contact.php">Контакты</a>
            <a href="admin.php" class="admin-link">Админ-панель</a>
        </nav>
    </div>
</header>

<main class="container content">
    <?php
}

// Функция для генерации HTML-подвала
function render_footer() {
    ?>
</main>

<footer class="footer">
    <div class="container">
        <div class="footer-block">
            <h3>📖 Онлайн-библиотека</h3>
            <p>Ваш источник знаний и вдохновения. Читайте с удовольствием!</p>
        </div>
        <div class="footer-block">
            <h3>Быстрые ссылки</h3>
            <a href="index.php">Главная</a>
            <a href="about.php">О нас</a>
            <a href="contact.php">Контакты</a>
        </div>
        <div class="footer-block">
            <h3>Контакты</h3>
            <p>📞 +7 (999) 123-45-67</p>
            <p>📧 library@example.com</p>
            <p>📍 ул. Читательская, д. 10</p>
        </div>
        <div class="footer-block">
            <h3>Часы работы</h3>
            <p>Пн-Пт: 9:00 - 20:00</p>
            <p>Сб-Вс: 10:00 - 18:00</p>
        </div>
    </div>
    <div class="copyright">
        &copy; 2025 Онлайн-библиотека. Все права защищены.
    </div>
</footer>

<div class="popup-message"></div>
<script src="scripts.js?v=<?= time() ?>"></script>
</body>
</html>
<?php
}
?>