<?php
// api/auth/login.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');

if (is_logged_in()) { echo json_encode(['success' => true, 'message' => 'Already logged in.']); exit; }

$data     = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$email    = trim($data['email']    ?? '');
$password = trim($data['password'] ?? '');

if (!$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Email and password required.']);
    exit;
}

$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role'];
    echo json_encode(['success' => true, 'data' => ['id' => $user['id'], 'name' => $user['name'], 'role' => $user['role']]]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
}
