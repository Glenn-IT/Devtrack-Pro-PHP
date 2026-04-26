<?php
// api/milestones/create.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$project_id = (int)($data['project_id'] ?? 0);
$title      = trim($data['title'] ?? '');
$due_date   = $data['due_date'] ?? $data['date'] ?? null;
$is_done    = (int)($data['is_done'] ?? 0);

if (!$project_id || !$title) {
    echo json_encode(['success' => false, 'message' => 'project_id and title required.']);
    exit;
}

$pdo = db();
$sort = $pdo->prepare('SELECT COALESCE(MAX(sort_order),0)+1 AS n FROM milestones WHERE project_id=?');
$sort->execute([$project_id]);
$next = (int)$sort->fetchColumn();

$pdo->prepare('INSERT INTO milestones (project_id, title, due_date, is_done, sort_order) VALUES (?,?,?,?,?)')
    ->execute([$project_id, $title, $due_date ?: null, $is_done, $next]);
$id = $pdo->lastInsertId();
$ms = $pdo->prepare('SELECT * FROM milestones WHERE id=?');
$ms->execute([$id]);
echo json_encode(['success' => true, 'data' => $ms->fetch()]);
