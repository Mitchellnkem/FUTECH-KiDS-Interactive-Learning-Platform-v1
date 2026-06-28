<?php
/**
 * Shared bootstrap for game pages: exposes the CSRF token / login state to JS
 * and loads the shared games helper. Include immediately after the header.
 */
?>
<script>
    window.FUTECH_CONFIG = {
        csrfToken: <?php echo json_encode(csrf_token()); ?>,
        loggedIn: <?php echo is_logged_in() ? 'true' : 'false'; ?>,
        apiBase: '../'
    };
</script>
<script src="../assets/js/games.js"></script>
