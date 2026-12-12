
<?php
/**
 * addAdmin.php — Fetch POST controller
 *
 * JavaScript sends JSON to this file.
 * This file validates, checks duplicate emails,
 * hashes passwords, inserts the account, and returns JSON.
 *
 * Table: admins
 */

// Include required classes
require_once __DIR__ . '/../classes/Validation.php';
require_once __DIR__ . '/../classes/Pdo_methods.php';

// Start session for security
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tell browser response is JSON
header('Content-Type: application/json');

// Only admins can add accounts
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'admin') {
    echo json_encode([
        'error' => true,
        'message' => 'You are not authorized to add accounts.'
    ]);
    exit;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'error' => true,
        'message' => 'Use POST to add an account.'
    ]);
    exit;
}

// Read JSON request
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

// Check for valid JSON
if (!is_array($data)) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid JSON.'
    ]);
    exit;
}

// Get form values
$values = [
    'first_name' => trim($data['first_name'] ?? ''),
    'last_name' => trim($data['last_name'] ?? ''),
    'email' => trim($data['email'] ?? ''),
    'password' => $data['password'] ?? '',
    'status' => trim($data['status'] ?? '')
];

// Create validator
$errors = [];
$validator = new Validation();

// Validate first name
if ($values['first_name'] === '' ||
    !$validator->checkFormat($values['first_name'], 'name')) {
    $errors['first_name'] = 'You must enter a valid first name.';
}

// Validate last name
if ($values['last_name'] === '' ||
    !$validator->checkFormat($values['last_name'], 'name')) {
    $errors['last_name'] = 'You must enter a valid last name.';
}

// Validate email
if ($values['email'] === '' ||
    !$validator->checkFormat($values['email'], 'email')) {
    $errors['email'] = 'You must enter a valid email address.';
}

// Validate password
if ($values['password'] === '' ||
    !$validator->checkFormat($values['password'], 'password')) {
    $errors['password'] = 'Password must be at least 8 characters and include an uppercase letter, a number, and a symbol.';
}

// Validate status
if (!in_array($values['status'], ['staff', 'admin'], true)) {
    $errors['status'] = 'You must select staff or admin.';
}

// If validation fails, return errors
if (count($errors) > 0) {
    echo json_encode([
        'error' => true,
        'message' => 'Please correct the highlighted fields.',
        'errors' => $errors
    ]);
    exit;
}

// Connect to database
$pdo = new PdoMethods();

// Check for duplicate email
$sql = "SELECT * FROM admins WHERE email = :email";

$bindings = [
    [':email', $values['email'], 'str']
];

$existing = $pdo->selectBinded($sql, $bindings);

// Check database response
if ($existing === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'There was an error checking the email address.'
    ]);
    exit;
}

// Reject duplicate emails
if (count($existing) > 0) {
    echo json_encode([
        'error' => true,
        'message' => 'This email address is already registered.',
        'errors' => [
            'email' => 'This email address is already registered.'
        ]
    ]);
    exit;
}

// Hash password before storing it
$hashedPassword = password_hash(
    $values['password'],
    PASSWORD_DEFAULT
);

// Insert new account
$sql = "INSERT INTO admins
        (fname, lname, email, password, status)
        VALUES
        (:fname, :lname, :email, :password, :status)";

// Bind database values
$bindings = [
    [':fname', $values['first_name'], 'str'],
    [':lname', $values['last_name'], 'str'],
    [':email', $values['email'], 'str'],
    [':password', $hashedPassword, 'str'],
    [':status', $values['status'], 'str']
];

$result = $pdo->otherBinded($sql, $bindings);

// Check insert result
if ($result === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'There was an error adding the account.'
    ]);
    exit;
}

// Get newest account
$newest = $pdo->selectNotBinded(
    'SELECT id, fname, lname, email, status
     FROM admins ORDER BY id DESC LIMIT 1'
);

$admin = null;

if (is_array($newest) && count($newest) > 0) {
    $row = $newest[0];

    $admin = [
        'id' => (int)$row['id'],
        'first_name' => $row['fname'],
        'last_name' => $row['lname'],
        'email' => $row['email'],
        'status' => $row['status']
    ];
}

// Return success response
echo json_encode([
    'error' => false,
    'message' => 'Admin Information Added',
    'admin' => $admin
]);

?>
