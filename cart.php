<?php
require_once __DIR__ . '/includes/header.php';
$items = cart_items($pdo);
$settings = get_settings($pdo);
$subtotal = array_sum(array_column($items, 'line_total'));
$deliveryFee = (float)$settings['delivery_fee'];
$total = $subtotal + ($items ? $deliveryFee : 0);
?>
<section class="page-header"><div class="container"><h1>Your Cart</h1><p>Review your order before checkout.</p></div></section>
<div class="container py-4">
    <?php if (isset($_GET['added'])): ?><div class="alert alert-success">Product added to cart.</div><?php endif; ?>
    <?php if (!$items): ?>
        <div class="empty-card text-center">
            <div class="display-3">🛒</div>
            <h3>Your cart is empty</h3>
            <a href="<?= base_url('products.php') ?>" class="btn btn-pink">Start Ordering</a>
        </div>
    <?php else: ?>
        <form method="post" action="<?= base_url('update_cart.php') ?>">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div class="table-responsive card soft-card">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Product</th><th>Price</th><th style="width:140px">Qty</th><th>Total</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><div class="d-flex gap-3 align-items-center"><img class="cart-img" src="<?= h(upload_url($item['image'])) ?>"><div><strong><?= h($item['product_name']) ?></strong><div class="small text-muted"><?= h($item['category_name']) ?></div></div></div></td>
                            <td><?= money($item['price']) ?></td>
                            <td><input class="form-control" type="number" min="1" max="<?= (int)$item['stock'] ?>" name="qty[<?= (int)$item['id'] ?>]" value="<?= (int)$item['quantity'] ?>"></td>
                            <td><?= money($item['line_total']) ?></td>
                            <td><button class="btn btn-sm btn-outline-danger" name="remove" value="<?= (int)$item['id'] ?>"><i class="fa-solid fa-trash"></i></button></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="row justify-content-end mt-4">
                <div class="col-md-5">
                    <div class="summary-card">
                        <div class="d-flex justify-content-between"><span>Subtotal</span><strong><?= money($subtotal) ?></strong></div>
                        <div class="d-flex justify-content-between"><span>Delivery Fee</span><strong><?= money($deliveryFee) ?></strong></div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5"><span>Total</span><strong><?= money($total) ?></strong></div>
                        <div class="d-grid gap-2 mt-3">
                            <button class="btn btn-light">Update Cart</button>
                            <a href="<?= base_url('checkout.php') ?>" class="btn btn-pink btn-lg">Proceed to Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>