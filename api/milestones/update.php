<?php
// api/milestones/update.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$id       = (int)($data['id'] ?? 0);
$title    = trim($data['title'] ?? '');
$due_date = $data['due_date'] ?? $data['date'] ?? null;
$is_done  = (int)($data['is_done'] ?? 0);

if (!$id || !$title) { echo json_encode(['success' => false, 'message' => 'id and title required.']); exit; }

$pdo = db();
$pdo->prepare('UPDATE milestones SET title=?, due_date=?, is_done=? WHERE id=?')
    ->execute([$title, $due_date ?: null, $is_done, $id]);
$ms = $pdo->prepare('SELECT * FROM milestones WHERE id=?');
$ms->execute([$id]);
echo json_encode(['success' => true, 'data' => $ms->fetch()]);
