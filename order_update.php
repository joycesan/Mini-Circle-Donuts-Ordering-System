<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
if(isset($_GET['delete'])) {
    $id=(int)$_GET['delete'];
    $pdo->prepare('DELETE FROM orders WHERE id=?')->execute([$id]);
    redirect(base_url('admin/orders.php?deleted=1'));
}
verify_csrf();
$id=(int)($_POST['id']??0);
$orderStatus=$_POST['order_status']??'Pending';
$paymentStatus=$_POST['payment_status']??'Unpaid';
$pdo->prepare('UPDATE orders SET order_status=?, payment_status=? WHERE id=?')->execute([$orderStatus,$paymentStatus,$id]);
$pdo->prepare('UPDATE payments SET status=? WHERE order_id=? ORDER BY id DESC LIMIT 1')->execute([$paymentStatus,$id]);
create_notification($pdo,$id,'Order status updated.');
redirect(base_url('admin/order_view.php?id='.$id.'&saved=1'));
?>