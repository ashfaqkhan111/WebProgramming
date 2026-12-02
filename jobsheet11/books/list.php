<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = "Books";

require __DIR__ . '/../includes/connection.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$perPage = 5;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {
    $hitung = $pdo->prepare(
        "SELECT COUNT(*)
         FROM books
         WHERE title ILIKE :kw"
    );
    $hitung->execute([
        'kw' => '%' . $keyword . '%'
    ]);
    $totalRows = (int) $hitung->fetchColumn();

    $stmt = $pdo->prepare(
        "SELECT *
         FROM books
         WHERE title ILIKE :kw
         ORDER BY id DESC
         LIMIT :limit
         OFFSET :offset"
    );
    $stmt->bindValue('kw', '%' . $keyword . '%');
} else {
    $totalRows = (int) $pdo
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

$stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$daftarbook = $stmt->fetchAll(PDO::FETCH_ASSOC);
$totalPages = max(1, (int) ceil($totalRows / $perPage));
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<section>
    <h2>Books</h2>

    <?php if ($flash): ?>
        <div class="flash flash-<?php echo e($flash['type']); ?>">
            <?php echo e($flash['message']); ?>
        </div>
    <?php endif; ?>

    <form method="get" action="list.php" class="search-form">
        <span>
            <label for="search-input">Search Book Title</label>
            <input
                type="text"
                id="search-input"
                name="q"
                value="<?php echo e($keyword); ?>"
                placeholder="Type book title..."
            >
        </span>
        <button type="submit">Search</button>
    </form>

    <?php if ($isLoggedIn): ?>
        <p style="margin-bottom: 1rem;">
            <a href="addBook.php" class="btn-add">+ Add Book</a>
        </p>
    <?php endif; ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Year</th>
                    <th>ISBN</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <?php if ($isLoggedIn): ?>
                        <th>Action</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarbook as $book): ?>
                    <tr>
                        <td><?php echo e($book['title']); ?></td>
                        <td><?php echo e($book['author']); ?></td>
                        <td><?php echo (int) $book['year']; ?></td>
                        <td><?php echo e($book['isbn']); ?></td>
                        <td><?php echo (int) $book['stock']; ?></td>
                        <td><?php echo e($book['category']); ?></td>
                        <?php if ($isLoggedIn): ?>
                            <td>
                                <a
                                    href="editbook.php?id=<?php echo (int) $book['id']; ?>"
                                    class="btn-edit"
                                >
                                    Edit
                                </a>

                                <form
                                    class="form-hapus"
                                    method="post"
                                    action="hapus.php"
                                >
                                    <?php echo csrf_field(); ?>
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?php echo (int) $book['id']; ?>"
                                    >
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$daftarbook): ?>
                    <tr>
                        <td colspan="<?php echo $isLoggedIn ? 7 : 6; ?>">
                            No books found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <nav class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a
                href="list.php?page=<?php echo $i; ?><?php echo $keyword !== '' ? '&q=' . urlencode($keyword) : ''; ?>"
                class="<?php echo $i === $page ? 'active' : ''; ?>"
            >
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
    </nav>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
