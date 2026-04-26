<?php
// api/milestones/delete.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$id = (int)($data['id'] ?? 0);
if (!$id) { echo json_encode(['success' => false, 'message' => 'id required.']); exit; }

db()->prepare('DELETE FROM milestones WHERE id=?')->execute([$id]);
echo json_encode(['success' => true]);
