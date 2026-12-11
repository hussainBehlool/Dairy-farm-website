<?php
/**
 * MySQL connection for the DayFresh website.
 *
 * Defaults match a standard XAMPP install (user "root", empty password).
 * Change the values below (or set the DB_* environment variables) to match
 * your own MySQL server.
 */

declare(strict_types=1);

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$dbName = getenv('DB_NAME') ?: 'dayfresh_dairy';
$dbPort = (int) (getenv('DB_PORT') ?: 3306);

// 1. Connect to the MySQL server (without selecting a database yet).
$conn = @new mysqli($dbHost, $dbUser, $dbPass, '', $dbPort);

if ($conn->connect_error) {
    http_response_code(500);
    die(
        '<h2>Database connection failed</h2>' .
        '<p>' . htmlspecialchars($conn->connect_error, ENT_QUOTES, 'UTF-8') . '</p>' .
        '<p>Make sure MySQL is running in XAMPP and that the credentials in <code>db.php</code> are correct.</p>'
    );
}

$conn->set_charset('utf8mb4');

// 2. Create the database and table automatically on first run.
$conn->query(
    "CREATE DATABASE IF NOT EXISTS `{$dbName}`
     CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
);

if (!$conn->select_db($dbName)) {
    http_response_code(500);
    die('Could not select the database: ' . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}

$conn->query(
    "CREATE TABLE IF NOT EXISTS contact_messages (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        phone VARCHAR(30) NOT NULL DEFAULT '',
        topic VARCHAR(60) NOT NULL DEFAULT '',
        message TEXT NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
);
