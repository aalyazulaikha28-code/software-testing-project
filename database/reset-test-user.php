<?php
// Only for the local, disposable demo account. Never deploy on a public server.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
require __DIR__ . '/../website/config/database.php';
$stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?) ON DUPLICATE KEY UPDATE username = VALUES(username), password = ?');
$hash = password_hash('Admin123', PASSWORD_DEFAULT);
$stmt->execute(['admin', $hash, $hash]);
echo "Local demo account reset.\n";
