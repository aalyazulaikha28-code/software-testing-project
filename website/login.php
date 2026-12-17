<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: records.php');
    exit;
}
$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (!valid_csrf()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && $user['username'] === $username && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];
            unset($_SESSION['csrf_token']);
            header('Location: records.php');
            exit;
        }
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in | PlantCare</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-intro" aria-label="PlantCare">
            <div class="brand">🌱 plantcare.</div>
            <h1>Make room for a little green.</h1>
            <p>Keep your plant collection and care records in one place.</p>
            <div class="leaf-art" aria-hidden="true">🪴</div>
        </section>
        <section class="login-panel card">
            <h2>Welcome back</h2>
            <p class="text-muted">Log in to manage your plants.</p>
            <?php if ($error !== ''): ?>
                <div id="login-error" class="alert alert-error" role="alert"><?= escape_html($error) ?></div>
            <?php endif; ?>
            <form method="post" action="login.php">
                <input type="hidden" name="csrf_token" value="<?= escape_html(csrf_token()) ?>">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input id="username" name="username" value="<?= escape_html($username) ?>" autocomplete="username" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <button class="btn btn-primary login-submit" id="login-btn" type="submit">Log in</button>
            </form>
        </section>
    </main>
</body>
</html>
