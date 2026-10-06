<?php

session_start();

require __DIR__ . '/../includes/connection.php';

$id = $_POST['id'] ?? null;

$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$year = trim($_POST['year'] ?? '');
$isbn = trim($_POST['isbn'] ?? '');
$stock = trim($_POST['stock'] ?? '');
$category = $_POST['category'] ?? '';

if (!$id) {
    header('Location: list.php');
    exit;
}



if (
    $title === '' ||
    $author === '' ||
    $year === '' ||
    $isbn === '' ||
    $stock === '' ||
    $category === ''
) {
    header(
        'Location: edit.php?id=' . urlencode($id)
    );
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
    'isbn' => $isbn,
    'stock' => (int) $stock,
    'category' => $category,
    'id' => $id
]);

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'The book was successfully updated.'
];

header('Location: list.php');
exit;