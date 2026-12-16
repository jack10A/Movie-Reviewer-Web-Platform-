<?php
// One-off migration: hash any password still stored in plain text.
// Run from the command line: php migrate_passwords.php
// Safe to run more than once; already-hashed rows are skipped.

$config = require __DIR__ . '/config.php';
$conn = new mysqli($config['host'], $config['user'], $config['pass'], $config['name'], (int) $config['port']);

if ($conn->connect_error) {
    fwrite(STDERR, "Database connection failed\n");
    exit(1);
}
$conn->set_charset('utf8mb4');

$result = $conn->query("SELECT id, password FROM users");
if (!$result) {
    fwrite(STDERR, "Could not read users\n");
    exit(1);
}

$total = 0;
$hashed = 0;
while ($row = $result->fetch_assoc()) {
    $total++;
    $info = password_get_info($row['password']);
    if (($info['algoName'] ?? 'unknown') === 'unknown') {
        $hash = password_hash($row['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hash, $row['id']);
        $stmt->execute();
        $stmt->close();
        $hashed++;
    }
}

echo "Checked {$total} users, hashed {$hashed} plain-text password(s).\n";
$conn->close();
