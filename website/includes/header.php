<?php
require_once __DIR__ . '/auth.php';
require_login();
$pageTitle = $pageTitle ?? 'My plants';
$activePage = $activePage ?? '';
$pageCss = $pageCss ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape_html($pageTitle) ?> | PlantCare</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <?php if ($pageCss !== ''): ?>
        <link rel="stylesheet" href="assets/css/<?= escape_html($pageCss) ?>">
    <?php endif; ?>
</head>
<body>
<div class="app-layout">
    <aside class="sidebar">
        <div class="brand">🌱 plantcare.</div>
        <nav aria-label="Main navigation">
            <a id="nav-records" class="nav-link <?= $activePage === 'records' ? 'active' : '' ?>" href="records.php">My plants</a>
            <a id="nav-add" class="nav-link <?= $activePage === 'add' ? 'active' : '' ?>" href="add-record.php">Add plant</a>
            <a id="nav-password" class="nav-link <?= $activePage === 'password' ? 'active' : '' ?>" href="change-password.php">Change password</a>
            <form method="post" action="logout.php">
                <input type="hidden" name="csrf_token" value="<?= escape_html(csrf_token()) ?>">
                <button id="logout-btn" class="btn btn-secondary" type="submit">Log out</button>
            </form>
        </nav>
    </aside>
    <main class="main-content">
