
<?php
/**
 * loginForm.php — Login screen
 *
 * Displays the login form.
 * loginForm.js sends the email and password
 * to controllers/loginProc.php using Fetch.
 */

function init() {
    return <<<HTML

<div class="container mt-5">
    <h1>Login</h1>

    <p id="error" class="text-danger"></p>

    <form id="loginForm">

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="text"
                class="form-control"
                id="email"
                name="email"
            >
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
            >
        </div>

        <input
            type="submit"
            class="btn btn-primary"
            value="Login"
        >

    </form>
</div>

<script src="js/loginForm.js"></script>

HTML;
}
?>
