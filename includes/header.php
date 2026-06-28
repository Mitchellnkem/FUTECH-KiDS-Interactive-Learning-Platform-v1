<?php
require_once __DIR__ . '/functions.php';
start_session();

$page_title = $page_title ?? 'Interactive Learning for Kids';
$current_page = basename($_SERVER['PHP_SELF']);

/**
 * Build a relative path prefix so includes work from the site root and from
 * the /games/ subdirectory alike.
 */
$base = (basename(dirname($_SERVER['PHP_SELF'])) === 'games') ? '../' : '';

/** Add the "active" class to the current nav item. */
function nav_active(string $page, string $current): string
{
    return $page === $current ? ' class="active"' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FUTECH KiDS — fun, interactive games and lessons that make learning exciting for kids.">
    <meta name="theme-color" content="#6a11cb">
    <title><?php echo e($page_title); ?> | FUTECH KiDS</title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>">
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header>
        <div class="container">
            <div class="logo">
                <a href="<?php echo $base; ?>index.php">🎓 FUTECH KiDS</a>
            </div>
            <button class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="primary-nav">
                <span></span><span></span><span></span>
            </button>
            <nav aria-label="Primary">
                <ul id="primary-nav">
                    <li><a href="<?php echo $base; ?>index.php"<?php echo nav_active('index.php', $current_page); ?>>Home</a></li>
                    <li><a href="<?php echo $base; ?>learning.php"<?php echo nav_active('learning.php', $current_page); ?>>Learning</a></li>
                    <li><a href="<?php echo $base; ?>games.php"<?php echo nav_active('games.php', $current_page); ?>>Games</a></li>
                    <?php if (is_logged_in()): ?>
                        <li><a href="<?php echo $base; ?>profile.php"<?php echo nav_active('profile.php', $current_page); ?>>My Profile</a></li>
                        <li><a href="<?php echo $base; ?>logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo $base; ?>login.php"<?php echo nav_active('login.php', $current_page); ?>>Login</a></li>
                        <li><a class="btn-nav" href="<?php echo $base; ?>register.php">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main id="main">
