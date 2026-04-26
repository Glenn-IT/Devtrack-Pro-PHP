<?php
// api/tasks/create.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$project_id = (int)($data['project_id'] ?? 0);
$title      = trim($data['title'] ?? '');

if (!$project_id || !$title) {
    echo json_encode(['success' => false, 'message' => 'project_id and title required.']);
    exit;
}

$pdo = db();
$sort = $pdo->prepare('SELECT COALESCE(MAX(sort_order),0)+1 AS n FROM tasks WHERE project_id=?');
$sort->execute([$project_id]);
$next = (int)$sort->fetchColumn();

$pdo->prepare('INSERT INTO tasks (project_id, title, is_done, sort_order) VALUES (?,?,0,?)')->execute([$project_id, $title, $next]);
$id = $pdo->lastInsertId();

// Recalc progress
$row = $pdo->prepare('SELECT COUNT(*) AS total, SUM(is_done) AS done FROM tasks WHERE project_id=?');
$row->execute([$project_id]);
$r = $row->fetch();
$progress = $r['total'] > 0 ? round(($r['done'] / $r['total']) * 100) : 0;
$pdo->prepare('UPDATE projects SET progress=? WHERE id=?')->execute([$progress, $project_id]);

$task = $pdo->prepare('SELECT * FROM tasks WHERE id=?');
$task->execute([$id]);
echo json_encode(['success' => true, 'data' => $task->fetch(), 'progress' => $progress]);
