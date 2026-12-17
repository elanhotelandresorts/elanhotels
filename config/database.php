<?php
declare(strict_types=1);

require_once __DIR__ . '/app.php';

/**
 * Singleton MySQL PDO connection with strict prepared statements.
 * Fails gracefully if DB is temporarily unreachable so pages can log and show a clean fallback.
 */
final class Database
{
    private static ?PDO $pdo = null;
    private static ?string $lastError = null;

    public static function connect(): ?PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $host = env_val('DB_HOST', '127.0.0.1');
        $port = env_val('DB_PORT', '3306');
        $name = env_val('DB_NAME', 'elan_jawai');
        $user = env_val('DB_USER', 'root');
        $pass = env_val('DB_PASS', '');
        $charset = env_val('DB_CHARSET', 'utf8mb4');

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $host, $port, $name, $charset);

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset} COLLATE {$charset}_unicode_ci",
        ];

        try {
            self::$pdo = new PDO($dsn, $user, $pass, $options);
            self::$lastError = null;
            return self::$pdo;
        } catch (PDOException $e) {
            self::$lastError = $e->getMessage();
            error_log('[ÉLAN DB] Connection failed: ' . $e->getMessage());
            return null;
        }
    }

    public static function requireConnection(): PDO
    {
        $pdo = self::connect();
        if (!$pdo instanceof PDO) {
            throw new RuntimeException('Database connection failed: ' . (self::$lastError ?? 'Unknown error'));
        }
        return $pdo;
    }

    public static function lastError(): ?string
    {
        return self::$lastError;
    }

    /**
     * Execute a callback inside a MySQL transaction.
     */
    public static function transaction(callable $fn): mixed
    {
        $pdo = self::requireConnection();
        $pdo->beginTransaction();
        try {
            $result = $fn($pdo);
            $pdo->commit();
            return $result;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
