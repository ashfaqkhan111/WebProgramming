<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/../includes/csrf.php';
csrf_verify();

require __DIR__ . '/../includes/connection.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
$stmt->execute(['username' => $username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    // Regenerate session ID right after login to prevent session fixation.
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['role'] = $user['role'];

    header('Location: ../index.php');
    exit;
}

$_SESSION['flash'] = [
    'type' => 'error',
    'message' => 'Username or password is incorrect.',
];

header('Location: login.php');
exit;
