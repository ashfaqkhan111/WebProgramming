<?php

$page_title = "Books";

session_start();

require __DIR__ . '/../includes/connection.php';



$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);



$perPage = 5;

$page = max(
    1,
    (int) ($_GET['page'] ?? 1)
);

$offset = ($page - 1) * $perPage;



$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {

  
    $hitung = $pdo->prepare(
        "SELECT COUNT(*)
         FROM book
         WHERE title ILIKE :kw"
    );

    $hitung->execute([
        'kw' => '%' . $keyword . '%'
    ]);

    $totalRows = $hitung->fetchColumn();

   

    $stmt = $pdo->prepare(
        "SELECT *
         FROM book
         WHERE title ILIKE :kw
         ORDER BY id DESC
         LIMIT :limit
         OFFSET :offset"
    );

    $stmt->bindValue(
        'kw',
        '%' . $keyword . '%'
    );

} else {

   

    $totalRows = $pdo
        ->query("SELECT COUNT(*) FROM books")
        ->fetchColumn();

    

    $stmt = $pdo->prepare(
        "SELECT *
         FROM books
         ORDER BY id DESC
         LIMIT :limit
         OFFSET :offset"
    );
}

$stmt->bindValue(
    'limit',
    $perPage,
    PDO::PARAM_INT
);

$stmt->bindValue(
    'offset',
    $offset,
    PDO::PARAM_INT
);

$stmt->execute();

$daftarbook = $stmt->fetchAll(
    PDO::FETCH_ASSOC
);



$totalPages = max(
    1,
    (int) ceil($totalRows / $perPage)
);

?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<section>

    <h2>Books</h2>

    <?php if ($flash): ?>

        <div class="flash <?php echo $flash['type']; ?>">
            <?php echo $flash['message']; ?>
        </div>

    <?php endif; ?>


    

    <form method="get" action="list.php" class="search-form">

        <span>

            <label for="search-input">
                Search Book Title
            </label>

            <br>

            <input
                type="text"
                id="search-input"
                name="q"
                value="<?php echo $keyword; ?>"
                placeholder="Type book title..."
            >

        </span>

        <button type="submit">
            Search
        </button>

    </form>


   

    <p>
        <a href="addBook.php">
            Add Book
        </a>
    </p>


  

    <table>

        <thead>

            <tr>

                <th>Title</th>
                <th>Author</th>
                <th>Year</th>
                <th>ISBN</th>
                <th>Stock</th>
                <th>Category</th>
                <th>Action</th>

            </tr>

        </thead>

        <tbody>

            <?php foreach ($daftarbook as $book): ?>

                <tr>

                    <td>
                        <?php echo $book['title']; ?>
                    </td>

                    <td>
                        <?php echo $book['author']; ?>
                    </td>

                    <td>
                        <?php echo $book['year']; ?>
                    </td>

                    <td>
                        <?php echo $book['isbn']; ?>
                    </td>

                    <td>
                        <?php echo $book['stock']; ?>
                    </td>

                    <td>
                        <?php echo $book['category']; ?>
                    </td>

                    <td>

                   

                        <a
                            href="editbook.php?id=<?php echo urlencode($book['id']); ?>"
                            class="btn-edit"
                        >
                            Edit
                        </a>


                    

                        <form
                            class="form-hapus"
                            method="post"
                            action="hapus.php"
                        >

                            <input
                                type="hidden"
                                name="id"
                                value="<?php echo $book['id']; ?>"
                            >

                            <button
                                type="submit"
                                class="btn-delete"
                            >
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

            <?php if (!$daftarbook): ?>

                <tr>

                    <td colspan="7">
                        No books found.
                    </td>

                </tr>

            <?php endif; ?>

        </tbody>

    </table>


  

    <nav class="pagination">

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

            <a
                href="list.php?page=<?php echo $i; ?><?php
                    echo $keyword !== ''
                        ? '&q=' . urlencode($keyword)
                        : '';
                ?>"
                class="<?php echo $i === $page ? 'active' : ''; ?>"
            >
                <?php echo $i; ?>
            </a>

        <?php endfor; ?>

    </nav>

</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>