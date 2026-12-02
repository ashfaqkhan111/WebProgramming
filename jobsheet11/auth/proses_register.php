<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

require __DIR__ . '/../includes/csrf.php';
csrf_verify();

require __DIR__ . '/../includes/connection.php';

$name = trim($_POST['name'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$errors = [];

if ($name === '') {
    $errors[] = "Name is required.";
}

if ($username === '') {
    $errors[] = "Username is required.";
}

if (strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters.";
}

if (!empty($errors)) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => implode(' ', $errors),
    ];
    header('Location: register.php');
    exit;
}

$check = $pdo->prepare("SELECT id FROM users WHERE username = :username");
$check->execute(['username' => $username]);

if ($check->fetch()) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Username is already in use.',
    ];
    header('Location: register.php');
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO users (name, username, password, role)
     VALUES (:name, :username, :password, 'officer')"
);

$stmt->execute([
    'name' => $name,
    'username' => $username,
    'password' => password_hash($password, PASSWORD_DEFAULT),
]);

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Registration successful. Please log in.',
];

header('Location: login.php');
exit;
