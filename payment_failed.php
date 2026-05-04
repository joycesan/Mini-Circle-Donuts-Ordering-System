<?php
require_once __DIR__ . '/includes/functions.php';
$code = $_GET['order'] ?? '';
if ($code) {
    $stmt = $pdo->prepare('UPDATE orders SET payment_status="Failed" WHERE order_code=? AND payment_status!="Paid"');
    $stmt->execute([$code]);
    $pdo->prepare('UPDATE payments p JOIN orders o ON o.id=p.order_id SET p.status="Failed" WHERE o.order_code=? AND p.status!="Paid"')->execute([$code]);
}
redirect(base_url('track_order.php?code=' . urlencode($code) . '&payment=failed'));
?>