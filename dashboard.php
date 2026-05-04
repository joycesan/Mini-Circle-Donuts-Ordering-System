<?php
require_once __DIR__ . '/../includes/admin_header.php';

$totalOrders = (int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$newToday = (int)$pdo->query('SELECT COUNT(*) FROM orders WHERE DATE(created_at)=CURDATE()')->fetchColumn();
$pending = (int)$pdo->query('SELECT COUNT(*) FROM orders WHERE order_status="Pending"')->fetchColumn();
$paid = (int)$pdo->query('SELECT COUNT(*) FROM orders WHERE payment_status="Paid"')->fetchColumn();
$completed = (int)$pdo->query('SELECT COUNT(*) FROM orders WHERE order_status="Completed"')->fetchColumn();
$cancelled = (int)$pdo->query('SELECT COUNT(*) FROM orders WHERE order_status="Cancelled"')->fetchColumn();
$totalSales = (float)$pdo->query('SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE payment_status="Paid"')->fetchColumn();
$todaySales = (float)$pdo->query('SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE payment_status="Paid" AND DATE(created_at)=CURDATE()')->fetchColumn();
$lowStock = $pdo->query('SELECT product_name, stock FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 5')->fetchAll();
$bestSellers = $pdo->query('SELECT product_name, SUM(quantity) qty FROM order_items GROUP BY product_name ORDER BY qty DESC LIMIT 5')->fetchAll();
$recent = latest_orders($pdo, 8);
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="admin-title">Dashboard</h1><p class="text-muted mb-0">Live order overview and notifications.</p></div>
    <a class="btn btn-pink" href="<?= base_url('admin/orders.php') ?>"><i class="fa-solid fa-receipt"></i> Manage Orders</a>
</div>
<div class="row g-3">
    <?php
    $cards = [
        ['Total Orders',$totalOrders,'fa-receipt'],
        ['New Today',$newToday,'fa-bell'],
        ['Pending',$pending,'fa-hourglass-half'],
        ['Paid Orders',$paid,'fa-wallet'],
        ['Completed',$completed,'fa-circle-check'],
        ['Cancelled',$cancelled,'fa-ban'],
        ['Total Sales',money($totalSales),'fa-chart-line'],
        ['Today Sales',money($todaySales),'fa-peso-sign'],
    ];
    foreach($cards as $c): ?>
        <div class="col-md-6 col-xl-3"><div class="dash-card"><i class="fa-solid <?= $c[2] ?>"></i><span><?= h($c[0]) ?></span><strong><?= h($c[1]) ?></strong></div></div>
    <?php endforeach; ?>
</div>
<div class="row g-4 mt-2">
    <div class="col-lg-7">
        <div class="soft-card p-4">
            <h5>Recent Orders</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Code</th><th>Customer</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach($recent as $o): ?>
                        <tr>
                            <td><?= h($o['order_code']) ?></td><td><?= h($o['customer_name']) ?></td><td><?= money($o['total_amount']) ?></td>
                            <td><span class="badge text-bg-primary"><?= h($o['order_status']) ?></span> <span class="badge text-bg-success"><?= h($o['payment_status']) ?></span></td>
                            <td><a class="btn btn-sm btn-outline-dark" href="<?= base_url('admin/order_view.php?id='.(int)$o['id']) ?>">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="soft-card p-4 mb-4">
            <h5>Best-selling Products</h5>
            <?php foreach($bestSellers as $b): ?><div class="d-flex justify-content-between border-bottom py-2"><span><?= h($b['product_name']) ?></span><strong><?= (int)$b['qty'] ?> sold</strong></div><?php endforeach; ?>
            <?php if(!$bestSellers): ?><p class="text-muted">No sales yet.</p><?php endif; ?>
        </div>
        <div class="soft-card p-4">
            <h5>Low Stock Products</h5>
            <?php foreach($lowStock as $l): ?><div class="d-flex justify-content-between border-bottom py-2"><span><?= h($l['product_name']) ?></span><span class="badge text-bg-warning"><?= (int)$l['stock'] ?> left</span></div><?php endforeach; ?>
            <?php if(!$lowStock): ?><p class="text-muted">All stocks look good.</p><?php endif; ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>