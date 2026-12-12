
<?php
/**
 * deleteAdmin.php — Fetch POST controller (not an HTML page)
 *
 * JavaScript sends { "id": 12 } for ONE account.
 * This file deletes that account from the admins table.
 * Only admins are allowed to delete accounts.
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
        'message' => 'You are not authorized to delete accounts.'
    ]);
    exit;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'error' => true,
        'message' => 'Use POST to delete an account.'
    ]);
    exit;
}

// Read JSON data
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

// Get account ID
$id = (int)($data['id'] ?? 0);

if ($id < 1) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid account id.'
    ]);
    exit;
}

// Connect to database
$pdo = new PdoMethods();

// Delete account
$sql = 'DELETE FROM admins WHERE id = :id';

$bindings = [
    [':id', $id, 'int']
];

$result = $pdo->otherBinded($sql, $bindings);

// Check result
if ($result === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'There was a problem deleting this account.'
    ]);
    exit;
}

// Return success
echo json_encode([
    'error' => false,
    'message' => 'Admin account deleted successfully'
]);

?>
