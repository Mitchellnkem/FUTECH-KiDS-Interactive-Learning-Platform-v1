<?php
$page_title = 'Math Quiz';
require_once __DIR__ . '/../includes/functions.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/game-bootstrap.php';
?>

<div class="page-header">
    <div class="container">
        <h1>🔢 Math Quiz</h1>
        <p>Answer 10 questions and earn points!</p>
    </div>
</div>

<div class="game-page">
    <div class="container">
        <a class="back-link" href="../games.php">← Back to Games</a>

        <div class="game-panel" id="quiz">
            <div class="game-toolbar">
                <span class="game-progress">Question <span id="q-current">1</span> / <span id="q-total">10</span></span>
                <span class="game-score">Score: <span id="q-score">0</span></span>
            </div>

            <div class="quiz-question" id="question">Loading…</div>

            <div class="quiz-options" id="options"></div>

            <p class="quiz-feedback" id="feedback" aria-live="polite"></p>
        </div>

        <div class="game-panel game-result" id="result" hidden>
            <h2>Quiz Complete! 🎉</h2>
            <p class="result-score">You scored <span id="final-score">0</span> out of <span id="max-score">100</span></p>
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
    const TOTAL = 10;
    const POINTS_PER = 10;
    const { randomInt, shuffle, saveScore, saveStatusMessage } = window.FutechGame;

    const els = {
        question: document.getElementById('question'),
        options: document.getElementById('options'),
        feedback: document.getElementById('feedback'),
        current: document.getElementById('q-current'),
        score: document.getElementById('q-score'),
        quiz: document.getElementById('quiz'),
        result: document.getElementById('result'),
        finalScore: document.getElementById('final-score'),
        saveStatus: document.getElementById('save-status'),
    };
    document.getElementById('q-total').textContent = TOTAL;
    document.getElementById('max-score').textContent = TOTAL * POINTS_PER;

    let index = 0;
    let score = 0;
    let answered = false;

    function makeQuestion() {
        const ops = ['+', '-', '×'];
        const op = ops[randomInt(0, 2)];
        let a = randomInt(2, 12), b = randomInt(2, 12), answer;
        if (op === '+') answer = a + b;
        else if (op === '-') { if (b > a) [a, b] = [b, a]; answer = a - b; }
        else answer = a * b;

        const choices = new Set([answer]);
        while (choices.size < 4) {
            const offset = randomInt(1, 6) * (Math.random() < 0.5 ? -1 : 1);
            const distractor = answer + offset;
            if (distractor >= 0) choices.add(distractor);
        }
        return { text: `${a} ${op} ${b} = ?`, answer, choices: shuffle([...choices]) };
    }

    function render() {
        answered = false;
        els.feedback.textContent = '';
        els.feedback.className = 'quiz-feedback';
        els.current.textContent = index + 1;
        const q = makeQuestion();
        els.question.textContent = q.text;
        els.options.innerHTML = '';
        q.choices.forEach((choice) => {
            const btn = document.createElement('button');
            btn.className = 'quiz-option';
            btn.textContent = choice;
            btn.addEventListener('click', () => choose(btn, choice, q.answer));
            els.options.appendChild(btn);
        });
    }

    function choose(btn, choice, answer) {
        if (answered) return;
        answered = true;
        const buttons = els.options.querySelectorAll('.quiz-option');
        buttons.forEach((b) => {
            b.disabled = true;
            if (Number(b.textContent) === answer) b.classList.add('correct');
        });
        if (choice === answer) {
            score += POINTS_PER;
            els.score.textContent = score;
            els.feedback.textContent = 'Correct! 🎉';
            els.feedback.classList.add('good');
        } else {
            btn.classList.add('wrong');
            els.feedback.textContent = 'Oops! The answer was ' + answer + '.';
            els.feedback.classList.add('bad');
        }
        setTimeout(next, 1100);
    }

    function next() {
        index++;
        if (index >= TOTAL) return finish();
        render();
    }

    function finish() {
        els.quiz.hidden = true;
        els.result.hidden = false;
        els.finalScore.textContent = score;
        els.saveStatus.innerHTML = 'Saving…';
        saveScore('Math Quiz', score).then((res) => {
            els.saveStatus.innerHTML = saveStatusMessage(res);
        });
    }

    document.getElementById('play-again').addEventListener('click', function () {
        index = 0; score = 0;
        els.score.textContent = 0;
        els.result.hidden = true;
        els.quiz.hidden = false;
        render();
    });

    render();
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
