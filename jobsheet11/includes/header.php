<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';

$isLoggedIn = isset($_SESSION['user_id']);

$__jobsheetRoot = str_replace('\\', '/', realpath(dirname(__DIR__)) ?: dirname(__DIR__));
$__scriptDir = str_replace('\\', '/', realpath(dirname($_SERVER['SCRIPT_FILENAME'])) ?: dirname($_SERVER['SCRIPT_FILENAME']));

$__rel = '';
if (strpos($__scriptDir, $__jobsheetRoot) === 0) {
    $__rel = ltrim(substr($__scriptDir, strlen($__jobsheetRoot)), '/');
}
$base = $__rel === '' ? '' : str_repeat('../', substr_count($__rel, '/') + 1);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIMPUS-Mini<?php echo isset($page_title) ? ' | ' . e($page_title) : ''; ?></title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
</head>

<body>
    <header>
        <h1>SIMPUS-Mini</h1>

        <button type="button" id="nav-toggle-btn" class="nav-toggle-label" aria-label="Menu">&#9776;</button>

        <nav>
            <ul>
                <li><a href="<?php echo $base; ?>index.php">Home</a></li>
                <li><a href="<?php echo $base; ?>books/list.php">Book List</a></li>
                <?php if ($isLoggedIn): ?>
                    <li><a href="<?php echo $base; ?>books/addBook.php">Add Book</a></li>
                    <li><a href="<?php echo $base; ?>members/list.php">Member List</a></li>
                    <li><a href="<?php echo $base; ?>members/addMember.php">Add Member</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="auth-status">
            <?php if ($isLoggedIn): ?>
                <span><?php echo e($_SESSION['name'] ?? ''); ?></span>
                <a href="<?php echo $base; ?>auth/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?php echo $base; ?>auth/login.php">Login</a>
            <?php endif; ?>
        </div>
    </header>
    <main>
