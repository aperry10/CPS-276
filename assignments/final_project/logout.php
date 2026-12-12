
<?php
session_start();

// Clears all session variables.
session_unset();

// Destroys the session.
session_destroy();

// Redirects you to the login page.
header("Location: index.php?page=login");
exit;
?>
