<?php
require __DIR__ . '/../includes/auth.php';

$page_title = "Member List";

require __DIR__ . '/../includes/connection.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$memberList = $pdo
    ->query("SELECT id, member_number, name, address, phone_number FROM member ORDER BY id DESC")
    ->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../includes/header.php';
?>

<section>
    <h2>Member List</h2>

    <?php if ($flash): ?>
        <div class="flash flash-<?php echo e($flash['type']); ?>">
            <?php echo e($flash['message']); ?>
        </div>
    <?php endif; ?>

    <p style="margin-bottom: 1rem;">
        <a href="addMember.php" class="btn-add">+ Add Member</a>
    </p>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Member Number</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Phone Number</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($memberList)): ?>
                    <tr>
                        <td colspan="5">
                            There is no member data yet. Please add it using the "Add Member" menu.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($memberList as $member): ?>
                        <tr>
                            <td><?php echo e($member['member_number']); ?></td>
                            <td><?php echo e($member['name']); ?></td>
                            <td><?php echo e($member['address']); ?></td>
                            <td><?php echo e($member['phone_number']); ?></td>
                            <td>
                                <a
                                    href="editMember.php?id=<?php echo (int) $member['id']; ?>"
                                    class="btn-edit"
                                >
                                    Edit
                                </a>

                                <form
                                    class="form-hapus"
                                    method="post"
                                    action="deleteMember.php"
                                >
                                    <?php echo csrf_field(); ?>
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?php echo (int) $member['id']; ?>"
                                    >
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
