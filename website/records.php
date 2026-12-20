<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/config/database.php';

$status = $_GET['status'] ?? '';
$alertMessage = '';
$alertClass = 'alert-info';

switch ($status) {
    case 'deleted':
        $alertMessage = 'Record deleted successfully.';
        $alertClass = 'alert-success';
        break;
    case 'invalid_csrf':
        $alertMessage = 'Your session expired. Please refresh and try again.';
        $alertClass = 'alert-error';
        break;
    case 'invalid_id':
        $alertMessage = 'Invalid record ID.';
        $alertClass = 'alert-error';
        break;
    case 'not_found':
        $alertMessage = 'Record was not found or already deleted.';
        $alertClass = 'alert-error';
        break;
    case 'error':
        $alertMessage = 'Unable to delete record. Please try again.';
        $alertClass = 'alert-error';
        break;
}

$stmt = $pdo->query(
    'SELECT id, name, phone, email, state, gender, plant_type, watering_date, location
     FROM records
     ORDER BY id DESC'
);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'My plant collection';
$activePage = 'records';
require __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <h1>My plant collection</h1>
    <p class="text-muted">Welcome, <?= escape_html($_SESSION['username'] ?? 'admin') ?>.</p>
</header>

<?php if ($alertMessage !== ''): ?>
    <div id="records-status-alert" class="alert <?= escape_html($alertClass) ?>" role="alert">
        <?= escape_html($alertMessage) ?>
    </div>
<?php endif; ?>

<section class="card">
    <h2>Plant records</h2>

    <?php if (empty($records)): ?>
        <p class="text-muted">No records found.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>State</th>
                        <th>Gender</th>
                        <th>Plant Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $row): ?>
                        <tr>
                            <td><?= escape_html($row['name']) ?></td>
                            <td><?= escape_html($row['phone']) ?></td>
                            <td><?= escape_html($row['email']) ?></td>
                            <td><?= escape_html($row['state']) ?></td>
                            <td><?= escape_html($row['gender']) ?></td>
                            <td><?= escape_html($row['plant_type'] ?? '') ?></td>
                            <td>
                                <form class="delete-record-form"
                                      method="post"
                                      action="delete-record.php"
                                      data-record-name="<?= escape_html($row['name']) ?>">
                                    <input type="hidden" name="csrf_token" value="<?= escape_html(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<script src="assets/js/delete-record.js" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>