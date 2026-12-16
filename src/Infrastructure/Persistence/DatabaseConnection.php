<?php
declare(strict_types=1);

namespace LibraryPlus\Infrastructure\Persistence;

use PDO;

/**
 * Singleton Pattern: Quản lý kết nối PDO duy nhất (SQL Server / SQLite) và Transaction ACID
 */
final class DatabaseConnection
{
    private static ?DatabaseConnection $instance = null;
    private PDO $pdo;

    private function __construct(string $dsn, ?string $user = null, ?string $pass = null)
    {
        $this->pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public static function getInstance(
        string $dsn = 'sqlsrv:Server=localhost\\SQLEXPRESS;Database=LibraryPlus_OOAD',
        ?string $user = null,
        ?string $pass = null
    ): DatabaseConnection {
        if (self::$instance === null) {
            self::$instance = new self($dsn, $user, $pass);
        }
        return self::$instance;
    }

    public function getPdo(): PDO { return $this->pdo; }
    public function beginTransaction(): void { $this->pdo->beginTransaction(); }
    public function commit(): void { $this->pdo->commit(); }
    public function rollBack(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }
}
