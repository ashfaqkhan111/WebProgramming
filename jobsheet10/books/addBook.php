<?php
require __DIR__ . '/../includes/auth.php';

$page_title = "Add Book";

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

include __DIR__ . '/../includes/header.php';
?>

<section>
    <h2>Add Book</h2>

    <?php if ($flash): ?>
        <div class="flash flash-<?php echo htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form id="form-plus" method="post" action="addBook_process.php">
        <p>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required>
        </p>

        <p>
            <label for="author">Author</label>
            <input type="text" id="author" name="author" required>
        </p>

        <p>
            <label for="year">Publication Year</label>
            <input type="number" id="year" name="year" min="1900" max="2026" required>
        </p>

        <p>
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn">
        </p>

        <p>
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0" required>
        </p>

        <p>
            <label for="category">Category</label>
            <select id="category" name="category">
                <option value="fiction">Fiction</option>
                <option value="non-fiction">Non-Fiction</option>
                <option value="reference">Reference</option>
            </select>
        </p>

        <p>
            <button type="submit">Save</button>
        </p>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
