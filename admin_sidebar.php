<aside class="admin-sidebar" id="adminSidebar">
    <a class="admin-brand" href="<?= base_url('admin/dashboard.php') ?>">
        <span class="brand-badge"><i class="fa-solid fa-shirt"></i></span>
        <span><?= h($siteSettings['business_name'] ?? APP_NAME) ?><br><small>Admin Panel</small></span>
    </a>
    <nav class="admin-menu">
        <a href="<?= base_url('admin/dashboard.php') ?>"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        <a href="<?= base_url('admin/orders.php') ?>"><i class="fa-solid fa-receipt"></i> Orders</a>
        <a href="<?= base_url('admin/products.php') ?>"><i class="fa-solid fa-shirt"></i> Products</a>
        <a href="<?= base_url('admin/categories.php') ?>"><i class="fa-solid fa-tags"></i> Categories</a>
        <a href="<?= base_url('admin/notifications.php') ?>"><i class="fa-solid fa-bell"></i> Notifications</a>
        <a href="<?= base_url('admin/settings.php') ?>"><i class="fa-solid fa-gear"></i> Settings / Theme</a>
        <a href="<?= base_url('index.php') ?>" target="_blank"><i class="fa-solid fa-store"></i> View Store</a>
    </nav>
</aside>
