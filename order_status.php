<?php
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/json');
$code = trim($_GET['code'] ?? '');
$contact = trim($_GET['contact'] ?? '');
$stmt = $pdo->prepare('SELECT order_code, order_status, payment_status, total_amount, created_at FROM orders WHERE order_code=? AND (?="" OR contact_number=?) LIMIT 1');
$stmt->execute([$code, $contact, $contact]);
echo json_encode($stmt->fetch() ?: ['error' => 'Order not found']);
?>