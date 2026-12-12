
<?php
/**
 * navigation.php — shared menu HTML
 *
 * Shared navigation menu for the entire website.
 */

$nav = <<<HTML
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#">Modular Website</a>

    <div class="collapse navbar-collapse">
        <ul class="navbar-nav mr-auto">

            <li class="nav-item">
                <a class="nav-link" href="index.php?page=welcome">Welcome</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?page=listContacts">List Contacts</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?page=addContact">Add Contact</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?page=updateDeleteContacts">Update/Delete Contacts</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?page=addAdmin">Add Admin</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?page=updateDeleteAdmins">Update/Delete Admins</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="logout.php">Logout</a>
            </li>

        </ul>
    </div>
</nav>
HTML;
?>
