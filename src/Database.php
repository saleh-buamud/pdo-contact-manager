<?php
// src/Database.php
// Simple Database helper that returns a PDO connection configured for MySQL.
// The class wraps PDO creation and exposes getConnection().
declare(strict_types=1);

class Database
{
    private string $host;
    private string $dbname;
    private string $user;
    private string $pass;
    private string $charset;

    private ?PDO $pdo = null;

    public function __construct(array $config)
    {
        $this->host = $config['host'];
        $this->dbname = $config['name'];
        $this->user = $config['user'];
        $this->pass = $config['pass'];
        $this->charset = $config['charset'] ?? 'utf8mb4';
    }

    public function getConnection(): PDO
    {
        if ($this->pdo instanceof PDO)
            return $this->pdo;

        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $this->host, $this->dbname, $this->charset);
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        // Create PDO instance with recommended options:
        // - ERRMODE_EXCEPTION: throw exceptions on DB errors
        // - DEFAULT_FETCH_MODE: associative arrays
        // - EMULATE_PREPARES: disabled so native prepares are used when available
        $this->pdo = new PDO($dsn, $this->user, $this->pass, $options);
        assert($this->pdo instanceof PDO);
        return $this->pdo;
    }
}
