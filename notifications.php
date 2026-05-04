<?php
require_once __DIR__ . '/../includes/admin_header.php';
$pdo->query('UPDATE notifications SET status="read" WHERE status="unread"');
$notifications=$pdo->query('SELECT n.*, o.order_code FROM notifications n LEFT JOIN orders o ON o.id=n.order_id ORDER BY n.created_at DESC LIMIT 100')->fetchAll();
?>
<h1 class="admin-title mb-4">Notifications</h1>
<div class="soft-card p-3">
<?php foreach($notifications as $n): ?>
    <div class="notif-item">
        <div><strong><?= h($n['message']) ?></strong><div class="small text-muted"><?= h($n['created_at']) ?></div></div>
        <?php if($n['order_id']): ?><a class="btn btn-sm btn-outline-dark" href="<?= base_url('admin/order_view.php?id='.(int)$n['order_id']) ?>">Open</a><?php endif; ?>
    </div>
<?php endforeach; ?>
<?php if(!$notifications): ?><p class="text-muted m-0">No notifications yet.</p><?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>