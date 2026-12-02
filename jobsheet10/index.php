<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = "Dashboard";

require __DIR__ . '/includes/connection.php';

$totalBook = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalMember = $pdo->query("SELECT COUNT(*) FROM member")->fetchColumn();

require __DIR__ . '/includes/header.php';
?>
<section>
    <h2>Dashboard</h2>
    <div class="stats">
        <div class="stat-card">
            <h3>Total Books</h3>
            <p><?= htmlspecialchars((string) $totalBook, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Members</h3>
            <p><?= htmlspecialchars((string) $totalMember, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
