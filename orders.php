<?php
require_once __DIR__ . '/../includes/admin_header.php';
$where=[]; $params=[];
if (!empty($_GET['q'])) { $where[]='(order_code LIKE ? OR customer_name LIKE ? OR contact_number LIKE ?)'; $q='%'.$_GET['q'].'%'; $params=[$q,$q,$q]; }
if (!empty($_GET['order_status'])) { $where[]='order_status=?'; $params[]=$_GET['order_status']; }
if (!empty($_GET['payment_status'])) { $where[]='payment_status=?'; $params[]=$_GET['payment_status']; }
if (!empty($_GET['date'])) { $where[]='DATE(created_at)=?'; $params[]=$_GET['date']; }
$sql='SELECT * FROM orders'.($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY created_at DESC';
$stmt=$pdo->prepare($sql); $stmt->execute($params); $orders=$stmt->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="admin-title">Orders</h1>
    <a href="<?= base_url('admin/export_orders_csv.php?'.http_build_query($_GET)) ?>" class="btn btn-outline-success"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
</div>
<form class="soft-card p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-4"><input class="form-control" name="q" value="<?= h($_GET['q'] ?? '') ?>" placeholder="Search code, name, contact"></div>
        <div class="col-md-2"><input type="date" class="form-control" name="date" value="<?= h($_GET['date'] ?? '') ?>"></div>
        <div class="col-md-2"><select class="form-select" name="order_status"><option value="">Order Status</option><?php foreach(['Pending','Confirmed','Preparing','Out for Delivery','Ready for Pick-up','Completed','Cancelled'] as $s): ?><option <?= ($_GET['order_status'] ?? '')===$s?'selected':'' ?>><?= h($s) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2"><select class="form-select" name="payment_status"><option value="">Payment Status</option><?php foreach(['Unpaid','Pending','Paid','Failed','Refunded'] as $s): ?><option <?= ($_GET['payment_status'] ?? '')===$s?'selected':'' ?>><?= h($s) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2"><button class="btn btn-pink w-100">Filter</button></div>
    </div>
</form>
<div class="soft-card p-3">
<div class="table-responsive">
<table class="table align-middle data-table">
<thead><tr><th>Code</th><th>Customer</th><th>Total</th><th>Payment</th><th>Order</th><th>Date</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach($orders as $o): ?>
<tr>
<td><strong><?= h($o['order_code']) ?></strong></td>
<td><?= h($o['customer_name']) ?><div class="small text-muted"><?= h($o['contact_number']) ?></div></td>
<td><?= money($o['total_amount']) ?></td>
<td><span class="badge text-bg-success"><?= h($o['payment_status']) ?></span></td>
<td><span class="badge text-bg-primary"><?= h($o['order_status']) ?></span></td>
<td><?= h($o['created_at']) ?></td>
<td><a class="btn btn-sm btn-outline-dark" href="<?= base_url('admin/order_view.php?id='.(int)$o['id']) ?>">View</a> <a class="btn btn-sm btn-outline-secondary" target="_blank" href="<?= base_url('admin/print_order.php?id='.(int)$o['id']) ?>">Print</a></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>