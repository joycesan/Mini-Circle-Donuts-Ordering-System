<?php
require_once __DIR__ . '/includes/functions.php';
verify_csrf();
if (isset($_POST['remove'])) {
    unset($_SESSION['cart'][(int)$_POST['remove']]);
    redirect(base_url('cart.php'));
}
foreach (($_POST['qty'] ?? []) as $id => $qty) {
    $id = (int)$id;
    $qty = max(1, (int)$qty);
    $stmt = $pdo->prepare('SELECT stock FROM products WHERE id=?');
    $stmt->execute([$id]);
    $stock = (int)$stmt->fetchColumn();
    if ($stock <= 0) unset($_SESSION['cart'][$id]);
    else $_SESSION['cart'][$id] = min($qty, $stock);
}
redirect(base_url('cart.php?updated=1'));
?>