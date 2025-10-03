<?php
include 'includes/header.php';
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get user progress
$progress_stmt = $pdo->prepare("SELECT game_name, score, completed_at FROM progress WHERE user_id = ? ORDER BY completed_at DESC LIMIT 5");
$progress_stmt->execute([$user_id]);
$progress = $progress_stmt->fetchAll();
?>

<div class="page-header">
    <div class="container">
        <h1>My Profile</h1>
        <p>Welcome back, <?php echo $user['username']; ?>!</p>
    </div>
</div>

<div class="profile-content">
    <div class="container">
        <div class="profile-grid">
            <div class="profile-info">
                <h2>Your Information</h2>
                <div class="info-card">
                    <div class="info-item">
                        <span class="info-label">Full Name:</span>
                        <span class="info-value"><?php echo $user['full_name']; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Username:</span>
                        <span class="info-value"><?php echo $user['username']; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value"><?php echo $user['email']; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Age:</span>
                        <span class="info-value"><?php echo $user['age']; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Member Since:</span>
                        <span class="info-value"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="profile-progress">
                <h2>Your Progress</h2>
                <?php if(count($progress) > 0): ?>
                    <div class="progress-list">
                        <?php foreach($progress as $game): ?>
                            <div class="progress-item">
                                <div class="game-name"><?php echo $game['game_name']; ?></div>
                                <div class="game-score">Score: <?php echo $game['score']; ?></div>
                                <div class="game-date"><?php echo date('M j, Y', strtotime($game['completed_at'])); ?></div>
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
                <div class="badge">
                    <div class="badge-icon">⭐</div>
                    <div class="badge-name">First Game</div>
                    <div class="badge-desc">Played your first game</div>
                </div>
                <div class="badge">
                    <div class="badge-icon">🔢</div>
                    <div class="badge-name">Math Whiz</div>
                    <div class="badge-desc">Completed 5 math quizzes</div>
                </div>
                <div class="badge locked">
                    <div class="badge-icon">🧠</div>
                    <div class="badge-name">Memory Master</div>
                    <div class="badge-desc">Complete memory game with perfect score</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>