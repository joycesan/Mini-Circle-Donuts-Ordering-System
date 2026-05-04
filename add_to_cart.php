<?php
require_once __DIR__ . '/includes/functions.php';
verify_csrf();
$productId = (int)($_POST['product_id'] ?? 0);
$qty = max(1, (int)($_POST['quantity'] ?? 1));
$action = $_POST['action'] ?? 'cart';

$stmt = $pdo->prepare('SELECT id, stock FROM products WHERE id=? AND status="Available" LIMIT 1');
$stmt->execute([$productId]);
$product = $stmt->fetch();
if (!$product) redirect(base_url('products.php?error=unavailable'));

$qty = min($qty, (int)$product['stock']);
$_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $qty;
$_SESSION['cart'][$productId] = min($_SESSION['cart'][$productId], (int)$product['stock']);

redirect($action === 'order_now' ? base_url('checkout.php') : base_url('cart.php?added=1'));
?>