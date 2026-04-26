<?php
// api/payments/list.php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
header('Content-Type: application/json');

$pdo = db();
$payments = $pdo->query('SELECT pay.*, pr.name AS project_name, pr.client FROM payments pay JOIN projects pr ON pr.id=pay.project_id ORDER BY pay.id DESC')->fetchAll();
echo json_encode(['success' => true, 'data' => $payments]);
