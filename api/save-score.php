<?php
/**
 * JSON endpoint that records a game score for the logged-in user.
 * Expects a POST with: game (string, allow-listed), score (int), csrf_token.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
start_session();

header('Content-Type: application/json');

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['ok' => false, 'error' => 'Method not allowed']);
}

if (!is_logged_in()) {
    respond(401, ['ok' => false, 'error' => 'You must be logged in to save scores.']);
}

if (!csrf_verify($_POST['csrf_token'] ?? null)) {
    respond(419, ['ok' => false, 'error' => 'Invalid session token.']);
}

$allowed_games = [
    'Math Quiz',
    'Memory Match',
    'Word Builder',
    'Science Explorer',
];

$game = trim($_POST['game'] ?? '');
$score = filter_input(INPUT_POST, 'score', FILTER_VALIDATE_INT);

if (!in_array($game, $allowed_games, true)) {
    respond(422, ['ok' => false, 'error' => 'Unknown game.']);
}

if ($score === false || $score === null || $score < 0 || $score > 100000) {
    respond(422, ['ok' => false, 'error' => 'Invalid score.']);
}

if (save_score($pdo, $game, $score)) {
    $stats = progress_stats($pdo, (int) $_SESSION['user_id']);
    respond(200, ['ok' => true, 'stats' => $stats]);
}

respond(500, ['ok' => false, 'error' => 'Could not save score.']);
