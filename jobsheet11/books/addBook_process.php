<?php
require __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: addBook.php');
    exit;
}

require __DIR__ . '/../includes/csrf.php';
csrf_verify();

require __DIR__ . '/../includes/connection.php';

$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$year = trim($_POST['year'] ?? '');
$isbn = trim($_POST['isbn'] ?? '');
$stock = trim($_POST['stock'] ?? '');
$category = trim($_POST['category'] ?? '');

$errors = [];

if ($title === '') {
    $errors[] = "Title is required.";
}

if ($author === '') {
    $errors[] = "Author is required.";
}

if ($year === '' || filter_var($year, FILTER_VALIDATE_INT) === false) {
    $errors[] = "Year must be a valid integer.";
}

if ($stock === '' || filter_var($stock, FILTER_VALIDATE_INT) === false || (int) $stock < 0) {
    $errors[] = "Stock must be a non-negative integer.";
}

if (!empty($errors)) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => implode(' ', $errors),
    ];
    header('Location: addBook.php');
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO books (title, author, year, isbn, stock, category)
     VALUES (:title, :author, :year, :isbn, :stock, :category)
     RETURNING id"
);

$stmt->execute([
    'title' => $title,
    'author' => $author,
    'year' => (int) $year,
    'isbn' => $isbn !== '' ? $isbn : null,
    'stock' => (int) $stock,
    'category' => $category,
]);

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Book successfully added.',
];

header('Location: list.php');
exit;
