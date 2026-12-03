<?php
if ($action === 'login') {
    $u = one('SELECT * FROM users WHERE username=?', [trim($_POST['username'] ?? '')]);
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $u;
        redirect('index.php');
    }
    flash('Login tidak valid.');
    redirect('index.php');
}
if (!me()) {
?>
<!doctype html>
<html lang="id">
    <head>
    <meta charset="utf-8">
    <meta
        name="viewport"
        content="width=device-width,initial-scale=1"
    >
    <title>Login | Sistem Pembinaan Karyawan</title>
    <link
        rel="stylesheet"
        href="assets/style.css?v=<?= filemtime(__DIR__ . '/../assets/style.css') ?>"
    >
    </head>
    <body class="login">
        <div class="login-layout">
            <form method="post" class="loginbox" aria-label="Login">
            <header class="login-heading">
                <img class="login-logo" src="assets/logo.jpg" alt="Astrido" width="300" height="300">
                <svg class="login-user-icon" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <circle cx="24" cy="15" r="8" />
                    <path d="M9 41v-4a15 15 0 0 1 30 0v4" />
                </svg>
            </header>
            <input type="hidden" name="action" value="login">
            <label for="login-username">Username
                <input id="login-username" required name="username" autocomplete="username" autocapitalize="none" spellcheck="false">
            </label>
            <label for="login-password">Password
                <input id="login-password" required type="password" name="password" autocomplete="current-password">
            </label>
            <button type="submit">Login</button>
            <?php if (!empty($_SESSION['flash'])): ?>
                <small class="login-error" role="alert"><?= h($_SESSION['flash']) ?></small>
            <?php endif; ?>
            <?php unset($_SESSION['flash']); ?>
            </form>
        </div>
    </body>
</html><?php
    exit();
}
