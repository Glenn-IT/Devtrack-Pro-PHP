<?php
// api/projects/update.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$id     = (int)($data['id'] ?? 0);
$name   = trim($data['name']   ?? '');
$client = trim($data['client'] ?? '');
$desc   = trim($data['description'] ?? $data['desc'] ?? '');
$status = $data['status']  ?? 'To Do';
$budget = (float)($data['budget'] ?? 0);
$repo   = trim($data['repo'] ?? $data['repo_url'] ?? '');
$start  = $data['start_date'] ?? null;
$end    = $data['end_date']   ?? null;

if (!$id || !$name || !$client) {
    echo json_encode(['success' => false, 'message' => 'ID, name and client are required.']);
    exit;
}

$pdo = db();
$pdo->prepare('UPDATE projects SET name=?,client=?,description=?,status=?,budget=?,repo_url=?,start_date=?,end_date=? WHERE id=?')
    ->execute([$name, $client, $desc, $status, $budget, $repo ?: null, $start ?: null, $end ?: null, $id]);
$project = $pdo->prepare('SELECT * FROM projects WHERE id=?');
$project->execute([$id]);
echo json_encode(['success' => true, 'data' => $project->fetch()]);
