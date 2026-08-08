<?php
/**
 * Run this file ONCE from the browser (e.g. http://localhost/appointment_system/database/seed_admin.php)
 * or via CLI (php seed_admin.php) after importing schema.sql.
 * It creates/updates the default admin account with a correct bcrypt hash.
 *
 * Default login created:
 *   username: admin
 *   password: admin123
 *
 * Delete this file after running it once, for security.
 */
require_once __DIR__ . '/../config/db.php';

$username = 'admin';
$plainPassword = 'admin123';
$hash = password_hash($plainPassword, PASSWORD_BCRYPT);

$check = $conn->prepare("SELECT id FROM admin WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    $update = $conn->prepare("UPDATE admin SET password = ? WHERE username = ?");
    $update->bind_param("ss", $hash, $username);
    $update->execute();
    echo "Admin password updated successfully.<br>";
} else {
    $insert = $conn->prepare("INSERT INTO admin (username, password, full_name) VALUES (?, ?, 'System Administrator')");
    $insert->bind_param("ss", $username, $hash);
    $insert->execute();
    echo "Admin account created successfully.<br>";
}

echo "You can now log in with username <b>admin</b> and password <b>admin123</b>.<br>";
echo "<strong>Please delete this file (seed_admin.php) now for security.</strong>";
