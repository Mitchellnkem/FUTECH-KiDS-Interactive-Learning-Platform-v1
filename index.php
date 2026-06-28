<?php
$page_title = 'Home';
include 'includes/header.php';
?>
<div class="hero">
    <div class="container">
        <h2>Welcome to FUTECH KiDS!</h2>
        <p>Where learning meets fun! Explore exciting games and educational content designed just for you.</p>
        <?php if (!is_logged_in()): ?>
            <div class="cta-buttons">
                <a href="register.php" class="btn btn-primary">Join Now</a>
                <a href="learning.php" class="btn btn-secondary">Explore Learning</a>
            </div>
        <?php else: ?>
            <div class="welcome-user">
                <h3>Hello, <?php echo e($_SESSION['username']); ?>!</h3>
                <p>Ready to continue your learning adventure?</p>
                <a href="games.php" class="btn btn-primary">Play Games</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="features">
    <div class="container">
        <h2>What You'll Find Here</h2>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">🎮</div>
                <h3>Fun Games</h3>
                <p>Interactive games that make learning exciting and engaging.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📚</div>
                <h3>Educational Content</h3>
                <p>Learn new things in a way that's easy and enjoyable.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏆</div>
                <h3>Earn Rewards</h3>
                <p>Complete challenges and track your progress with our reward system.</p>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
