<?php
// api/milestones/list.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$project_id = (int)($_GET['project_id'] ?? 0);
if (!$project_id) { echo json_encode(['success' => false, 'message' => 'project_id required.']); exit; }

$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM milestones WHERE project_id=? ORDER BY sort_order, id');
$stmt->execute([$project_id]);
echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
