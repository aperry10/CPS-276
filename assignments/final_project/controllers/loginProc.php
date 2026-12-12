
<?php
/**
 * loginProc.php — Fetch POST login controller
 *
 * Checks email and password against the admins table.
 * Supports both staff and admin accounts.
 */

require_once __DIR__ . '/../classes/Pdo_methods.php';

session_start();

header('Content-Type: application/json');

// Only accept POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

// Read JSON sent by loginForm.js.
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid login information.'
    ]);
    exit;
}

// Get submitted email and password.
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

// Check for blank fields.
if ($email === '' || $password === '') {
    echo json_encode([
        'error' => true,
        'message' => 'Please enter your email and password.'
    ]);
    exit;
}

// Find the account using its email address.
$pdo = new PdoMethods();

$sql = "SELECT id, fname, lname, email, password, status
        FROM admins
        WHERE email = :email";

$bindings = [
    [':email', $email, 'str']
];

$rows = $pdo->selectBinded($sql, $bindings);

// Check for database errors.
if ($rows === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'There was a problem accessing the database.'
    ]);
    exit;
}

// Check whether an account exists and the password matches.
if (
    count($rows) === 0 ||
    !password_verify($password, $rows[0]['password'])
) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid email or password.'
    ]);
    exit;
}

// Get account information.
$user = $rows[0];

// Make sure the account has a valid status.
if ($user['status'] !== 'admin' && $user['status'] !== 'staff') {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid account status.'
    ]);
    exit;
}

// Create a new session ID after successful login.
session_regenerate_id(true);

// Store user information in the session.
$_SESSION['loggedin'] = true;
$_SESSION['user_id'] = $user['id'];
$_SESSION['fname'] = $user['fname'];
$_SESSION['lname'] = $user['lname'];
$_SESSION['email'] = $user['email'];
$_SESSION['status'] = $user['status'];

// Successful login.
echo json_encode([
    'error' => false,
    'message' => 'Login successful.',
    'user' => [
        'id' => $user['id'],
        'fname' => $user['fname'],
        'lname' => $user['lname'],
        'email' => $user['email'],
        'status' => $user['status']
    ]
]);

?>
