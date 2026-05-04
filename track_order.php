<?php
require_once __DIR__ . '/includes/header.php';
$code = trim($_GET['code'] ?? '');
$contact = trim($_GET['contact'] ?? '');
$order = null; $items = [];
if ($code && $contact) {
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE order_code=? AND contact_number=? LIMIT 1');
    $stmt->execute([$code, $contact]);
    $order = $stmt->fetch();
} elseif ($code && isset($_GET['code'])) {
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE order_code=? LIMIT 1');
    $stmt->execute([$code]);
    $order = $stmt->fetch();
}
if ($order) {
    $stmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id=?');
    $stmt->execute([$order['id']]);
    $items = $stmt->fetchAll();
}
$statuses = ['Pending','Confirmed','Preparing','Out for Delivery','Ready for Pick-up','Completed','Cancelled'];
$currentIndex = $order ? array_search($order['order_status'], $statuses, true) : false;
?>
<section class="page-header"><div class="container"><h1>Track Order</h1><p>Enter order code and contact number.</p></div></section>
<div class="container py-4">
    <?php if (isset($_GET['payment'])): ?><div class="alert alert-warning">Payment was not completed. You may contact admin or use another payment method.</div><?php endif; ?>
    <form class="soft-card p-4 mb-4" method="get">
        <div class="row g-3">
            <div class="col-md-5"><label class="form-label">Order Code</label><input name="code" class="form-control" value="<?= h($code) ?>" placeholder="MCORD-2026-0001" required></div>
            <div class="col-md-5"><label class="form-label">Contact Number</label><input name="contact" class="form-control" value="<?= h($contact) ?>" placeholder="09xxxxxxxxx"></div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-pink w-100">Track</button></div>
            <div class="col-12 small text-muted">Tip: For stricter tracking, enter the contact number used in checkout.</div>
        </div>
    </form>
    <?php if ($code && !$order): ?>
        <div class="alert alert-danger">No order found. Please check your code/contact number.</div>
    <?php endif; ?>
    <?php if ($order): ?>
        <div class="soft-card p-4">
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <div><h3><?= h($order['order_code']) ?></h3><p class="mb-0"><?= h($order['customer_name']) ?> • <?= h($order['contact_number']) ?></p></div>
                <div><span class="badge text-bg-primary fs-6"><?= h($order['order_status']) ?></span> <span class="badge text-bg-success fs-6"><?= h($order['payment_status']) ?></span></div>
            </div>
            <div class="status-track my-4">
                <?php foreach ($statuses as $i => $status): ?>
                    <div class="status-step <?= $currentIndex !== false && $i <= $currentIndex ? 'active' : '' ?>"><span><?= $i+1 ?></span><small><?= h($status) ?></small></div>
                <?php endforeach; ?>
            </div>
            <h5>Items</h5>
            <?php foreach ($items as $item): ?>
                <div class="d-flex justify-content-between border-bottom py-2"><span><?= h($item['product_name']) ?> × <?= (int)$item['quantity'] ?></span><strong><?= money($item['total']) ?></strong></div>
            <?php endforeach; ?>
            <div class="d-flex justify-content-between mt-3"><span>Total Amount</span><strong><?= money($order['total_amount']) ?></strong></div>
            <div class="mt-3"><strong>Address:</strong> <?= h($order['address']) ?></div>
            <div><strong>Preferred Date/Time:</strong> <?= h($order['preferred_datetime']) ?></div>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>