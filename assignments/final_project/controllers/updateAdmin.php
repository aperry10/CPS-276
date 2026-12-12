
<?php
/**
 * updateAdmin.php — Fetch POST controller
 *
 * Updates an existing admin or staff account.
 * Passwords are not changed by this controller.
 */

require_once __DIR__ . '/../classes/Validation.php';
require_once __DIR__ . '/../classes/Pdo_methods.php';

header('Content-Type: application/json');

// Only accept POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'error' => true,
        'message' => 'Use POST to update an admin.'
    ]);
    exit;
}

// Read JSON sent by JavaScript.
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid JSON.'
    ]);
    exit;
}

// Get the account ID.
$id = (int)($data['id'] ?? 0);

if ($id < 1) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid admin id.'
    ]);
    exit;
}

// Collect the submitted values.
$values = [
    'first_name' => trim($data['first_name'] ?? ''),
    'last_name' => trim($data['last_name'] ?? ''),
    'email' => trim($data['email'] ?? ''),
    'status' => trim($data['status'] ?? '')
];

// Validate the submitted fields.
$errors = [];
$validator = new Validation();

if (
    $values['first_name'] === '' ||
    !$validator->checkFormat(
        $values['first_name'],
        'name',
        'You must enter a valid first name.'
    )
) {
    $errors['first_name'] = 'You must enter a valid first name.';
}

if (
    $values['last_name'] === '' ||
    !$validator->checkFormat(
        $values['last_name'],
        'name',
        'You must enter a valid last name.'
    )
) {
    $errors['last_name'] = 'You must enter a valid last name.';
}

if (
    $values['email'] === '' ||
    !$validator->checkFormat(
        $values['email'],
        'email',
        'You must enter a valid email address.'
    )
) {
    $errors['email'] = 'You must enter a valid email address.';
}

// Status must be either staff or admin.
if (
    $values['status'] !== 'staff' &&
    $values['status'] !== 'admin'
) {
    $errors['status'] = 'Please select staff or admin.';
}

// Check whether another account already uses this email.
if (!isset($errors['email'])) {

    $pdo = new PdoMethods();

    $sql = "SELECT id FROM admins WHERE email = :email AND id != :id";

    $bindings = [
        [':email', $values['email'], 'str'],
        [':id', $id, 'int']
    ];

    $existing = $pdo->selectBinded($sql, $bindings);

    if ($existing === 'error') {
        echo json_encode([
            'error' => true,
            'message' => 'Could not check the email address.'
        ]);
        exit;
    }

    if (count($existing) > 0) {
        $errors['email'] = 'This email address is already in use.';
    }
}

// Return validation errors without updating.
if (count($errors) > 0) {
    echo json_encode([
        'error' => true,
        'message' => 'Please correct the highlighted fields.',
        'errors' => $errors
    ]);
    exit;
}

// Update the account.
// Notice that password is intentionally NOT included.
$pdo = new PdoMethods();

$sql = "UPDATE admins
        SET fname = :fname,
            lname = :lname,
            email = :email,
            status = :status
        WHERE id = :id";

$bindings = [
    [':fname', $values['first_name'], 'str'],
    [':lname', $values['last_name'], 'str'],
    [':email', $values['email'], 'str'],
    [':status', $values['status'], 'str'],
    [':id', $id, 'int']
];

$result = $pdo->otherBinded($sql, $bindings);

if ($result === 'error') {
    echo json_encode([
        'error' => true,
        'message' => 'There was an error updating the admin.'
    ]);
    exit;
}

// Return successful update.
echo json_encode([
    'error' => false,
    'message' => 'Admin updated successfully.',
    'admin' => [
        'id' => $id,
        'first_name' => $values['first_name'],
        'last_name' => $values['last_name'],
        'email' => $values['email'],
        'status' => $values['status']
    ]
]);

?>
