<?php

require __DIR__ . '/../website/config/database.php';

$username = 'admin';
$password = password_hash('Admin123', PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "INSERT IGNORE INTO users (username, password)
     VALUES (?, ?)"
);

$stmt->execute([$username, $password]);

echo "Default account setup completed!";