<?php
// Shared temporary landing page. Member 3 replaces this content with
// the actual search/list/sort/filter module; retain require_login().
require_once __DIR__ . '/includes/auth.php';
require_login();
$pageTitle = 'My plants';
$activePage = 'records';
require __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <h1 id="records-heading">My plant collection</h1>
    <p class="text-muted">Welcome, <?= escape_html((string) $_SESSION['username']) ?>.</p>
</header>
<section class="card">
    <h2>Plant records</h2>
    <p class="text-muted">The record listing will be added in the search module.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
