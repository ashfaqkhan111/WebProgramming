<?php
require __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: addMember.php');
    exit;
}

require __DIR__ . '/../includes/csrf.php';
csrf_verify();

require __DIR__ . '/../includes/connection.php';

$member_number = trim($_POST['member_no'] ?? '');
$name = trim($_POST['name'] ?? '');
$address = trim($_POST['address'] ?? '');
$phone_number = trim($_POST['phone'] ?? '');

$errors = [];

if ($member_number === '') {
    $errors[] = "Member number is required.";
}

if ($name === '') {
    $errors[] = "Name is required.";
}

if (!empty($errors)) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => implode(' ', $errors),
    ];
    header('Location: addMember.php');
    exit;
}

$check = $pdo->prepare("SELECT id FROM member WHERE member_number = :member_number");
$check->execute(['member_number' => $member_number]);

if ($check->fetch()) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Member number is already registered.',
    ];
    header('Location: addMember.php');
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO member (member_number, name, address, phone_number)
     VALUES (:member_number, :name, :address, :phone_number)
     RETURNING id"
);

$stmt->execute([
    'member_number' => $member_number,
    'name' => $name,
    'address' => $address !== '' ? $address : null,
    'phone_number' => $phone_number !== '' ? $phone_number : null,
]);

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Member successfully added.',
];

header('Location: list.php');
exit;
