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

$page_title = "Register Officer";
include __DIR__ . '/../includes/header.php';
?>

<section class="auth-section">
    <h2>Register Officer</h2>

    <?php if ($flash): ?>
        <div class="flash flash-<?php echo htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form method="post" action="proses_register.php">
        <p>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>
        </p>

        <p>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </p>

        <p>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="6" required>
        </p>

        <p>
            <button type="submit">Register</button>
        </p>
    </form>

    <p class="auth-switch">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
