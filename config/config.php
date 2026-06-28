<?php
/**
 * Application configuration & lightweight .env loader.
 *
 * Configuration is read from environment variables so that the same code runs
 * in development and production without edits. A local `.env` file (ignored by
 * git) can be used to override the defaults below.
 */

declare(strict_types=1);

if (!defined('FUTECH_BASE_PATH')) {
    define('FUTECH_BASE_PATH', dirname(__DIR__));
}

/**
 * Parse a simple KEY=VALUE `.env` file and populate the environment.
 */
function load_env(string $path): void
{
    if (!is_readable($path)) {
        return;
    }

    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        [$name, $value] = array_pad(explode('=', $line, 2), 2, '');
        $name = trim($name);
        $value = trim($value);

        // Strip optional surrounding quotes.
        if (strlen($value) >= 2 && ($value[0] === '"' || $value[0] === "'")) {
            $value = substr($value, 1, -1);
        }

        if ($name !== '' && getenv($name) === false) {
            putenv("$name=$value");
            $_ENV[$name] = $value;
        }
    }
}

load_env(FUTECH_BASE_PATH . '/.env');

/**
 * Read a configuration value from the environment with a fallback default.
 */
function env(string $key, ?string $default = null): ?string
{
    $value = getenv($key);
    return $value === false ? $default : $value;
}

// Database driver: "sqlite" (zero-config, great for local dev/testing) or "mysql".
define('DB_DRIVER', env('DB_DRIVER', 'sqlite'));
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_NAME', env('DB_NAME', 'futech_kids'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('DB_PORT', env('DB_PORT', '3306'));
// Path used when DB_DRIVER is sqlite.
define('DB_SQLITE_PATH', env('DB_SQLITE_PATH', FUTECH_BASE_PATH . '/data/futech_kids.sqlite'));

// Show detailed errors only when explicitly in development.
define('APP_DEBUG', filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL));
