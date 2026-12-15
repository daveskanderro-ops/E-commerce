<?php
include_once __DIR__ . "/../../../config.php";
$e ??= fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$pageTitle ??= 'Store';
$cartCount = (int) ($cartCount ?? 0);

$urls = [
    'Home' => url("home"),
    'Orders' => url("user/orders"),
];
if (isset($_SESSION['user_id'])) {
    $urls['Logout'] = url("users/logout");
} else {
    $urls['Login'] = url("users/login");
    $urls['Registration'] = url("users/register");
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $e($pageTitle) ?> | E-commerce
    </title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="/assets/CSS/store.css?v=<?= filemtime(__DIR__ . '/../../../assets/CSS/store.css') ?>">
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://code.jquery.com/jquery-4.0.0.js"
        integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
    <script src="/assets/JavaScript/cart.js?v=<?= filemtime(__DIR__ . '/../../../assets/JavaScript/cart.js') ?>"></script>
</head>

<body>
    <header class="store-header">
        <a class="brand" href="<?= $e(url("home")) ?>" aria-label="Store home">
            <span class="brand-mark" aria-hidden="true">S</span>
            <span>Store</span>
        </a>
        <nav class="store-nav">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="user-name">
                    <?= $e($_SESSION['user_name'] ?? '') ?>
                </span>
            <?php endif; ?>
            <button type="button" class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="nav-links">
                <span class="menu-bars" aria-hidden="true"></span> Menu
            </button>
            <div class="nav-links" id="nav-links">
                <?php foreach ($urls as $label => $url): ?>
                    <a href="<?= $e($url) ?>">
                        <?= $e($label) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <a class="cart-link" href="<?= $e(url("cart")) ?>" aria-label="Cart,
                <?= $cartCount ?> items">
                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                <span class="cart-count" <?= $cartCount > 0 ? '' : 'hidden' ?>>
                    <?= $cartCount ?>
                </span>
            </a>
        </nav>
    </header>
    <script>
        (function () {
            var t = document.getElementById('menu-toggle'), l = document.getElementById('nav-links');
            if (!t || !l) return;
            t.addEventListener('click', function () {
                var open = l.classList.toggle('is-open');
                t.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        })();
    </script>
    <main class="store-main<?= !empty($mainClass) ? ' ' . $e($mainClass) : '' ?>">