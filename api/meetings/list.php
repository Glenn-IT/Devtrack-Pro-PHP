<?php
// api/meetings/list.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$pdo = db();
$meetings = $pdo->query('SELECT m.*, pr.name AS project_name FROM meetings m LEFT JOIN projects pr ON pr.id=m.project_id ORDER BY m.meet_date ASC')->fetchAll();
echo json_encode(['success' => true, 'data' => $meetings]);
