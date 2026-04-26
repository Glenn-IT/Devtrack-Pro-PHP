<?php
// api/projects/github_sync.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$id = (int)($_GET['id'] ?? 0);
if (!$id) { echo json_encode(['success' => false, 'message' => 'ID required.']); exit; }

$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM projects WHERE id=? LIMIT 1');
$stmt->execute([$id]);
$project = $stmt->fetch();
if (!$project) { echo json_encode(['success' => false, 'message' => 'Project not found.']); exit; }

$repo_url = $project['repo_url'] ?? '';
if (!$repo_url) { echo json_encode(['success' => false, 'message' => 'No repo URL set for this project.']); exit; }

// Extract owner/repo from GitHub URL
if (!preg_match('#github\.com/([^/]+/[^/]+?)(?:\.git)?/?$#', $repo_url, $m)) {
    echo json_encode(['success' => false, 'message' => 'Invalid GitHub URL.']); exit;
}
$repo_path = $m[1];

// Call GitHub API for commits
$api_url = "https://api.github.com/repos/{$repo_path}/commits?per_page=100";
$ctx = stream_context_create(['http' => [
    'method' => 'GET',
    'header' => "User-Agent: DevTrack-Pro\r\nAccept: application/vnd.github.v3+json\r\n",
    'timeout' => 8,
    'ignore_errors' => true,
]]);
$resp = @file_get_contents($api_url, false, $ctx);
$commits = $resp ? json_decode($resp, true) : [];

if (!is_array($commits)) { echo json_encode(['success' => false, 'message' => 'GitHub API error.']); exit; }

$count    = count($commits);
$progress = min(100, $count * 5);
$status   = $progress >= 100 ? 'Completed' : ($progress > 0 ? 'Ongoing' : 'To Do');

$pdo->prepare('UPDATE projects SET progress=?, status=? WHERE id=?')->execute([$progress, $status, $id]);
echo json_encode(['success' => true, 'data' => ['progress' => $progress, 'status' => $status, 'commits' => $count]]);
