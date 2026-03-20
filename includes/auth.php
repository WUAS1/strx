<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_logged']) && $_SESSION['user_logged'] === true;
}

function requireLogin() {
    if(!isLoggedIn()) {
        header('Location: ../index.php?error=sesion');
        exit;
    }
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}
?>