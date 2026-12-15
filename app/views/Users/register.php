<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | E-commerce</title>
    <link rel="stylesheet" href="/assets/CSS/login.css">
</head>

<body>
    <main class="login-page">
        <section class="login-card compact" aria-labelledby="register-title">
            <a class="brand" href="#" aria-label="Store">
                <span class="brand-mark" aria-hidden="true">S</span>
                <span>Store</span>
            </a>

            <div class="login-heading">
                <p class="eyebrow">Create account</p>
                <h1 id="register-title">Registration</h1>
                <p class="intro">Sign up to start shopping.</p>
            </div>

            <form action="/public/index.php?page=users/register/submit" method="post">
                <div class="field-row">
                    <div class="field">
                        <label for="name">Name</label>
                        <input id="name" type="text" name="name" autocomplete="name" required>
                    </div>
                    <div class="field">
                        <label for="login">Login</label>
                        <input id="login" type="text" name="login" autocomplete="username" required>
                    </div>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" autocomplete="email" required>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="pass">Password</label>
                        <input id="pass" type="password" name="pass" autocomplete="new-password" required>
                    </div>
                    <div class="field">
                        <label for="conf_pass">Confirm password</label>
                        <input id="conf_pass" type="password" name="conf_pass" autocomplete="new-password" required>
                    </div>
                </div>

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                <button type="submit" name="action" value="sign up">Sign up</button>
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