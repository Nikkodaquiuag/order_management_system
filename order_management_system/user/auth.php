<?php
session_start();

function require_user() {
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
    if ($_SESSION['user']['role'] !== 'user') {
        die('This account is not a user account.');
    }
}
?>
