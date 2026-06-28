/* Shared helpers for FUTECH KiDS mini-games. */
(function (global) {
    'use strict';

    const config = global.FUTECH_CONFIG || { csrfToken: '', loggedIn: false, apiBase: '' };

    /** Shuffle an array in place (Fisher–Yates) and return it. */
    function shuffle(arr) {
        for (let i = arr.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [arr[i], arr[j]] = [arr[j], arr[i]];
        }
        return arr;
    }

    /** Random integer in [min, max] inclusive. */
    function randomInt(min, max) {
        return Math.floor(Math.random() * (max - min + 1)) + min;
    }

    /**
     * Persist a score to the server. Returns a promise resolving to the API
     * payload, or a "guest" sentinel when the player is not logged in.
     */
    function saveScore(game, score) {
        if (!config.loggedIn) {
            return Promise.resolve({ ok: false, guest: true });
        }

        const body = new URLSearchParams();
        body.set('game', game);
        body.set('score', String(score));
        body.set('csrf_token', config.csrfToken);

        return fetch(config.apiBase + 'api/save-score.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: body.toString(),
        })
            .then((r) => r.json())
            .catch(() => ({ ok: false, error: 'network' }));
    }

    /** Build the standard "saved / log in to save" status message. */
    function saveStatusMessage(result) {
        if (result.guest) {
            return '<span class="save-note">Log in to save your score and earn badges!</span>';
        }
        if (result.ok) {
            return '<span class="save-ok">Score saved! 🎉</span>';
        }
        return '<span class="save-err">Could not save your score.</span>';
    }

    global.FutechGame = { shuffle, randomInt, saveScore, saveStatusMessage, config };
})(window);
