<?php
require __DIR__ . '/../includes/auth.php';

$page_title = "Edit Book";

require __DIR__ . '/../includes/connection.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: list.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM books WHERE id = :id");
$stmt->execute(['id' => $id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    header('Location: list.php');
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

include __DIR__ . '/../includes/header.php';
?>

<section>
    <h2>Edit Book</h2>

    <?php if ($flash): ?>
        <div class="flash flash-<?php echo e($flash['type']); ?>">
            <?php echo e($flash['message']); ?>
        </div>
    <?php endif; ?>

    <form id="form-plus" method="post" action="process_editbook.php">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo (int) $book['id']; ?>">

        <p>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?php echo e($book['title']); ?>" required>
        </p>

        <p>
            <label for="author">Author</label>
            <input type="text" id="author" name="author" value="<?php echo e($book['author']); ?>" required>
        </p>

        <p>
            <label for="year">Year</label>
            <input type="number" id="year" name="year" min="1900" max="2026" value="<?php echo (int) $book['year']; ?>" required>
        </p>

        <p>
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" value="<?php echo e($book['isbn']); ?>">
        </p>

        <p>
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0" value="<?php echo (int) $book['stock']; ?>" required>
        </p>

        <p>
            <label for="category">Category</label>
            <select id="category" name="category">
                <?php
                foreach (
                    [
                        'fiction' => 'Fiction',
                        'non-fiction' => 'Non-Fiction',
                        'reference' => 'Reference',
                    ] as $value => $label
                ):
                ?>
                    <option
                        value="<?php echo e($value); ?>"
                        <?php echo ($book['category'] ?? '') === $value ? 'selected' : ''; ?>
                    >
                        <?php echo e($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <button type="submit">Save Changes</button>
            <a href="list.php" class="btn-cancel">Cancel</a>
        </p>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
