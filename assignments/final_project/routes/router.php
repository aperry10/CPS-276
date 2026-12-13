
<?php
/**
 * router.php
 * Controls page navigation and staff/admin permissions.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$path = "index.php?page=login";
$page = $_GET["page"] ?? "login";

// Pages available without logging in
if ($page === "login") {
    require_once "views/loginForm.php";
    $content = init();
    return;
}

// All other pages require a logged-in user
if (
    !isset($_SESSION["loggedin"]) ||
    $_SESSION["loggedin"] !== true ||
    !isset($_SESSION["email"]) ||
    !isset($_SESSION["status"])
) {
    header("Location: " . $path);
    exit;
}

// Staff and admin pages
if ($page === "welcome") {
    require_once "views/welcome.php";
    $content = init();

} else if ($page === "listContacts") {
    require_once "views/listContactsView.php";
    $content = init();

} else if ($page === "addContact") {
    require_once "views/addContactForm.php";
    $content = init();

} else if ($page === "updateDeleteContacts") {
    require_once "views/updateDeleteContactsView.php";
    $content = init();

// Admin-only pages
} else if ($page === "addAdmin") {

    if ($_SESSION["status"] !== "admin") {
        header("Location: " . $path);
        exit;
    }

    require_once "views/addAdminForm.php";
    $content = init();

} else if ($page === "updateDeleteAdmins") {

    if ($_SESSION["status"] !== "admin") {
        header("Location: " . $path);
        exit;
    }

    require_once "views/deleteAdminsTable.php";
    $content = init();

} else {
    // Unknown page: return to login
    header("Location: " . $path);
    exit;
}
?>
