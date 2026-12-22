<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/config/database.php';

$errors = [];
$success = '';

$name = '';
$phone = '';
$email = '';
$state = '';
$gender = '';
$plantType = '';
$wateringDate = '';
$location = '';

$allowedGenders = ['Male', 'Female', 'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $state = trim((string) ($_POST['state'] ?? ''));
    $gender = trim((string) ($_POST['gender'] ?? ''));
    $plantType = trim((string) ($_POST['plant_type'] ?? ''));
    $wateringDate = trim((string) ($_POST['watering_date'] ?? ''));
    $location = trim((string) ($_POST['location'] ?? ''));

    if (!valid_csrf()) {
        $errors[] = 'Your session expired. Please try again.';
    }
    if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 20) {
        $errors[] = 'Name must be between 2 and 20 characters.';
    }
    if ($phone === '' || mb_strlen($phone) > 20 || preg_match('/^[0-9+\-\s()]{7,20}$/', $phone) !== 1) {
        $errors[] = 'Phone number must be valid (7 to 20 characters).';
    }
    if ($email === '' || mb_strlen($email) > 50 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Please enter a valid email address (max 50 characters).';
    }
    if ($state === '' || mb_strlen($state) > 50) {
        $errors[] = 'State is required and must not exceed 50 characters.';
    }
    if (!in_array($gender, $allowedGenders, true) || mb_strlen($gender) > 10) {
        $errors[] = 'Please select a valid gender option.';
    }
    if ($plantType !== '' && mb_strlen($plantType) > 50) {
        $errors[] = 'Plant type must not exceed 50 characters.';
    }
    if ($wateringDate !== '') {
        $dt = DateTime::createFromFormat('Y-m-d', $wateringDate);
        if ($dt === false || $dt->format('Y-m-d') !== $wateringDate) {
            $errors[] = 'Watering date must be in YYYY-MM-DD format.';
        }
    }
    if ($location !== '' && mb_strlen($location) > 100) {
        $errors[] = 'Location must not exceed 100 characters.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO records (name, phone, email, state, gender, plant_type, watering_date, location)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $name,
            $phone,
            $email,
            $state,
            $gender,
            $plantType !== '' ? $plantType : null,
            $wateringDate !== '' ? $wateringDate : null,
            $location !== '' ? $location : null,
        ]);

        $success = 'Record added successfully.';
        $name = '';
        $phone = '';
        $email = '';
        $state = '';
        $gender = '';
        $plantType = '';
        $wateringDate = '';
        $location = '';
    }
}

$pageTitle = 'Add record';
$activePage = 'add';
$pageCss = 'add-record.css';
require __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <h1>Add record</h1>
    <p class="text-muted">Create a new entry in the PlantCare records table.</p>
</header>

<section class="card add-record-card">
    <h2>Record details</h2>

    <?php if (!empty($errors)): ?>
        <div id="add-record-error" class="alert alert-error" role="alert">
            <ul class="error-list">
                <?php foreach ($errors as $err): ?>
                    <li><?= escape_html($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div id="add-record-success" class="alert alert-success" role="status">
            <?= escape_html($success) ?>
        </div>
    <?php endif; ?>

    <form id="add-record-form" method="post" action="add-record.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= escape_html(csrf_token()) ?>">

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="record-name">Name</label>
                <input id="record-name" name="name" type="text" maxlength="20" required value="<?= escape_html($name) ?>" placeholder="e.g. Aina">
                <small class="field-error" data-error-for="record-name"></small>
            </div>

            <div class="form-group">
                <label class="form-label" for="record-phone">Phone</label>
                <input id="record-phone" name="phone" type="text" maxlength="20" required value="<?= escape_html($phone) ?>" placeholder="e.g. 012-3456789">
                <small class="field-error" data-error-for="record-phone"></small>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="record-email">Email</label>
                <input id="record-email" name="email" type="email" maxlength="50" required value="<?= escape_html($email) ?>" placeholder="e.g. aina@example.com">
                <small class="field-error" data-error-for="record-email"></small>
            </div>

            <div class="form-group">
                <label class="form-label" for="record-state">State</label>
                <input id="record-state" name="state" type="text" maxlength="50" required value="<?= escape_html($state) ?>" placeholder="e.g. Terengganu">
                <small class="field-error" data-error-for="record-state"></small>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="record-gender">Gender</label>
                <select id="record-gender" name="gender" required>
                    <option value="">Select gender</option>
                    <?php foreach ($allowedGenders as $g): ?>
                        <option value="<?= escape_html($g) ?>" <?= $gender === $g ? 'selected' : '' ?>><?= escape_html($g) ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="field-error" data-error-for="record-gender"></small>
            </div>

            <div class="form-group">
                <label class="form-label" for="plant-type">Plant type (optional)</label>
                <input id="plant-type" name="plant_type" type="text" maxlength="50" value="<?= escape_html($plantType) ?>" placeholder="e.g. Monstera">
                <small class="field-error" data-error-for="plant-type"></small>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="watering-date">Watering date (optional)</label>
                <input id="watering-date" name="watering_date" type="date" value="<?= escape_html($wateringDate) ?>">
                <small class="field-error" data-error-for="watering-date"></small>
            </div>

            <div class="form-group">
                <label class="form-label" for="record-location">Location (optional)</label>
                <input id="record-location" name="location" type="text" maxlength="100" value="<?= escape_html($location) ?>" placeholder="e.g. Front porch">
                <small class="field-error" data-error-for="record-location"></small>
            </div>
        </div>

        <div class="form-actions">
            <button id="save-record-btn" class="btn btn-primary" type="submit">Save record</button>
            <a class="btn btn-secondary" href="records.php">Back to list</a>
        </div>
    </form>
</section>

<script src="assets/js/add-record-validation.js?v=3" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
