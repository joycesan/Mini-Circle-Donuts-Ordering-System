<div class="product-card h-100">
    <img src="<?= h(upload_url($product['image'])) ?>" alt="<?= h($product['product_name']) ?>" class="product-img">
    <div class="p-3">
        <div class="d-flex justify-content-between gap-2">
            <span class="badge rounded-pill bg-light text-dark"><?= h($product['category_name'] ?? 'Product') ?></span>
            <span class="fw-bold text-pink"><?= money($product['price']) ?></span>
        </div>
        <h5 class="mt-2 mb-1"><?= h($product['product_name']) ?></h5>
        <p class="text-muted small mb-2"><?= h($product['description']) ?></p>
        <div class="small mb-3">
            <?php if ((int)$product['stock'] > 0): ?>
                <span class="text-success"><i class="fa-solid fa-circle-check"></i> Available (<?= (int)$product['stock'] ?> left)</span>
            <?php else: ?>
                <span class="text-danger"><i class="fa-solid fa-circle-xmark"></i> Sold out</span>
            <?php endif; ?>
        </div>
        <form method="post" action="<?= base_url('add_to_cart.php') ?>" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <input type="number" name="quantity" value="1" min="1" max="<?= max(1, (int)$product['stock']) ?>" class="form-control qty-input" <?= (int)$product['stock'] <= 0 ? 'disabled' : '' ?>>
            <button name="action" value="cart" class="btn btn-outline-pink flex-fill" <?= (int)$product['stock'] <= 0 ? 'disabled' : '' ?>><i class="fa-solid fa-cart-plus"></i> Add</button>
            <button name="action" value="order_now" class="btn btn-pink flex-fill" <?= (int)$product['stock'] <= 0 ? 'disabled' : '' ?>>Order Now</button>
        </form>
    </div>
</div>