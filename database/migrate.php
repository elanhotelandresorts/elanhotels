<?php
declare(strict_types=1);

/**
 * ÉLAN Jawai — SQL Migration Runner
 *
 * Usage (CLI / Hostinger SSH):
 *   php database/migrate.php
 *
 * Usage (HTTPS if SSH unavailable — requires MIGRATE_TOKEN in .env):
 *   https://your-domain.com/database/migrate.php?token=YOUR_MIGRATE_TOKEN
 */

require_once dirname(__DIR__) . '/config/database.php';

$isCli = (PHP_SAPI === 'cli');
if (!$isCli) {
    $expected = env_val('MIGRATE_TOKEN', '');
    $provided = (string) ($_GET['token'] ?? '');
    if ($expected === '' || !hash_equals($expected, $provided)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        echo "Forbidden.\n";
        exit;
    }
    header('Content-Type: text/plain; charset=utf-8');
}

function out(string $msg): void
{
    echo $msg . "\n";
}

try {
    $pdo = Database::requireConnection();

    // Ensure migrations tracking table exists
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `schema_migrations` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `migration` VARCHAR(255) NOT NULL,
            `applied_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uq_migration` (`migration`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $appliedStmt = $pdo->query('SELECT `migration` FROM `schema_migrations`');
    $applied = array_flip($appliedStmt->fetchAll(PDO::FETCH_COLUMN));

    $files = glob(__DIR__ . '/migrations/*.sql') ?: [];
    sort($files, SORT_STRING);

    if ($files === []) {
        out('No migration files found.');
        exit(0);
    }

    $ran = 0;
    foreach ($files as $file) {
        $name = basename($file);
        if (isset($applied[$name])) {
            out("[SKIP] {$name} (already applied)");
            continue;
        }

        $sql = file_get_contents($file);
        if ($sql === false) {
            throw new RuntimeException("Could not read migration file: {$name}");
        }

        // Split statements cleanly on semicolons at end of lines
        $statements = preg_split('/;\s*(\r?\n|$)/', $sql) ?: [];
        $pdo->beginTransaction();
        try {
            foreach ($statements as $stmt) {
                $stmt = trim($stmt);
                if ($stmt === '' || preg_match('/^(--|#)/', $stmt)) {
                    // Strip leading comment-only lines and re-check
                    $lines = array_filter(
                        explode("\n", $stmt),
                        static fn(string $l): bool => !preg_match('/^\s*(--|#)/', $l) && trim($l) !== ''
                    );
                    $stmt = trim(implode("\n", $lines));
                    if ($stmt === '') {
                        continue;
                    }
                }
                $pdo->exec($stmt);
            }

            $ins = $pdo->prepare('INSERT INTO `schema_migrations` (`migration`) VALUES (?)');
            $ins->execute([$name]);

            if ($pdo->inTransaction()) {
                $pdo->commit();
            }
            out("[OK]   {$name}");
            $ran++;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw new RuntimeException("Migration {$name} failed: " . $e->getMessage(), 0, $e);
        }
    }

    out($ran > 0 ? "Completed {$ran} migration(s)." : 'Database is up to date.');
} catch (Throwable $e) {
    if (!$isCli) {
        http_response_code(500);
    }
    out('[ERROR] ' . $e->getMessage());
    exit(1);
}
