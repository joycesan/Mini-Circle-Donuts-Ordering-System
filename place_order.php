<?php
require_once __DIR__ . '/includes/functions.php';
verify_csrf();

$items = cart_items($pdo);
if (!$items) redirect(base_url('products.php'));

$required = ['customer_name','contact_number','address','order_type','preferred_datetime','payment_method'];
foreach ($required as $field) {
    if (trim($_POST[$field] ?? '') === '') die('Missing required field: ' . h($field));
}

$settings = get_settings($pdo);
$subtotal = array_sum(array_column($items, 'line_total'));
$deliveryFee = ($_POST['order_type'] ?? 'Delivery') === 'Delivery' ? (float)$settings['delivery_fee'] : 0;
$total = $subtotal + $deliveryFee;
$paymentMethod = $_POST['payment_method'];
$paymentStatus = match($paymentMethod) {
    'PayMongo GCash' => 'Pending',
    'Manual GCash' => 'Pending',
    'Cash on Delivery' => 'Unpaid',
    default => 'Unpaid'
};

try {
    $pdo->beginTransaction();
    foreach ($items as $item) {
        $stmt = $pdo->prepare('SELECT stock FROM products WHERE id=? FOR UPDATE');
        $stmt->execute([$item['id']]);
        $stock = (int)$stmt->fetchColumn();
        if ($stock < (int)$item['quantity']) {
            throw new RuntimeException('Not enough stock for ' . $item['product_name']);
        }
    }

    $orderCode = generate_order_code($pdo);
    $stmt = $pdo->prepare('INSERT INTO orders(order_code, customer_name, contact_number, email, address, order_type, preferred_datetime, notes, subtotal, delivery_fee, total_amount, payment_method, payment_status, order_status, created_at)
        VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,"Pending",NOW())');
    $stmt->execute([
        $orderCode,
        trim($_POST['customer_name']),
        trim($_POST['contact_number']),
        trim($_POST['email'] ?? ''),
        trim($_POST['address']),
        $_POST['order_type'],
        $_POST['preferred_datetime'],
        trim($_POST['notes'] ?? ''),
        $subtotal,
        $deliveryFee,
        $total,
        $paymentMethod,
        $paymentStatus
    ]);
    $orderId = (int)$pdo->lastInsertId();

    $itemStmt = $pdo->prepare('INSERT INTO order_items(order_id, product_id, product_name, quantity, price, total) VALUES(?,?,?,?,?,?)');
    $stockStmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id=?');
    foreach ($items as $item) {
        $itemStmt->execute([$orderId, $item['id'], $item['product_name'], $item['quantity'], $item['price'], $item['line_total']]);
        $stockStmt->execute([$item['quantity'], $item['id']]);
    }

    $proofPath = null;
    if (!empty($_FILES['proof_image']['name'])) {
        $proofPath = safe_upload($_FILES['proof_image'], 'assets/uploads/payments');
    }

    $paymentGateway = $paymentMethod === 'PayMongo GCash' ? 'paymongo' : ($paymentMethod === 'Manual GCash' ? 'manual_gcash' : 'cod');
    $payStmt = $pdo->prepare('INSERT INTO payments(order_id, payment_gateway, payment_reference, checkout_url, amount, status, proof_image, paid_at, created_at) VALUES(?,?,?,?,?,?,?,NULL,NOW())');
    $payStmt->execute([$orderId, $paymentGateway, '', '', $total, $paymentStatus, $proofPath]);

    create_notification($pdo, $orderId, 'New order ' . $orderCode . ' from ' . trim($_POST['customer_name']) . ' - ' . money($total));
    $pdo->commit();

    $_SESSION['cart'] = [];
    $_SESSION['last_order_code'] = $orderCode;

    if ($paymentMethod === 'PayMongo GCash') {
        $order = [
            'id' => $orderId,
            'order_code' => $orderCode,
            'customer_name' => trim($_POST['customer_name']),
            'delivery_fee' => $deliveryFee
        ];
        $result = create_paymongo_checkout($order, $items);
        if ($result['ok'] && !empty($result['checkout_url'])) {
            $pdo->prepare('UPDATE payments SET payment_reference=?, checkout_url=? WHERE order_id=? ORDER BY id DESC LIMIT 1')
                ->execute([$result['checkout_id'], $result['checkout_url'], $orderId]);
            redirect($result['checkout_url']);
        }
        $_SESSION['payment_warning'] = 'Order was saved, but PayMongo checkout did not start: ' . ($result['message'] ?? 'Unknown error') . '. You can use manual GCash or COD.';
        redirect(base_url('payment_success.php?order=' . urlencode($orderCode)));
    }

    redirect(base_url('payment_success.php?order=' . urlencode($orderCode)));
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(400);
    echo '<h3>Order failed</h3><p>' . h($e->getMessage()) . '</p><p><a href="' . base_url('cart.php') . '">Go back to cart</a></p>';
}
?>