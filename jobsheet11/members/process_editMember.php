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
$member_number = trim($_POST['member_no'] ?? '');
$name = trim($_POST['name'] ?? '');
$address = trim($_POST['address'] ?? '');
$phone_number = trim($_POST['phone'] ?? '');

if ($id <= 0) {
    header('Location: list.php');
    exit;
}

if ($member_number === '' || $name === '') {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Member number and name are required.',
    ];
    header('Location: editMember.php?id=' . $id);
    exit;
}

$check = $pdo->prepare("SELECT id FROM member WHERE member_number = :member_number AND id != :id");
$check->execute(['member_number' => $member_number, 'id' => $id]);

if ($check->fetch()) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Member number is already in use by another member.',
    ];
    header('Location: editMember.php?id=' . $id);
    exit;
}

$stmt = $pdo->prepare(
    "UPDATE member
     SET
        member_number = :member_number,
        name = :name,
        address = :address,
        phone_number = :phone_number
     WHERE id = :id"
);

$stmt->execute([
    'member_number' => $member_number,
    'name' => $name,
    'address' => $address !== '' ? $address : null,
    'phone_number' => $phone_number !== '' ? $phone_number : null,
    'id' => $id,
]);

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Member successfully updated.',
];

header('Location: list.php');
exit;
