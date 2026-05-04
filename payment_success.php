<?php
require_once __DIR__ . '/includes/header.php';
$code = $_GET['order'] ?? ($_SESSION['last_order_code'] ?? '');
$stmt = $pdo->prepare('SELECT * FROM orders WHERE order_code=? LIMIT 1');
$stmt->execute([$code]);
$order = $stmt->fetch();
if (!$order) redirect(base_url('track_order.php'));
$items = $pdo->prepare('SELECT * FROM order_items WHERE order_id=?');
$items->execute([$order['id']]);
$orderItems = $items->fetchAll();
?>
<section class="container py-5">
    <?php if (!empty($_SESSION['payment_warning'])): ?>
        <div class="alert alert-warning"><?= h($_SESSION['payment_warning']); unset($_SESSION['payment_warning']); ?></div>
    <?php endif; ?>
    <div class="success-card text-center">
        <div class="display-3">✅</div>
        <h1>Order placed successfully!</h1>
        <p class="lead">Your tracking code is:</p>
        <div class="tracking-code"><?= h($order['order_code']) ?></div>
        <p class="mt-3">Use this code and your contact number to track your order.</p>
        <div class="row justify-content-center mt-4">
            <div class="col-lg-7">
                <div class="soft-card text-start">
                    <h5>Order Summary</h5>
                    <?php foreach ($orderItems as $item): ?>
                        <div class="d-flex justify-content-between border-bottom py-2"><span><?= h($item['product_name']) ?> × <?= (int)$item['quantity'] ?></span><strong><?= money($item['total']) ?></strong></div>
                    <?php endforeach; ?>
                    <div class="d-flex justify-content-between mt-3"><span>Total</span><strong><?= money($order['total_amount']) ?></strong></div>
                    <div class="d-flex justify-content-between"><span>Payment</span><strong><?= h($order['payment_status']) ?></strong></div>
                    <div class="d-flex justify-content-between"><span>Status</span><strong><?= h($order['order_status']) ?></strong></div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center gap-2 flex-wrap mt-4">
            <a class="btn btn-pink" href="<?= base_url('track_order.php?code='.urlencode($order['order_code'])) ?>">Track Order</a>
            <a class="btn btn-outline-pink" href="<?= base_url('upload_payment_proof.php') ?>">Upload Proof</a>
            <a class="btn btn-outline-dark" href="<?= base_url('products.php') ?>">Order More</a>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>