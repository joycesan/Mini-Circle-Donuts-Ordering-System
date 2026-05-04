<?php
require_once __DIR__ . '/includes/header.php';
$message=''; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $code=trim($_POST['order_code']??'');
    $contact=trim($_POST['contact_number']??'');
    try {
        $stmt=$pdo->prepare('SELECT id FROM orders WHERE order_code=? AND contact_number=? LIMIT 1');
        $stmt->execute([$code,$contact]);
        $orderId=$stmt->fetchColumn();
        if(!$orderId) throw new RuntimeException('Order not found. Please check order code and contact number.');
        $proof=safe_upload($_FILES['proof_image']??[], 'assets/uploads/payments');
        if(!$proof) throw new RuntimeException('Please select proof image.');
        $pdo->prepare('UPDATE payments SET proof_image=?, status="Pending" WHERE order_id=? ORDER BY id DESC LIMIT 1')->execute([$proof,$orderId]);
        $pdo->prepare('UPDATE orders SET payment_status="Pending" WHERE id=? AND payment_status!="Paid"')->execute([$orderId]);
        create_notification($pdo,(int)$orderId,'Customer uploaded payment proof for order '.$code.'.');
        $message='Proof uploaded successfully. Please wait for admin verification.';
    } catch(Throwable $e) { $error=$e->getMessage(); }
}
?>
<section class="page-header"><div class="container"><h1>Upload Payment Proof</h1><p>For manual GCash payment.</p></div></section>
<div class="container py-4">
    <?php if($message): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
    <?php if($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
    <form class="soft-card p-4" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <label class="form-label">Order Code</label><input name="order_code" class="form-control mb-3" required>
        <label class="form-label">Contact Number</label><input name="contact_number" class="form-control mb-3" required>
        <label class="form-label">Proof of Payment Image</label><input type="file" name="proof_image" class="form-control mb-3" accept="image/*" required>
        <button class="btn btn-pink">Upload Proof</button>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>