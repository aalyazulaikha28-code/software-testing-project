<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: records.php');
    exit;
}

if (!valid_csrf()) {
    header('Location: records.php?status=invalid_csrf');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id <= 0) {
    header('Location: records.php?status=invalid_id');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM records WHERE id = :id');
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 0) {
        header('Location: records.php?status=not_found');
        exit;
    }

    header('Location: records.php?status=deleted');
    exit;
} catch (PDOException $e) {
    error_log('Delete record failed: ' . $e->getMessage());
    header('Location: records.php?status=error');
    exit;
}