<?php
// api/payments/update.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$id           = (int)($data['id'] ?? 0);
$total        = (float)($data['total'] ?? 0);
$paid         = (float)($data['paid']  ?? 0);
$status       = $data['status']       ?? 'Unpaid';
$paid_date    = $data['paid_date']    ?? null;
$payment_mode = trim($data['payment_mode'] ?? '');
$commission   = (float)($data['commission'] ?? 0);
$notes        = trim($data['notes'] ?? '');

if (!$id) { echo json_encode(['success' => false, 'message' => 'id required.']); exit; }

$pdo = db();
$pdo->prepare('UPDATE payments SET total=?,paid=?,status=?,paid_date=?,payment_mode=?,commission=?,notes=? WHERE id=?')
    ->execute([$total, $paid, $status, $paid_date ?: null, $payment_mode ?: null, $commission, $notes ?: null, $id]);

// Update project paid amount
$stmt = $pdo->prepare('SELECT project_id FROM payments WHERE id=?');
$stmt->execute([$id]);
$pid = $stmt->fetchColumn();
if ($pid) {
    $pdo->prepare('UPDATE projects SET paid=(SELECT COALESCE(SUM(paid),0) FROM payments WHERE project_id=?) WHERE id=?')
        ->execute([$pid, $pid]);
}

$row = $pdo->prepare('SELECT pay.*, pr.name AS project_name, pr.client FROM payments pay JOIN projects pr ON pr.id=pay.project_id WHERE pay.id=?');
$row->execute([$id]);
echo json_encode(['success' => true, 'data' => $row->fetch()]);
