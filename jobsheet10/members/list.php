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
        <div class="flash flash-<?php echo htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8'); ?>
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
                            <td><?php echo htmlspecialchars($member['member_number'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($member['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($member['address'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($member['phone_number'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <a
                                    href="editMember.php?id=<?php echo urlencode((string) $member['id']); ?>"
                                    class="btn-edit"
                                >
                                    Edit
                                </a>

                                <form
                                    class="form-hapus"
                                    method="post"
                                    action="deleteMember.php"
                                >
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>"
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
