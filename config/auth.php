<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_admin() {
    return isset($_SESSION['admin_id']);
}

function is_user() {
    return isset($_SESSION['user_id']);
}

function require_admin() {
    if (!is_admin()) {
        header("Location: login.php");
        exit();
    }
}

function require_user() {
    if (!is_user()) {
        header("Location: login.php");
        exit();
    }
}
?>
