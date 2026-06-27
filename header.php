<?php
require_once __DIR__ . '/config.php';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$cartCount = getCartCount();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?><?= SITE_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="noise-overlay"></div>
    <header class="header" id="header">
        <div class="container header-inner">
            <a href="index.php" class="logo">
                <span class="logo-icon">♪</span>
                <span class="logo-text"><?= SITE_NAME ?></span>
            </a>
            <nav class="nav" id="nav">
                <a href="index.php" class="nav-link <?= $currentPage === 'index' ? 'active' : '' ?>">Главная</a>
                <a href="catalog.php" class="nav-link <?= $currentPage === 'catalog' ? 'active' : '' ?>">Каталог</a>
                <a href="about.php" class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>">О нас</a>
                <a href="contact.php" class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>">Контакты</a>
            </nav>
            <div class="header-actions">
                <a href="cart.php" class="cart-btn">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-badge"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>
                <button class="burger" id="burger" aria-label="Меню">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>
    <main>
