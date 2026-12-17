<?php
// views/layout.php
/** @var string $title */
/** @var string $content */
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Интернет-магазин') ?></title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <header class="site-header">
        <img src="/dataset/assets/shop-logo.svg" alt="Логотип магазина" width="40" height="40">
        <nav aria-label="Основная навигация">
            <a href="/">Главная</a>
            <a href="/catalog">Каталог</a>
            <a href="/about">О магазине</a>
            <a href="/cart">Корзина (<?= (int)$cartCount ?>)</a>
        </nav>
    </header>

    <main class="container">
        <?= $content ?>
    </main>

    <footer>
        <p>© 2026 Учебный интернет-магазин</p>
    </footer>
</body>
</html>