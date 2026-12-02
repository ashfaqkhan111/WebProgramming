<?php
require __DIR__ . '/../includes/auth.php';

$page_title = "Edit Book";

require __DIR__ . '/../includes/connection.php';

$id = $_GET['id'] ?? null;

if (!$id) {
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
        <div class="flash flash-<?php echo htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form id="form-plus" method="post" action="process_editbook.php">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $book['id'], ENT_QUOTES, 'UTF-8'); ?>">

        <p>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($book['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </p>

        <p>
            <label for="author">Author</label>
            <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($book['author'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </p>

        <p>
            <label for="year">Year</label>
            <input type="number" id="year" name="year" min="1900" max="2026" value="<?php echo htmlspecialchars((string) ($book['year'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
        </p>

        <p>
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($book['isbn'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </p>

        <p>
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0" value="<?php echo htmlspecialchars((string) ($book['stock'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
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
                        value="<?php echo $value; ?>"
                        <?php echo ($book['category'] ?? '') === $value ? 'selected' : ''; ?>
                    >
                        <?php echo $label; ?>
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
