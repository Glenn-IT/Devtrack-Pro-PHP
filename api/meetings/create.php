<?php
// api/meetings/create.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$project_id = (int)($data['project_id'] ?? 0);
$type       = trim($data['type'] ?? '');
$meet_date  = $data['meet_date'] ?? $data['date'] ?? '';
$meet_time  = $data['meet_time'] ?? $data['time'] ?? '';
$platform   = $data['platform'] ?? 'Zoom';
$notes      = trim($data['notes'] ?? '');
$status     = $data['status'] ?? 'Scheduled';

if (!$project_id || !$type || !$meet_date || !$meet_time) {
    echo json_encode(['success' => false, 'message' => 'project_id, type, date, and time are required.']);
    exit;
}

$pdo = db();
$pr = $pdo->prepare('SELECT name, client FROM projects WHERE id=? LIMIT 1');
$pr->execute([$project_id]);
$proj = $pr->fetch();
if (!$proj) { echo json_encode(['success' => false, 'message' => 'Project not found.']); exit; }

$pdo->prepare('INSERT INTO meetings (project_id, client, type, meet_date, meet_time, platform, notes) VALUES (?,?,?,?,?,?,?)')
    ->execute([$project_id, $proj['client'], $type, $meet_date, $meet_time, $platform, $notes ?: null]);
$id = $pdo->lastInsertId();
$pdo->prepare('INSERT INTO activities (type,message,icon) VALUES (?,?,?)')->execute(['meeting', "Meeting scheduled: $type with {$proj['client']}", 'calendar']);

$row = $pdo->prepare('SELECT m.*, pr.name AS project_name FROM meetings m LEFT JOIN projects pr ON pr.id=m.project_id WHERE m.id=?');
$row->execute([$id]);
echo json_encode(['success' => true, 'data' => $row->fetch()]);
