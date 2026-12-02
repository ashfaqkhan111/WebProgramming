<?php
require __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

require __DIR__ . '/../includes/csrf.php';
csrf_verify();

require __DIR__ . '/../includes/connection.php';

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$year = trim($_POST['year'] ?? '');
$isbn = trim($_POST['isbn'] ?? '');
$stock = trim($_POST['stock'] ?? '');
$category = trim($_POST['category'] ?? '');

if ($id <= 0) {
    header('Location: list.php');
    exit;
}

if (
    $title === '' ||
    $author === '' ||
    $year === '' ||
    filter_var($year, FILTER_VALIDATE_INT) === false ||
    $stock === '' ||
    filter_var($stock, FILTER_VALIDATE_INT) === false ||
    (int) $stock < 0 ||
    $category === ''
) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Please fill in all required fields with valid values.',
    ];
    header('Location: editbook.php?id=' . $id);
    exit;
}

$stmt = $pdo->prepare(
    "UPDATE books
     SET
        title = :title,
        author = :author,
        year = :year,
        isbn = :isbn,
        stock = :stock,
        category = :category
     WHERE id = :id"
);

$stmt->execute([
    'title' => $title,
    'author' => $author,
    'year' => (int) $year,
    'isbn' => $isbn !== '' ? $isbn : null,
    'stock' => (int) $stock,
    'category' => $category,
    'id' => $id,
]);

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'The book was successfully updated.',
];

header('Location: list.php');
exit;
