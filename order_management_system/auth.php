<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 */
function require_login() {
    if (empty($_SESSION['user'])) {
        header('Location: ../user/login.php');
        exit;
    }
}

/**
 * Require a specific role or set of roles
 */
function require_role($roles) {
    if (empty($_SESSION['user'])) {
        header('Location: ../user/login.php');
        exit;
    }

    if (!in_array($_SESSION['user']['role'], (array)$roles)) {
        die('Access denied.');
    }
}

/**
 * Shortcut role-specific functions
 */
function require_user() {
    require_role(['user']);
}

function require_admin() {
    require_role(['admin']);
}

function require_superadmin() {
    require_role(['superadmin']);
}
?>
