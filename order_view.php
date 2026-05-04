<?php
require_once __DIR__ . '/../includes/admin_header.php';
$id=(int)($_GET['id']??0);
$stmt=$pdo->prepare('SELECT * FROM orders WHERE id=?'); $stmt->execute([$id]); $order=$stmt->fetch();
if(!$order) die('Order not found.');
$stmt=$pdo->prepare('SELECT * FROM order_items WHERE order_id=?'); $stmt->execute([$id]); $items=$stmt->fetchAll();
$stmt=$pdo->prepare('SELECT * FROM payments WHERE order_id=? ORDER BY id DESC LIMIT 1'); $stmt->execute([$id]); $payment=$stmt->fetch();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="admin-title"><?= h($order['order_code']) ?></h1><p class="text-muted mb-0">Full order details</p></div>
    <div class="d-flex gap-2"><a class="btn btn-outline-dark" href="<?= base_url('admin/orders.php') ?>">Back</a><a class="btn btn-pink" target="_blank" href="<?= base_url('admin/print_order.php?id='.(int)$order['id']) ?>">Print Receipt</a></div>
</div>
<?php if(isset($_GET['saved'])): ?><div class="alert alert-success">Order updated.</div><?php endif; ?>
<div class="row g-4">
<div class="col-lg-8">
    <div class="soft-card p-4">
        <h5>Customer Information</h5>
        <div class="row">
            <div class="col-md-6"><strong>Name:</strong> <?= h($order['customer_name']) ?></div>
            <div class="col-md-6"><strong>Contact:</strong> <?= h($order['contact_number']) ?></div>
            <div class="col-md-6"><strong>Email:</strong> <?= h($order['email']) ?></div>
            <div class="col-md-6"><strong>Order Type:</strong> <?= h($order['order_type']) ?></div>
            <div class="col-12"><strong>Address:</strong> <?= h($order['address']) ?></div>
            <div class="col-md-6"><strong>Preferred Date:</strong> <?= h($order['preferred_datetime']) ?></div>
            <div class="col-12"><strong>Notes:</strong> <?= h($order['notes']) ?></div>
        </div>
        <hr>
        <h5>Products Ordered</h5>
        <div class="table-responsive"><table class="table"><thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead><tbody>
        <?php foreach($items as $item): ?><tr><td><?= h($item['product_name']) ?></td><td><?= (int)$item['quantity'] ?></td><td><?= money($item['price']) ?></td><td><?= money($item['total']) ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
        <div class="text-end">
            <p>Subtotal: <strong><?= money($order['subtotal']) ?></strong></p>
            <p>Delivery Fee: <strong><?= money($order['delivery_fee']) ?></strong></p>
            <h4>Total: <?= money($order['total_amount']) ?></h4>
        </div>
    </div>
</div>
<div class="col-lg-4">
    <form class="soft-card p-4" method="post" action="<?= base_url('admin/order_update.php') ?>">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
        <h5>Update Status</h5>
        <label class="form-label mt-2">Order Status</label>
        <select name="order_status" class="form-select">
            <?php foreach(['Pending','Confirmed','Preparing','Out for Delivery','Ready for Pick-up','Completed','Cancelled'] as $s): ?><option <?= $order['order_status']===$s?'selected':'' ?>><?= h($s) ?></option><?php endforeach; ?>
        </select>
        <label class="form-label mt-3">Payment Status</label>
        <select name="payment_status" class="form-select">
            <?php foreach(['Unpaid','Pending','Paid','Failed','Refunded'] as $s): ?><option <?= $order['payment_status']===$s?'selected':'' ?>><?= h($s) ?></option><?php endforeach; ?>
        </select>
        <button class="btn btn-pink w-100 mt-3">Save Update</button>
        <a class="btn btn-outline-danger w-100 mt-2 confirm-delete" href="<?= base_url('admin/order_update.php?delete='.(int)$order['id']) ?>">Delete Order</a>
    </form>
    <div class="soft-card p-4 mt-4">
        <h5>Payment Details</h5>
        <p><strong>Method:</strong> <?= h($order['payment_method']) ?></p>
        <p><strong>Status:</strong> <?= h($order['payment_status']) ?></p>
        <p><strong>Reference:</strong> <?= h($payment['payment_reference'] ?? '') ?></p>
        <?php if(!empty($payment['checkout_url'])): ?><p><a target="_blank" href="<?= h($payment['checkout_url']) ?>">Open Checkout URL</a></p><?php endif; ?>
        <?php if(!empty($payment['proof_image'])): ?><img class="proof-img" src="<?= h(upload_url($payment['proof_image'])) ?>" alt="Proof"><?php endif; ?>
    </div>
</div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>