<?php
/**
 * Database connection.
 *
 * Returns a configured PDO instance via $pdo. Supports MySQL (production) and
 * SQLite (zero-config local development / testing) selected with DB_DRIVER.
 * When using SQLite the schema is created automatically on first run.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    if (DB_DRIVER === 'sqlite') {
        $dir = dirname(DB_SQLITE_PATH);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $freshDatabase = !file_exists(DB_SQLITE_PATH);
        $pdo = new PDO('sqlite:' . DB_SQLITE_PATH, null, null, $options);
        $pdo->exec('PRAGMA foreign_keys = ON');

        if ($freshDatabase) {
            $schema = file_get_contents(FUTECH_BASE_PATH . '/database/schema.sqlite.sql');
            if ($schema !== false) {
                $pdo->exec($schema);
            }
        }
    } else {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            DB_HOST,
            DB_PORT,
            DB_NAME
        );
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    if (APP_DEBUG) {
        die('Database connection failed: ' . $e->getMessage());
    }
    die('Sorry, we could not connect to the database right now. Please try again later.');
}
