<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = "Dashboard";

require __DIR__ . '/includes/connection.php';

$totalBook = (int) $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalMember = (int) $pdo->query("SELECT COUNT(*) FROM member")->fetchColumn();

require __DIR__ . '/includes/header.php';
?>
<section>
    <h2>Dashboard</h2>
    <div class="stats">
        <div class="stat-card">
            <h3>Total Books</h3>
            <p><?php echo e($totalBook); ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Members</h3>
            <p><?php echo e($totalMember); ?></p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
