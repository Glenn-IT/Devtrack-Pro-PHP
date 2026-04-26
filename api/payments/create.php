<?php
// api/payments/create.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$project_id   = (int)($data['project_id']   ?? 0);
$total        = (float)($data['total']       ?? 0);
$paid         = (float)($data['paid']        ?? 0);
$status       = $data['status']       ?? 'Unpaid';
$paid_date    = $data['paid_date']    ?? null;
$payment_mode = trim($data['payment_mode'] ?? '');
$commission   = (float)($data['commission'] ?? 0);
$notes        = trim($data['notes'] ?? '');

if (!$project_id || $total < 0) {
    echo json_encode(['success' => false, 'message' => 'project_id and valid total required.']);
    exit;
}

$pdo = db();
$pdo->prepare('INSERT INTO payments (project_id,total,paid,status,paid_date,payment_mode,commission,notes) VALUES (?,?,?,?,?,?,?,?)')
    ->execute([$project_id, $total, $paid, $status, $paid_date ?: null, $payment_mode ?: null, $commission, $notes ?: null]);
$id = $pdo->lastInsertId();

// Update project paid amount
$pdo->prepare('UPDATE projects SET paid=(SELECT COALESCE(SUM(paid),0) FROM payments WHERE project_id=?) WHERE id=?')
    ->execute([$project_id, $project_id]);

$pdo->prepare('INSERT INTO activities (type,message,icon) VALUES (?,?,?)')->execute(['payment', "Payment of ₱" . number_format($paid) . " added for project #$project_id", 'currency']);

$row = $pdo->prepare('SELECT pay.*, pr.name AS project_name, pr.client FROM payments pay JOIN projects pr ON pr.id=pay.project_id WHERE pay.id=?');
$row->execute([$id]);
echo json_encode(['success' => true, 'data' => $row->fetch()]);
