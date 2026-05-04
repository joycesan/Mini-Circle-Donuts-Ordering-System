<?php
require_once __DIR__ . '/includes/header.php';
$featured = $pdo->query('SELECT p.*, c.category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.status="Available" ORDER BY p.id DESC LIMIT 6')->fetchAll();
?>
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="pill">Stylish • Affordable • Curated Ukay Finds</span>
                <h1 class="display-5 fw-bold mt-3">Shop trendy ukay clothes online with ease.</h1>
                <p class="lead text-muted">No customer login needed. Browse fashion pieces, add to cart, checkout, pay through GCash or manual proof, then track your order anytime.</p>
                <div class="d-flex gap-2 flex-wrap mt-4">
                    <a href="<?= base_url('products.php') ?>" class="btn btn-pink btn-lg"><i class="fa-solid fa-bag-shopping"></i> Shop Now</a>
                    <a href="<?= base_url('track_order.php') ?>" class="btn btn-outline-dark btn-lg">Track Order</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-card">
                    <div class="hero-icon">👗</div>
                    <h3 class="mt-3"><?= h($siteSettings['business_name'] ?? APP_NAME) ?></h3>
                    <p class="text-muted">Fashionable ukay pieces for everyday wear, date outfits, casual looks, and unique finds.</p>
                    <div class="hero-mini">
                        <span>Tops</span>
                        <span>Dresses</span>
                        <span>Jackets</span>
                        <span>Bags</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title">Featured Fashion Picks</h2>
        <a href="<?= base_url('products.php') ?>" class="link-dark">View all</a>
    </div>
    <div class="row g-4">
        <?php foreach ($featured as $product): ?>
            <div class="col-md-6 col-lg-4">
                <?php include __DIR__ . '/product_card.php'; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
