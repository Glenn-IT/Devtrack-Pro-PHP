<?php
// api/projects/list.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$pdo = db();
$projects = $pdo->query('SELECT * FROM projects ORDER BY id DESC')->fetchAll();
echo json_encode(['success' => true, 'data' => $projects]);
