<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | E-commerce</title>
    <link rel="stylesheet" href="/assets/CSS/login.css">
</head>

<body>
    <main class="login-page">
        <section class="login-card" aria-labelledby="login-title">
            <a class="brand" href="#" aria-label="Store Admin">
                <span class="brand-mark" aria-hidden="true">S</span>
                <span>Store Admin</span>
            </a>

            <div class="login-heading">
                <p class="eyebrow">Admin portal</p>
                <h1 id="login-title">Welcome back</h1>
                <p class="intro">Sign in to manage your store.</p>
            </div>

            <form action="/public/index.php?page=admin/login/submit" method="post">
                <label for="login">Username</label>
                <input id="login" type="text" name="login" autocomplete="username" required>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>

                <button type="submit">Sign in</button>
            </form>

            <?php if (isset($_SESSION['error'])): ?>
                <p class="error-message" role="alert">
                    <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
        </section>
    </main>
    <?php include __DIR__ . "/../partials/site_footer.php"; ?>
</body>

</html>