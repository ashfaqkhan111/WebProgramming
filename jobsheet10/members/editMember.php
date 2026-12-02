<?php
require __DIR__ . '/../includes/auth.php';

$page_title = "Edit Member";

require __DIR__ . '/../includes/connection.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: list.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM member WHERE id = :id");
$stmt->execute(['id' => $id]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$member) {
    header('Location: list.php');
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

include __DIR__ . '/../includes/header.php';
?>

<section>
    <h2>Edit Member</h2>

    <?php if ($flash): ?>
        <div class="flash flash-<?php echo htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form method="post" action="process_editMember.php">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>">

        <p>
            <label for="member_no">Member Number</label>
            <input type="text" id="member_no" name="member_no" value="<?php echo htmlspecialchars($member['member_number'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </p>

        <p>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($member['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </p>

        <p>
            <label for="address">Address</label>
            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($member['address'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </p>

        <p>
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($member['phone_number'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </p>

        <p>
            <button type="submit">Save Changes</button>
            <a href="list.php" class="btn-cancel">Cancel</a>
        </p>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
