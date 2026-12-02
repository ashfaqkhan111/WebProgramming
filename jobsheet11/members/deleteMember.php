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

if ($id <= 0) {
    header('Location: list.php');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM member WHERE id = :id");
$stmt->execute(['id' => $id]);

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Member successfully deleted.',
];

header('Location: list.php');
exit;
