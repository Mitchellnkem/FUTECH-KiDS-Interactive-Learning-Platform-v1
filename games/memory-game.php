<?php
$page_title = 'Memory Match';
require_once __DIR__ . '/../includes/functions.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/game-bootstrap.php';
?>

<div class="page-header">
    <div class="container">
        <h1>🧠 Memory Match</h1>
        <p>Flip the cards and find all the matching pairs!</p>
    </div>
</div>

<div class="game-page">
    <div class="container">
        <a class="back-link" href="../games.php">← Back to Games</a>

        <div class="game-panel" id="memory">
            <div class="game-toolbar">
                <span class="game-progress">Moves: <span id="moves">0</span></span>
                <span class="game-score">Pairs: <span id="pairs">0</span> / <span id="pairs-total">8</span></span>
                <button class="btn btn-secondary btn-small" id="restart">Restart</button>
            </div>
            <div class="memory-grid" id="grid"></div>
        </div>

        <div class="game-panel game-result" id="result" hidden>
            <h2>You Win! 🎉</h2>
            <p class="result-score">Finished in <span id="final-moves">0</span> moves — score <span id="final-score">0</span></p>
            <p class="result-save" id="save-status"></p>
            <div class="result-actions">
                <button class="btn btn-primary" id="play-again">Play Again</button>
                <a class="btn btn-secondary" href="../games.php">More Games</a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const EMOJIS = ['🐶', '🐱', '🦊', '🐼', '🦁', '🐸', '🐵', '🐰'];
    const { shuffle, saveScore, saveStatusMessage } = window.FutechGame;

    const grid = document.getElementById('grid');
    const movesEl = document.getElementById('moves');
    const pairsEl = document.getElementById('pairs');
    const panel = document.getElementById('memory');
    const result = document.getElementById('result');
    document.getElementById('pairs-total').textContent = EMOJIS.length;

    let first = null, lock = false, moves = 0, pairs = 0;

    function build() {
        moves = 0; pairs = 0; first = null; lock = false;
        movesEl.textContent = 0; pairsEl.textContent = 0;
        grid.innerHTML = '';
        const deck = shuffle([...EMOJIS, ...EMOJIS]);
        deck.forEach((emoji) => {
            const card = document.createElement('button');
            card.className = 'memory-card';
            card.setAttribute('aria-label', 'Hidden card');
            card.dataset.value = emoji;
            card.innerHTML = '<span class="card-face card-front">?</span>'
                + '<span class="card-face card-back">' + emoji + '</span>';
            card.addEventListener('click', () => flip(card));
            grid.appendChild(card);
        });
    }

    function flip(card) {
        if (lock || card.classList.contains('flipped') || card.classList.contains('matched')) return;
        card.classList.add('flipped');

        if (!first) { first = card; return; }

        moves++; movesEl.textContent = moves;

        if (first.dataset.value === card.dataset.value) {
            first.classList.add('matched');
            card.classList.add('matched');
            first = null;
            pairs++; pairsEl.textContent = pairs;
            if (pairs === EMOJIS.length) setTimeout(finish, 500);
        } else {
            lock = true;
            const a = first; first = null;
            setTimeout(() => {
                a.classList.remove('flipped');
                card.classList.remove('flipped');
                lock = false;
            }, 800);
        }
    }

    function finish() {
        // Fewer moves = higher score (perfect = 8 pairs in 8 moves).
        const score = Math.max(20, 200 - (moves - EMOJIS.length) * 10);
        panel.hidden = true;
        result.hidden = false;
        document.getElementById('final-moves').textContent = moves;
        document.getElementById('final-score').textContent = score;
        const status = document.getElementById('save-status');
        status.innerHTML = 'Saving…';
        saveScore('Memory Match', score).then((res) => {
            status.innerHTML = saveStatusMessage(res);
        });
    }

    function newGame() {
        result.hidden = true;
        panel.hidden = false;
        build();
    }

    document.getElementById('restart').addEventListener('click', build);
    document.getElementById('play-again').addEventListener('click', newGame);
    build();
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
