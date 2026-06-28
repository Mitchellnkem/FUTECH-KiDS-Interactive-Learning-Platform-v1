<?php
$page_title = 'Games';
require_once 'includes/functions.php';
include 'includes/header.php';

$games = [
    [
        'title'      => 'Math Quiz',
        'desc'       => 'Test your math skills with fun quizzes!',
        'difficulty' => 'easy',
        'icon'       => '🔢',
        'url'        => 'games/math-quiz.php',
    ],
    [
        'title'      => 'Memory Match',
        'desc'       => 'Find matching pairs and improve your memory!',
        'difficulty' => 'medium',
        'icon'       => '🧠',
        'url'        => 'games/memory-game.php',
    ],
    [
        'title'      => 'Word Builder',
        'desc'       => 'Unscramble the letters to build the right word!',
        'difficulty' => 'medium',
        'icon'       => '🔤',
        'url'        => 'games/word-builder.php',
    ],
    [
        'title'      => 'Science Explorer',
        'desc'       => 'Learn science facts through fun questions!',
        'difficulty' => 'easy',
        'icon'       => '🔬',
        'url'        => 'games/science-explorer.php',
    ],
];
?>

<div class="page-header">
    <div class="container">
        <h1>Fun Games</h1>
        <p>Play and learn at the same time!</p>
    </div>
</div>

<div class="games-content">
    <div class="container">
        <div class="games-grid">
            <?php foreach ($games as $game): ?>
                <div class="game-card">
                    <div class="game-icon"><?php echo $game['icon']; ?></div>
                    <h3><?php echo e($game['title']); ?></h3>
                    <p><?php echo e($game['desc']); ?></p>
                    <div class="game-difficulty">
                        <span class="difficulty-label">Difficulty:</span>
                        <span class="difficulty-<?php echo e($game['difficulty']); ?>">
                            <?php echo e(ucfirst($game['difficulty'])); ?>
                        </span>
                    </div>
                    <a href="<?php echo e($game['url']); ?>" class="btn btn-primary">Play Now</a>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (is_logged_in()): ?>
            <?php $stats = progress_stats($pdo, (int) $_SESSION['user_id']); ?>
            <div class="user-progress">
                <h2>Your Progress</h2>
                <div class="progress-stats">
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
            </div>
        <?php else: ?>
            <div class="user-progress login-cta">
                <h2>Track Your Progress</h2>
                <p><a href="login.php">Log in</a> or <a href="register.php">sign up</a> to save your scores and earn badges!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
