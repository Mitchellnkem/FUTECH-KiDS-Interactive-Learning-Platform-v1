<?php
/**
 * Shared helper functions: session bootstrap, output escaping, CSRF protection,
 * authentication guards and game-score persistence.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/**
 * Start the session with secure cookie settings (idempotent).
 */
function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $secure,
    ]);
    session_start();
}

/**
 * Escape a value for safe output in HTML context.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Return (creating if needed) the per-session CSRF token.
 */
function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Render a hidden CSRF input field for forms.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Validate a submitted CSRF token in constant time.
 */
function csrf_verify(?string $token): bool
{
    start_session();
    return !empty($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * True when a user is authenticated.
 */
function is_logged_in(): bool
{
    start_session();
    return isset($_SESSION['user_id']);
}

/**
 * Redirect guests to the login page.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Persist a game score for the current user. Returns false for guests.
 */
function save_score(PDO $pdo, string $gameName, int $score): bool
{
    if (!is_logged_in()) {
        return false;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO progress (user_id, game_name, score) VALUES (?, ?, ?)'
    );
    return $stmt->execute([$_SESSION['user_id'], $gameName, $score]);
}

/**
 * Aggregate progress stats for a user: games played, total points, badge count.
 *
 * @return array{games_played:int, total_points:int, badges:int}
 */
function progress_stats(PDO $pdo, int $userId): array
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) AS games_played, COALESCE(SUM(score), 0) AS total_points
         FROM progress WHERE user_id = ?'
    );
    $stmt->execute([$userId]);
    $row = $stmt->fetch() ?: ['games_played' => 0, 'total_points' => 0];

    $gamesPlayed = (int) $row['games_played'];
    $totalPoints = (int) $row['total_points'];

    // Simple badge logic: one badge per 100 points, at least one for playing.
    $badges = $gamesPlayed > 0 ? max(1, intdiv($totalPoints, 100)) : 0;

    return [
        'games_played' => $gamesPlayed,
        'total_points' => $totalPoints,
        'badges'       => $badges,
    ];
}
