<?php
// Shared temporary landing page. Member 3 replaces this content with
// the actual search/list/sort/filter module; retain require_login().
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/config/database.php';

$pageTitle = 'My plants';
$activePage = 'records';
require __DIR__ . '/includes/header.php';

$q = trim($_GET['q'] ?? '');
$gender = trim($_GET['gender'] ?? '');
$sort = $_GET['sort'] ?? 'id';
$dir = strtoupper($_GET['dir'] ?? 'ASC');

$sortColumns = [
    'id'            => 'id',
    'name'          => 'name',
    'gender'        => 'gender',
    'plant_type'    => 'plant_type',
    'watering_date' => 'watering_date',
    'location'      => 'location',
];
$orderBy = $sortColumns[$sort] ?? 'id';
$dir = $dir === 'DESC' ? 'DESC' : 'ASC';

$allowedGender = ['Male', 'Female'];
if ($gender !== '' && !in_array($gender, $allowedGender, true)) {
    $gender = '';
}

$where = [];
$params = [];

if ($q !== '') {
    $where[] = '(name LIKE :q OR phone LIKE :q OR email LIKE :q OR plant_type LIKE :q OR location LIKE :q)';
    $params[':q'] = '%' . $q . '%';
}

if ($gender !== '') {
    $where[] = 'gender = :gender';
    $params[':gender'] = $gender;
}

$sql = 'SELECT id, name, phone, email, state, gender, plant_type, watering_date, location FROM records';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= " ORDER BY {$orderBy} {$dir}, id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<header class="page-header">
    <h1 id="records-heading">My plant collection</h1>
    <p class="text-muted">Welcome, <?= escape_html((string) $_SESSION['username']) ?>.</p>
</header>

<section class="card">
    <h2>Plant records</h2>

    <form method="GET" action="records.php" class="filter-bar">
        <input
            type="text"
            name="q"
            value="<?= escape_html($q) ?>"
            placeholder="Search name, plant, location..."
            aria-label="Search records"
        >

        <select name="gender" aria-label="Filter by gender">
            <option value="">All genders</option>
            <option value="Male" <?= $gender === 'Male' ? 'selected' : '' ?>>Male</option>
            <option value="Female" <?= $gender === 'Female' ? 'selected' : '' ?>>Female</option>
        </select>

        <select name="sort" aria-label="Sort by column">
            <option value="id" <?= $sort === 'id' ? 'selected' : '' ?>>ID</option>
            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name</option>
            <option value="gender" <?= $sort === 'gender' ? 'selected' : '' ?>>Gender</option>
            <option value="plant_type" <?= $sort === 'plant_type' ? 'selected' : '' ?>>Plant Type</option>
            <option value="watering_date" <?= $sort === 'watering_date' ? 'selected' : '' ?>>Watering Date</option>
            <option value="location" <?= $sort === 'location' ? 'selected' : '' ?>>Location</option>
        </select>

        <select name="dir" aria-label="Sort direction">
            <option value="ASC" <?= $dir === 'ASC' ? 'selected' : '' ?>>Ascending (ASC)</option>
            <option value="DESC" <?= $dir === 'DESC' ? 'selected' : '' ?>>Descending (DESC)</option>
        </select>

        <button type="submit">Search / Apply</button>
        <a href="records.php">Reset</a>
    </form>

    <?php if (!$rows): ?>
        <p class="text-muted">No matching records found.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Plant Type</th>
                        <th>Watering Date</th>
                        <th>Location</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>State</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= escape_html((string) $row['id']) ?></td>
                            <td><?= escape_html((string) $row['name']) ?></td>
                            <td><?= escape_html((string) $row['gender']) ?></td>
                            <td><?= escape_html((string) $row['plant_type']) ?></td>
                            <td><?= escape_html((string) $row['watering_date']) ?></td>
                            <td><?= escape_html((string) $row['location']) ?></td>
                            <td><?= escape_html((string) $row['phone']) ?></td>
                            <td><?= escape_html((string) $row['email']) ?></td>
                            <td><?= escape_html((string) $row['state']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
