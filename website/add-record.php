<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/config/database.php';

$errors = [];
$success = '';

$plantName = '';
$species = '';
$careNotes = '';
$wateringInterval = '7';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plantName = trim((string) ($_POST['plant_name'] ?? ''));
    $species = trim((string) ($_POST['species'] ?? ''));
    $wateringInterval = trim((string) ($_POST['watering_interval'] ?? ''));
    $careNotes = trim((string) ($_POST['care_notes'] ?? ''));

    if (!valid_csrf()) {
        $errors[] = 'Your session expired. Please try again.';
    }
    if ($plantName === '' || mb_strlen($plantName) < 2 || mb_strlen($plantName) > 100) {
        $errors[] = 'Plant name must be between 2 and 100 characters.';
    }
    if ($species !== '' && mb_strlen($species) > 100) {
        $errors[] = 'Species must not exceed 100 characters.';
    }
    if (filter_var($wateringInterval, FILTER_VALIDATE_INT) === false
        || (int) $wateringInterval < 1
        || (int) $wateringInterval > 365) {
        $errors[] = 'Watering interval must be a whole number between 1 and 365 days.';
    }
    if (mb_strlen($careNotes) > 500) {
        $errors[] = 'Care notes must not exceed 500 characters.';
    }

    if (empty($errors)) {
        // Tukar nama jadual/kolum jika berbeza dalam database.sql
        $stmt = $pdo->prepare(
            'INSERT INTO plants (user_id, plant_name, species, watering_interval_days, care_notes)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            (int) $_SESSION['user_id'],
            $plantName,
            $species !== '' ? $species : null,
            (int) $wateringInterval,
            $careNotes !== '' ? $careNotes : null,
        ]);

        $success = 'Plant record added successfully.';
        $plantName = '';
        $species = '';
        $careNotes = '';
        $wateringInterval = '7';
    }
}

$pageTitle = 'Add plant record';
$activePage = 'add';
$pageCss = 'add-record.css';
require __DIR__ . '/includes/header.php';
?>
<header class="page-header">
    <h1>Add plant record</h1>
    <p class="text-muted">Create a new entry in your PlantCare collection.</p>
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

        <div class="form-group">
            <label class="form-label" for="plant-name">Plant name</label>
            <input
                id="plant-name"
                name="plant_name"
                type="text"
                maxlength="100"
                required
                value="<?= escape_html($plantName) ?>"
                placeholder="e.g. Monstera Deliciosa"
            >
            <small class="field-error" data-error-for="plant-name"></small>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="species">Species (optional)</label>
                <input
                    id="species"
                    name="species"
                    type="text"
                    maxlength="100"
                    value="<?= escape_html($species) ?>"
                    placeholder="e.g. Araceae"
                >
                <small class="field-error" data-error-for="species"></small>
            </div>

            <div class="form-group">
                <label class="form-label" for="watering-interval">Watering interval (days)</label>
                <input
                    id="watering-interval"
                    name="watering_interval"
                    type="number"
                    min="1"
                    max="365"
                    step="1"
                    required
                    value="<?= escape_html($wateringInterval) ?>"
                >
                <small class="field-error" data-error-for="watering-interval"></small>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="care-notes">Care notes (optional)</label>
            <textarea
                id="care-notes"
                name="care_notes"
                rows="4"
                maxlength="500"
                placeholder="Sunlight, soil mix, or fertilizer notes..."
            ><?= escape_html($careNotes) ?></textarea>
            <div class="field-meta">
                <small class="field-error" data-error-for="care-notes"></small>
                <span class="text-muted char-counter" id="notes-counter">0 / 500</span>
            </div>
        </div>

        <div class="form-actions">
            <button id="save-record-btn" class="btn btn-primary" type="submit">Save record</button>
            <a class="btn btn-secondary" href="records.php">Back to list</a>
        </div>
    </form>
</section>

<script src="assets/js/add-record-validation.js" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
