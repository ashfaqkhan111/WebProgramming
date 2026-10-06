<?php

$page_title = "Edit Book";

session_start();

require __DIR__ . '/../includes/connection.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: list.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT * FROM books WHERE id = :id"
);

$stmt->execute([
    'id' => $id
]);

$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    header('Location: list.php');
    exit;
}

?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<section>

    <h2>Edit Book</h2>

    <form id="form-plus" method="post" action="process_editbook.php">

        <input
            type="hidden"
            name="id"
            value="<?php echo $book['id']; ?>"
        >

        <p>
            <label for="title">Title</label><br>

            <input
                type="text"
                id="title"
                name="title"
                value="<?php echo $book['title']; ?>"
                required
            >
        </p>

        <p>
            <label for="author">Author</label><br>

            <input
                type="text"
                id="author"
                name="author"
                value="<?php echo $book['author']; ?>"
                required
            >
        </p>

        <p>
            <label for="year">Year</label><br>

            <input
                type="number"
                id="year"
                name="year"
                value="<?php echo $book['year']; ?>"
                required
            >
        </p>

        <p>
            <label for="isbn">ISBN</label><br>

            <input
                type="text"
                id="isbn"
                name="isbn"
                value="<?php echo $book['isbn']; ?>"
                required
            >
        </p>

        <p>
            <label for="stock">Stock</label><br>

            <input
                type="number"
                id="stock"
                name="stock"
                value="<?php echo $book['stock']; ?>"
                required
            >
        </p>

        <p>
            <label for="category">Category</label><br>

            <select id="category" name="category">

                <?php
                foreach (
                    [
                        'fiction' => 'Fiction',
                        'non-fiction' => 'Non-fiction',
                        'reference' => 'Reference'
                    ] as $value => $label
                ):
                ?>

                    <option
                        value="<?php echo $value; ?>"
                        <?php echo $book['category'] === $value ? 'selected' : ''; ?>
                    >
                        <?php echo $label; ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </p>

        <button type="submit">
            Save Changes
        </button>

        <a href="list.php">
            Cancel
        </a>

    </form>

</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>