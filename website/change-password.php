<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/config/database.php';

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    if (!valid_csrf()) {
        $error = 'Your session expired. Please try again.';
    } elseif (preg_match('/^.{8,}$/us', $new) !== 1) {
        $error = 'New password must be at least 8 characters.';
    } elseif (preg_match('/^.{8,}$/us', $confirm) !== 1) {
        $error = 'Confirm password must be at least 8 characters.';
    } elseif ($new !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!preg_match('/[A-Z]/', $new)
        || !preg_match('/[a-z]/', $new)
        || !preg_match('/[0-9]/', $new)
        || !preg_match('/[^\p{L}\p{N}\s]/u', $new)) {
        $error = 'New password must include an uppercase letter, a lowercase letter, a number and a special symbol.';
    } else {
        $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['user_id']]);
        session_regenerate_id(true);
        $success = 'Password changed successfully.';
    }
}
$pageTitle = 'Change password';
$activePage = 'password';
$pageCss = 'change-password.css';
require __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <h1>Account settings</h1>
    <p class="text-muted">Manage your PlantCare password.</p>
</header>
<section class="card password-card">
    <h2>Change password</h2>
    <?php if ($error !== ''): ?>
        <div id="change-error" class="alert alert-error" role="alert"><?= escape_html($error) ?></div>
    <?php endif; ?>
    <?php if ($success !== ''): ?>
        <div id="change-success" class="alert alert-success" role="status"><?= escape_html($success) ?></div>
    <?php endif; ?>
    <form method="post" action="change-password.php">
        <input type="hidden" name="csrf_token" value="<?= escape_html(csrf_token()) ?>">
        <div class="form-group">
            <label class="form-label" for="new-password">New password</label>
            <div class="password-control">
                <input id="new-password" name="new_password" type="password" autocomplete="new-password" required>
                <button id="toggle-new-password" type="button" class="btn btn-secondary password-toggle" data-password-target="new-password" aria-controls="new-password" aria-pressed="false" aria-label="Show new password">Show</button>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="confirm-password">Confirm new password</label>
            <div class="password-control">
                <input id="confirm-password" name="confirm_password" type="password" autocomplete="new-password" required>
                <button id="toggle-confirm-password" type="button" class="btn btn-secondary password-toggle" data-password-target="confirm-password" aria-controls="confirm-password" aria-pressed="false" aria-label="Show confirmation password">Show</button>
            </div>
            <p class="text-muted password-hint">Use at least 8 characters, including one uppercase letter, one lowercase letter, one number and one special symbol.</p>
        </div>
        <button id="change-password-btn" class="btn btn-primary" type="submit">Update password</button>
        <a class="btn btn-secondary" href="records.php">Cancel</a>
    </form>
</section>
<script src="assets/js/password-visibility.js" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
