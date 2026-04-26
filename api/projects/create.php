<?php
// api/projects/create.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$name   = trim($data['name']   ?? '');
$client = trim($data['client'] ?? '');
$desc   = trim($data['description'] ?? $data['desc'] ?? '');
$status = $data['status']  ?? 'To Do';
$budget = (float)($data['budget'] ?? 0);
$repo   = trim($data['repo'] ?? $data['repo_url'] ?? '');
$start  = $data['start_date'] ?? null;
$end    = $data['end_date']   ?? null;

if (!$name || !$client) {
    echo json_encode(['success' => false, 'message' => 'Name and client are required.']);
    exit;
}

$pdo = db();
$stmt = $pdo->prepare('INSERT INTO projects (name,client,description,status,budget,repo_url,start_date,end_date) VALUES (?,?,?,?,?,?,?,?)');
$stmt->execute([$name, $client, $desc, $status, $budget, $repo ?: null, $start ?: null, $end ?: null]);
$id = $pdo->lastInsertId();
$pdo->prepare('INSERT INTO activities (type,message,icon) VALUES (?,?,?)')->execute(['project', "New project added: $name", 'folder']);
$project = $pdo->prepare('SELECT * FROM projects WHERE id=?');
$project->execute([$id]);
echo json_encode(['success' => true, 'data' => $project->fetch()]);
