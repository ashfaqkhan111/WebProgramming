<?php
// Guard clause: include at the very top of every page that requires login
// (before connection.php and before header.php outputs any HTML)
// so header('Location: ...') still works even if the database is unavailable.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
