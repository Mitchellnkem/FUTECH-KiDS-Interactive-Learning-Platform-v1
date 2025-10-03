<?php include 'includes/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>Fun Games</h1>
        <p>Play and learn at the same time!</p>
    </div>
</div>

<div class="games-content">
    <div class="container">
        <div class="games-grid">
            <div class="game-card">
                <h3>Math Quiz</h3>
                <p>Test your math skills with fun quizzes!</p>
                <div class="game-difficulty">
                    <span class="difficulty-label">Difficulty:</span>
                    <span class="difficulty-easy">Easy</span>
                </div>
                <a href="games/math-quiz.php" class="btn btn-primary">Play Now</a>
            </div>
            
            <div class="game-card">
                <h3>Memory Match</h3>
                <p>Find matching pairs and improve your memory!</p>
                <div class="game-difficulty">
                    <span class="difficulty-label">Difficulty:</span>
                    <span class="difficulty-medium">Medium</span>
                </div>
                <a href="games/memory-game.php" class="btn btn-primary">Play Now</a>
            </div>
            
            <div class="game-card">
                <h3>Word Builder</h3>
                <p>Create words from given letters!</p>
                <div class="game-difficulty">
                    <span class="difficulty-label">Difficulty:</span>
                    <span class="difficulty-medium">Medium</span>
                </div>
                <a href="games/word-builder.php" class="btn btn-primary">Play Now</a>
            </div>
            
            <div class="game-card">
                <h3>Science Explorer</h3>
                <p>Learn science facts through interactive exploration!</p>
                <div class="game-difficulty">
                    <span class="difficulty-label">Difficulty:</span>
                    <span class="difficulty-easy">Easy</span>
                </div>
                <a href="games/science-explorer.php" class="btn btn-primary">Play Now</a>
            </div>
        </div>
        
        <?php if(isset($_SESSION['user_id'])): ?>
        <div class="user-progress">
            <h2>Your Progress</h2>
            <div class="progress-stats">
                <div class="stat">
                    <span class="stat-number">5</span>
                    <span class="stat-label">Games Played</span>
                </div>
                <div class="stat">
                    <span class="stat-number">320</span>
                    <span class="stat-label">Points Earned</span>
                </div>
                <div class="stat">
                    <span class="stat-number">3</span>
                    <span class="stat-label">Badges</span>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>