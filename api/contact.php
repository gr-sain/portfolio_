<?php
/**
 * Contact form API - accepts POST only, saves to MySQL, returns JSON
 */
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$input = [
    'name'    => trim($_POST['name'] ?? ''),
    'email'   => trim($_POST['email'] ?? ''),
    'subject' => trim($_POST['subject'] ?? ''),
    'message' => trim($_POST['message'] ?? ''),
];

$errors = [];

if ($input['name'] === '') {
    $errors[] = 'Name is required.';
}
if (strlen($input['name']) > 100) {
    $errors[] = 'Name is too long.';
}

if ($input['email'] === '') {
    $errors[] = 'Email is required.';
} elseif (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (strlen($input['email']) > 255) {
    $errors[] = 'Email is too long.';
}

if ($input['subject'] === '') {
    $errors[] = 'Subject is required.';
}
if (strlen($input['subject']) > 255) {
    $errors[] = 'Subject is too long.';
}

if ($input['message'] === '') {
    $errors[] = 'Message is required.';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => implode(' ', $errors),
        'errors'  => $errors,
    ]);
    exit;
}

try {
    $pdo = getDb();
    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([
        $input['name'],
        $input['email'],
        $input['subject'],
        $input['message'],
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Message sent! I will get back to you soon.',
    ]);
} catch (PDOException $e) {
    error_log('Contact form DB error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Sorry, something went wrong. Please try again later.',
    ]);
}
