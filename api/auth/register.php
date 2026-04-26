<?php
// api/auth/register.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');

$data     = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$name     = trim($data['name']     ?? '');
$email    = trim($data['email']    ?? '');
$password = trim($data['password'] ?? '');

if (!$name || !$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Name, email, and password required.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email.']);
    exit;
}

$pdo = db();
$exists = $pdo->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
$exists->execute([$email]);
if ($exists->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Email already registered.']);
    exit;
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)')->execute([$name, $email, $hash, 'admin']);
echo json_encode(['success' => true, 'message' => 'Account created successfully.']);
