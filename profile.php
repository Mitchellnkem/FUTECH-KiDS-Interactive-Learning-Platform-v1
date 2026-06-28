<?php
$page_title = 'My Profile';
require_once 'includes/functions.php';
require_login();

$user_id = (int) $_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    // User row vanished (e.g. deleted) — clear the stale session.
    session_destroy();
    header('Location: login.php');
    exit;
}

$progress_stmt = $pdo->prepare(
    'SELECT game_name, score, completed_at FROM progress WHERE user_id = ? ORDER BY completed_at DESC LIMIT 5'
);
$progress_stmt->execute([$user_id]);
$progress = $progress_stmt->fetchAll();

$stats = progress_stats($pdo, $user_id);

// Achievements are unlocked from real progress data.
$achievements = [
    [
        'icon'     => '⭐',
        'name'     => 'First Game',
        'desc'     => 'Play your first game',
        'unlocked' => $stats['games_played'] >= 1,
    ],
    [
        'icon'     => '🎯',
        'name'     => 'Getting Started',
        'desc'     => 'Earn 100 points',
        'unlocked' => $stats['total_points'] >= 100,
    ],
    [
        'icon'     => '🔥',
        'name'     => 'On a Roll',
        'desc'     => 'Play 5 games',
        'unlocked' => $stats['games_played'] >= 5,
    ],
    [
        'icon'     => '🏆',
        'name'     => 'Champion',
        'desc'     => 'Earn 500 points',
        'unlocked' => $stats['total_points'] >= 500,
    ],
];

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>My Profile</h1>
        <p>Welcome back, <?php echo e($user['username']); ?>!</p>
    </div>
</div>

<div class="profile-content">
    <div class="container">
        <div class="progress-stats profile-summary">
            <div class="stat">
                <span class="stat-number"><?php echo (int) $stats['games_played']; ?></span>
                <span class="stat-label">Games Played</span>
            </div>
            <div class="stat">
                <span class="stat-number"><?php echo (int) $stats['total_points']; ?></span>
                <span class="stat-label">Points Earned</span>
            </div>
            <div class="stat">
                <span class="stat-number"><?php echo (int) $stats['badges']; ?></span>
                <span class="stat-label">Badges</span>
            </div>
        </div>

        <div class="profile-grid">
            <div class="profile-info">
                <h2>Your Information</h2>
                <div class="info-card">
                    <div class="info-item">
                        <span class="info-label">Full Name:</span>
                        <span class="info-value"><?php echo e($user['full_name']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Username:</span>
                        <span class="info-value"><?php echo e($user['username']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value"><?php echo e($user['email']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Age:</span>
                        <span class="info-value"><?php echo $user['age'] !== null ? (int) $user['age'] : '—'; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Member Since:</span>
                        <span class="info-value"><?php echo e(date('F j, Y', strtotime($user['created_at']))); ?></span>
                    </div>
                </div>
            </div>

            <div class="profile-progress">
                <h2>Recent Activity</h2>
                <?php if (count($progress) > 0): ?>
                    <div class="progress-list">
                        <?php foreach ($progress as $game): ?>
                            <div class="progress-item">
                                <div class="game-name"><?php echo e($game['game_name']); ?></div>
                                <div class="game-score">Score: <?php echo (int) $game['score']; ?></div>
                                <div class="game-date"><?php echo e(date('M j, Y', strtotime($game['completed_at']))); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>You haven't played any games yet. <a href="games.php">Start playing now!</a></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="achievements">
            <h2>Your Achievements</h2>
            <div class="badges-grid">
                <?php foreach ($achievements as $badge): ?>
                    <div class="badge<?php echo $badge['unlocked'] ? '' : ' locked'; ?>">
                        <div class="badge-icon"><?php echo $badge['icon']; ?></div>
                        <div class="badge-name"><?php echo e($badge['name']); ?></div>
                        <div class="badge-desc"><?php echo e($badge['desc']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
