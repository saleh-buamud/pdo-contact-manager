<?php
// db.php - PDO connection helper
//
// This file provides a small helper to create/share a PDO connection.
// Notes:
// - PDO is used with ATTR_EMULATE_PREPARES=false so that native prepared
//   statements are used where available (prevents some SQL injection risks).
// - ATTR_ERRMODE is set to ERRMODE_EXCEPTION so callers can catch DB errors.
// - Change DB_HOST/DB_NAME/DB_USER/DB_PASS when deploying to a different environment.
declare(strict_types=1);

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'dashboard');
define('DB_USER', 'root');
define('DB_PASS', ''); // XAMPP default: empty password for root
define('DB_CHARSET', 'utf8mb4');

function getPDO(): PDO
{
    // Return a shared PDO instance (simple singleton pattern).
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    // DSN (Data Source Name) used by PDO to connect to MySQL.
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $options = [
        // Throw exceptions on errors (recommended for server-side apps)
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // Fetch associative arrays by default
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        // Use real prepared statements when possible (safer)
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // On connection failure, return a JSON error and stop execution.
        // In production you may want to log the error and show a generic message.
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Database connection failed', 'details' => $e->getMessage()]);
        exit;
    }

    return $pdo;
}
