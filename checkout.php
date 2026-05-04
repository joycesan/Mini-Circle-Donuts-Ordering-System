<?php
require_once __DIR__ . '/includes/header.php';
$items = cart_items($pdo);
if (!$items) redirect(base_url('products.php'));
$settings = get_settings($pdo);
$gcash = get_gcash_settings($pdo);
$subtotal = array_sum(array_column($items, 'line_total'));
$deliveryFee = (float)$settings['delivery_fee'];
$total = $subtotal + $deliveryFee;
?>
<section class="page-header"><div class="container"><h1>Checkout</h1><p>Fill in your details and choose payment method.</p></div></section>
<div class="container py-4">
    <form method="post" action="<?= base_url('place_order.php') ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="soft-card p-4">
                    <h4 class="mb-3">Customer Details</h4>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Full name *</label><input name="customer_name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Contact number *</label><input name="contact_number" class="form-control" required placeholder="09xxxxxxxxx"></div>
                        <div class="col-md-12"><label class="form-label">Email (optional)</label><input type="email" name="email" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Complete address *</label><textarea name="address" class="form-control" rows="3" required></textarea></div>
                        <div class="col-md-6">
                            <label class="form-label">Order type *</label>
                            <select name="order_type" class="form-select" required>
                                <option value="Delivery">Delivery</option>
                                <option value="Pick-up">Pick-up</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Preferred date/time *</label><input type="datetime-local" name="preferred_datetime" class="form-control" required></div>
                        <div class="col-12"><label class="form-label">Notes / special request</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                    </div>
                </div>
                <div class="soft-card p-4 mt-4">
                    <h4 class="mb-3">Payment Method</h4>
                    <div class="payment-option">
                        <input type="radio" name="payment_method" value="PayMongo GCash" id="paymongo" checked>
                        <label for="paymongo"><strong>GCash Online Payment</strong><span>Real hosted checkout using PayMongo after keys are added.</span></label>
                    </div>
                    <div class="payment-option">
                        <input type="radio" name="payment_method" value="Manual GCash" id="manual">
                        <label for="manual"><strong>Manual GCash QR</strong><span>Send payment to business QR, then upload proof.</span></label>
                    </div>
                    <div class="payment-option">
                        <input type="radio" name="payment_method" value="Cash on Delivery" id="cod">
                        <label for="cod"><strong>Cash on Delivery / Pick-up Payment</strong><span>Pay when your order arrives or when you pick it up.</span></label>
                    </div>
                    <?php if (!empty($gcash['gcash_qr'])): ?>
                        <div class="manual-gcash-box mt-3">
                            <p class="mb-1 fw-bold">Manual GCash Details</p>
                            <p class="mb-1"><?= h($gcash['gcash_name']) ?> - <?= h($gcash['gcash_number']) ?></p>
                            <img src="<?= h(upload_url($gcash['gcash_qr'])) ?>" alt="GCash QR" class="gcash-qr">
                            <label class="form-label mt-2">Upload proof now (optional)</label>
                            <input type="file" name="proof_image" accept="image/*" class="form-control">
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="summary-card sticky-lg-top" style="top:90px">
                    <h4>Order Summary</h4>
                    <?php foreach ($items as $item): ?>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span><?= h($item['product_name']) ?> × <?= (int)$item['quantity'] ?></span>
                            <strong><?= money($item['line_total']) ?></strong>
                        </div>
                    <?php endforeach; ?>
                    <div class="d-flex justify-content-between mt-3"><span>Subtotal</span><strong><?= money($subtotal) ?></strong></div>
                    <div class="d-flex justify-content-between"><span>Delivery Fee</span><strong><?= money($deliveryFee) ?></strong></div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5"><span>Total</span><strong><?= money($total) ?></strong></div>
                    <button class="btn btn-pink btn-lg w-100 mt-3">Place Order</button>
                </div>
            </div>
        </div>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>