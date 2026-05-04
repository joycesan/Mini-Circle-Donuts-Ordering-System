<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$id=(int)($_GET['id']??0);
$stmt=$pdo->prepare('SELECT * FROM orders WHERE id=?'); $stmt->execute([$id]); $order=$stmt->fetch();
if(!$order) die('Order not found.');
$stmt=$pdo->prepare('SELECT * FROM order_items WHERE order_id=?'); $stmt->execute([$id]); $items=$stmt->fetchAll();
$settings=get_settings($pdo);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Receipt <?= h($order['order_code']) ?></title>
<style>
body{font-family:Arial,sans-serif;color:#222;margin:30px}.receipt{max-width:720px;margin:auto;border:1px solid #ddd;padding:24px;border-radius:12px}h1,h2{text-align:center;margin:5px}.muted{color:#666}.row{display:flex;justify-content:space-between;margin:6px 0}table{width:100%;border-collapse:collapse;margin-top:20px}th,td{border-bottom:1px solid #ddd;padding:10px;text-align:left}.total{text-align:right;font-size:20px;font-weight:bold}@media print{button{display:none}.receipt{border:0}}
</style></head><body>
<div class="receipt">
<h1><?= h($settings['business_name']) ?></h1>
<p style="text-align:center" class="muted"><?= h($settings['business_address']) ?> • <?= h($settings['business_contact']) ?></p>
<hr>
<h2>Order Receipt</h2>
<div class="row"><strong>Order Code:</strong><span><?= h($order['order_code']) ?></span></div>
<div class="row"><strong>Customer:</strong><span><?= h($order['customer_name']) ?></span></div>
<div class="row"><strong>Contact:</strong><span><?= h($order['contact_number']) ?></span></div>
<div class="row"><strong>Payment:</strong><span><?= h($order['payment_status']) ?></span></div>
<div class="row"><strong>Date:</strong><span><?= h($order['created_at']) ?></span></div>
<table><thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead><tbody>
<?php foreach($items as $i): ?><tr><td><?= h($i['product_name']) ?></td><td><?= (int)$i['quantity'] ?></td><td><?= money($i['price']) ?></td><td><?= money($i['total']) ?></td></tr><?php endforeach; ?>
</tbody></table>
<p class="total">Total: <?= money($order['total_amount']) ?></p>
<p class="muted">Thank you for shopping with us!</p>
<button onclick="window.print()">Print Receipt</button>
</div></body></html>