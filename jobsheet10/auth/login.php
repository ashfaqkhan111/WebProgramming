<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$page_title = "Login";
include __DIR__ . '/../includes/header.php';
?>

<section class="auth-section">
    <h2>Login Officer</h2>

    <?php if ($flash): ?>
        <div class="flash flash-<?php echo htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form method="post" action="proses_login.php">
        <p>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </p>

        <p>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </p>

        <p>
            <button type="submit">Log in</button>
        </p>
    </form>

    <p class="auth-switch">
        Don't have an account yet? <a href="register.php">Register here</a>
    </p>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
