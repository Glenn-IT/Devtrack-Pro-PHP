<?php
// api/payments/delete.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$id = (int)($data['id'] ?? 0);
if (!$id) { echo json_encode(['success' => false, 'message' => 'id required.']); exit; }

$pdo = db();
$stmt = $pdo->prepare('SELECT project_id FROM payments WHERE id=?');
$stmt->execute([$id]);
$pid = $stmt->fetchColumn();

$pdo->prepare('DELETE FROM payments WHERE id=?')->execute([$id]);

if ($pid) {
    $pdo->prepare('UPDATE projects SET paid=(SELECT COALESCE(SUM(paid),0) FROM payments WHERE project_id=?) WHERE id=?')
        ->execute([$pid, $pid]);
}
echo json_encode(['success' => true]);
