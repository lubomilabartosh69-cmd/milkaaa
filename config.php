<?php
session_start();

define('DB_HOST', 'sql101.infinityfree.com');
define('DB_NAME', 'if0_42283596_guitar_cases');
define('DB_USER', 'if0_42283569');
define('DB_PASS', 'Iou0aDr9oUnFILU');
define('SITE_NAME', 'CaseTone');
define('SITE_TAGLINE', 'Чехлы для гитар премиум-класса');

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
            ]
        );
    }
    return $pdo;
}

function formatPrice(float $price): string
{
    return number_format($price, 0, '.', ' ') . ' ₽';
}

function getCartCount(): int
{
    $count = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $count += $item['quantity'];
        }
    }
    return $count;
}

function getCartTotal(): float
{
    $total = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }
    }
    return $total;
}

function e(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function getProductImage(string $image): string
{
    if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
        return $image;
    }
    $dir = __DIR__ . '/../assets/images/';
    if (file_exists($dir . $image)) {
        return 'assets/images/' . $image;
    }
    $base = pathinfo($image, PATHINFO_FILENAME);
    foreach (['svg', 'jpg', 'jpeg', 'png', 'webp'] as $ext) {
        $file = $base . '.' . $ext;
        if (file_exists($dir . $file)) {
            return 'assets/images/' . $file;
        }
    }
    return 'assets/images/placeholder.svg';
}

function getRussianPlural(int $number, array $forms): string
{
    $n = abs($number) % 100;
    $n1 = $n % 10;
    if ($n > 10 && $n < 20) {
        return $forms[2];
    }
    if ($n1 > 1 && $n1 < 5) {
        return $forms[1];
    }
    if ($n1 === 1) {
        return $forms[0];
    }
    return $forms[2];
}
