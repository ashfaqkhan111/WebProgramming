<?php
require __DIR__ . '/../includes/auth.php';

$page_title = "Edit Member";

require __DIR__ . '/../includes/connection.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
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
        <div class="flash flash-<?php echo e($flash['type']); ?>">
            <?php echo e($flash['message']); ?>
        </div>
    <?php endif; ?>

    <form method="post" action="process_editMember.php">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo (int) $member['id']; ?>">

        <p>
            <label for="member_no">Member Number</label>
            <input type="text" id="member_no" name="member_no" value="<?php echo e($member['member_number']); ?>" required>
        </p>

        <p>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo e($member['name']); ?>" required>
        </p>

        <p>
            <label for="address">Address</label>
            <input type="text" id="address" name="address" value="<?php echo e($member['address']); ?>">
        </p>

        <p>
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" value="<?php echo e($member['phone_number']); ?>">
        </p>

        <p>
            <button type="submit">Save Changes</button>
            <a href="list.php" class="btn-cancel">Cancel</a>
        </p>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
