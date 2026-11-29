<?php

if (PHP_SAPI !== 'cli') {
    exit('Access denied');
}

require_once __DIR__ . '/db.php';

$username = 'admin';

$password = readline('Enter admin password: ');

if (strlen($password) < 12) {
    exit('Password must be at least 12 characters.');
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO admins (username, password)
          VALUES (?, ?)";

$statement = $conn->prepare($query);
$statement->execute([$username, $hashedPassword]);

echo "Admin account created successfully.";