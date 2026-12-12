
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkLogin() {
    if (
        !isset($_SESSION['loggedin']) ||
        $_SESSION['loggedin'] !== true
    ) {
        header("Location: index.php?page=login");
        exit;
    }
}

function checkAdmin() {
    checkLogin();

    if (
        !isset($_SESSION['status']) ||
        $_SESSION['status'] !== 'admin'
    ) {
        header("Location: index.php?page=login");
        exit;
    }
}
?>
