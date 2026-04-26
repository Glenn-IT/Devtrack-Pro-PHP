<?php
// api/meetings/update.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$id         = (int)($data['id'] ?? 0);
$project_id = (int)($data['project_id'] ?? 0);
$type       = trim($data['type'] ?? '');
$meet_date  = $data['meet_date'] ?? $data['date'] ?? '';
$meet_time  = $data['meet_time'] ?? $data['time'] ?? '';
$platform   = $data['platform'] ?? 'Zoom';
$notes      = trim($data['notes'] ?? '');
$status     = $data['status'] ?? 'Scheduled';

if (!$id) { echo json_encode(['success' => false, 'message' => 'id required.']); exit; }

$pdo = db();
$client = '';
if ($project_id) {
    $pr = $pdo->prepare('SELECT client FROM projects WHERE id=? LIMIT 1');
    $pr->execute([$project_id]);
    $client = $pr->fetchColumn() ?: '';
}

$pdo->prepare('UPDATE meetings SET project_id=?,client=?,type=?,meet_date=?,meet_time=?,platform=?,notes=? WHERE id=?')
    ->execute([$project_id ?: null, $client, $type, $meet_date, $meet_time, $platform, $notes ?: null, $id]);

$row = $pdo->prepare('SELECT m.*, pr.name AS project_name FROM meetings m LEFT JOIN projects pr ON pr.id=m.project_id WHERE m.id=?');
$row->execute([$id]);
echo json_encode(['success' => true, 'data' => $row->fetch()]);
