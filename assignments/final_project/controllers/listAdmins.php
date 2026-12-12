
<?php
/**
 * listAdmins.php — Fetch GET controller (not an HTML page)
 *
 * JavaScript requests the account records.
 * PHP retrieves the records from the admins table
 * and returns JSON.
 *
 * Only admins can view the account list.
 * Passwords and password hashes are never returned.
 */

require_once __DIR__ . '/../classes/Pdo_methods.php';

header('Content-Type: application/json');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check admin permissions
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'admin') {
    echo json_encode([
        'error' => true,
        'message' => 'You are not authorized to view accounts.',
        'admins' => []
    ]);
    exit;
}

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode([
        'error' => true,
        'message' => 'Use GET to load accounts.',
        'admins' => []
    ]);
    exit;
}

// Connect to database
$pdo = new PdoMethods();

// Retrieve accounts WITHOUT passwords
$rows = $pdo->selectNotBinded(
    'SELECT id, fname, lname, email, status FROM admins'
);

// Check for database errors
if ($rows === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'Could not load accounts.',
        'admins' => []
    ]);
    exit;
}

// Convert database rows into JSON format
$admins = [];

foreach ($rows as $row) {
    $admins[] = [
        'id' => (int)$row['id'],
        'first_name' => $row['fname'],
        'last_name' => $row['lname'],
        'email' => $row['email'],
        'status' => $row['status']
    ];
}

// Return JSON
echo json_encode([
    'error' => false,
    'message' => 'OK',
    'admins' => $admins
]);

?>
