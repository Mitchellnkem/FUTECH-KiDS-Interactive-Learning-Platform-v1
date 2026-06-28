<?php
$page_title = 'Science Explorer';
require_once __DIR__ . '/../includes/functions.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/game-bootstrap.php';
?>

<div class="page-header">
    <div class="container">
        <h1>🔬 Science Explorer</h1>
        <p>Answer the science questions and discover fun facts!</p>
    </div>
</div>

<div class="game-page">
    <div class="container">
        <a class="back-link" href="../games.php">← Back to Games</a>

        <div class="game-panel" id="game">
            <div class="game-toolbar">
                <span class="game-progress">Question <span id="q-current">1</span> / <span id="q-total">6</span></span>
                <span class="game-score">Score: <span id="q-score">0</span></span>
            </div>

            <div class="quiz-question" id="question">Loading…</div>
            <div class="quiz-options" id="options"></div>
            <p class="quiz-feedback" id="feedback" aria-live="polite"></p>
        </div>

        <div class="game-panel game-result" id="result" hidden>
            <h2>Explorer Complete! 🎉</h2>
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
    const QUESTIONS = [
        { q: 'Which planet do we live on?', options: ['Mars', 'Earth', 'Jupiter'], answer: 1, fact: 'Earth is the only planet known to have life!' },
        { q: 'What do plants need to make food?', options: ['Sunlight', 'Darkness', 'Ice'], answer: 0, fact: 'Plants use sunlight in a process called photosynthesis.' },
        { q: 'How many legs does an insect have?', options: ['4', '6', '8'], answer: 1, fact: 'All insects have six legs!' },
        { q: 'What is H₂O more commonly known as?', options: ['Salt', 'Water', 'Air'], answer: 1, fact: 'Water is made of hydrogen and oxygen.' },
        { q: 'Which animal is a mammal?', options: ['Shark', 'Frog', 'Dolphin'], answer: 2, fact: 'Dolphins breathe air and feed their babies milk.' },
        { q: 'What force pulls objects toward the ground?', options: ['Gravity', 'Magnetism', 'Friction'], answer: 0, fact: 'Gravity keeps us on the ground!' },
    ];
    const POINTS_PER = 20;
    const { shuffle, saveScore, saveStatusMessage } = window.FutechGame;

    const els = {
        question: document.getElementById('question'),
        options: document.getElementById('options'),
        feedback: document.getElementById('feedback'),
        current: document.getElementById('q-current'),
        score: document.getElementById('q-score'),
        game: document.getElementById('game'),
        result: document.getElementById('result'),
    };
    document.getElementById('q-total').textContent = QUESTIONS.length;

    let order = shuffle([...QUESTIONS.keys()]);
    let index = 0, score = 0, answered = false;

    function render() {
        answered = false;
        els.feedback.textContent = '';
        els.feedback.className = 'quiz-feedback';
        els.current.textContent = index + 1;
        const item = QUESTIONS[order[index]];
        els.question.textContent = item.q;
        els.options.innerHTML = '';
        item.options.forEach((opt, i) => {
            const btn = document.createElement('button');
            btn.className = 'quiz-option';
            btn.textContent = opt;
            btn.addEventListener('click', () => choose(btn, i, item));
            els.options.appendChild(btn);
        });
    }

    function choose(btn, i, item) {
        if (answered) return;
        answered = true;
        const buttons = els.options.querySelectorAll('.quiz-option');
        buttons.forEach((b, bi) => {
            b.disabled = true;
            if (bi === item.answer) b.classList.add('correct');
        });
        if (i === item.answer) {
            score += POINTS_PER;
            els.score.textContent = score;
            els.feedback.textContent = '✅ Correct! ' + item.fact;
            els.feedback.classList.add('good');
        } else {
            btn.classList.add('wrong');
            els.feedback.textContent = '💡 ' + item.fact;
            els.feedback.classList.add('bad');
        }
        setTimeout(next, 1600);
    }

    function next() {
        index++;
        if (index >= QUESTIONS.length) return finish();
        render();
    }

    function finish() {
        els.game.hidden = true;
        els.result.hidden = false;
        document.getElementById('final-score').textContent = score;
        const status = document.getElementById('save-status');
        status.innerHTML = 'Saving…';
        saveScore('Science Explorer', score).then((res) => {
            status.innerHTML = saveStatusMessage(res);
        });
    }

    document.getElementById('play-again').addEventListener('click', function () {
        order = shuffle([...QUESTIONS.keys()]);
        index = 0; score = 0;
        els.score.textContent = 0;
        els.result.hidden = true;
        els.game.hidden = false;
        render();
    });

    render();
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
