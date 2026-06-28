<?php
$page_title = 'Word Builder';
require_once __DIR__ . '/../includes/functions.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/game-bootstrap.php';
?>

<div class="page-header">
    <div class="container">
        <h1>🔤 Word Builder</h1>
        <p>Unscramble the letters to spell the word!</p>
    </div>
</div>

<div class="game-page">
    <div class="container">
        <a class="back-link" href="../games.php">← Back to Games</a>

        <div class="game-panel" id="game">
            <div class="game-toolbar">
                <span class="game-progress">Word <span id="w-current">1</span> / <span id="w-total">8</span></span>
                <span class="game-score">Score: <span id="w-score">0</span></span>
            </div>

            <p class="word-hint">Hint: <span id="hint"></span></p>

            <div class="word-answer" id="answer" aria-live="polite"></div>
            <div class="word-tiles" id="tiles"></div>

            <div class="word-actions">
                <button class="btn btn-secondary btn-small" id="clear">Clear</button>
                <button class="btn btn-secondary btn-small" id="shuffle">Shuffle</button>
                <button class="btn btn-primary btn-small" id="check">Check</button>
            </div>

            <p class="quiz-feedback" id="feedback" aria-live="polite"></p>
        </div>

        <div class="game-panel game-result" id="result" hidden>
            <h2>Great Job! 🎉</h2>
            <p class="result-score">You scored <span id="final-score">0</span> points</p>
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
    const WORDS = [
        { word: 'APPLE', hint: 'A red or green fruit' },
        { word: 'TIGER', hint: 'A big striped cat' },
        { word: 'WATER', hint: 'You drink it every day' },
        { word: 'HOUSE', hint: 'A place where you live' },
        { word: 'SMILE', hint: 'You do it when happy' },
        { word: 'PLANET', hint: 'Earth is one' },
        { word: 'FLOWER', hint: 'It grows in a garden' },
        { word: 'SCHOOL', hint: 'Where you learn' },
    ];
    const POINTS_PER = 15;
    const { shuffle, saveScore, saveStatusMessage } = window.FutechGame;

    const els = {
        hint: document.getElementById('hint'),
        answer: document.getElementById('answer'),
        tiles: document.getElementById('tiles'),
        feedback: document.getElementById('feedback'),
        current: document.getElementById('w-current'),
        score: document.getElementById('w-score'),
        game: document.getElementById('game'),
        result: document.getElementById('result'),
    };
    document.getElementById('w-total').textContent = WORDS.length;

    let order = shuffle([...WORDS.keys()]);
    let index = 0, score = 0, picked = [], current;

    function load() {
        picked = [];
        els.feedback.textContent = '';
        els.feedback.className = 'quiz-feedback';
        els.current.textContent = index + 1;
        current = WORDS[order[index]];
        els.hint.textContent = current.hint;
        renderAnswer();
        const letters = shuffle(current.word.split(''));
        els.tiles.innerHTML = '';
        letters.forEach((ch, i) => {
            const tile = document.createElement('button');
            tile.className = 'letter-tile';
            tile.textContent = ch;
            tile.dataset.i = i;
            tile.addEventListener('click', () => {
                if (tile.disabled) return;
                tile.disabled = true;
                picked.push({ ch, tile });
                renderAnswer();
            });
            els.tiles.appendChild(tile);
        });
    }

    function renderAnswer() {
        els.answer.innerHTML = '';
        for (let i = 0; i < current.word.length; i++) {
            const slot = document.createElement('span');
            slot.className = 'answer-slot';
            slot.textContent = picked[i] ? picked[i].ch : '';
            els.answer.appendChild(slot);
        }
    }

    function check() {
        const guess = picked.map((p) => p.ch).join('');
        if (guess.length < current.word.length) {
            els.feedback.textContent = 'Fill in all the letters first!';
            els.feedback.className = 'quiz-feedback bad';
            return;
        }
        if (guess === current.word) {
            score += POINTS_PER;
            els.score.textContent = score;
            els.feedback.textContent = 'Correct! 🎉';
            els.feedback.className = 'quiz-feedback good';
            setTimeout(next, 1000);
        } else {
            els.feedback.textContent = 'Not quite — try again!';
            els.feedback.className = 'quiz-feedback bad';
        }
    }

    function clear() {
        picked.forEach((p) => (p.tile.disabled = false));
        picked = [];
        renderAnswer();
        els.feedback.textContent = '';
    }

    function next() {
        index++;
        if (index >= WORDS.length) return finish();
        load();
    }

    function finish() {
        els.game.hidden = true;
        els.result.hidden = false;
        document.getElementById('final-score').textContent = score;
        const status = document.getElementById('save-status');
        status.innerHTML = 'Saving…';
        saveScore('Word Builder', score).then((res) => {
            status.innerHTML = saveStatusMessage(res);
        });
    }

    document.getElementById('clear').addEventListener('click', clear);
    document.getElementById('check').addEventListener('click', check);
    document.getElementById('shuffle').addEventListener('click', load);
    document.getElementById('play-again').addEventListener('click', function () {
        order = shuffle([...WORDS.keys()]);
        index = 0; score = 0;
        els.score.textContent = 0;
        els.result.hidden = true;
        els.game.hidden = false;
        load();
    });

    load();
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
