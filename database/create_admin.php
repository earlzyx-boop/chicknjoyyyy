<?php
/**
 * One-time helper to create an admin account (run it from a terminal):
 *   php database/create_admin.php admin@chicknjoy.com YourPassword123
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}
require __DIR__ . '/../config/db.php';

$email    = strtolower(trim($argv[1] ?? ''));
$password = $argv[2] ?? '';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
    exit("Usage: php database/create_admin.php <email> <password (6+ chars)>\n");
}

$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET, DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$stmt = $pdo->prepare(
    "INSERT INTO users (email, password_hash, role) VALUES (?, ?, 'admin')
     ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), role = 'admin'"
);
$stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
echo "Admin account ready: $email\n";
