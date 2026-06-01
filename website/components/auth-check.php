<?php
/**
 * Authentication check middleware
 * Include this file to protect pages that require login
 */

if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit;
}
?>