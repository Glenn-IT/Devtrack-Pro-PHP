<?php
// api/auth/me.php
require_once __DIR__ . '/../../config/auth.php';
header('Content-Type: application/json');

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}
echo json_encode(['success' => true, 'data' => current_user()]);
