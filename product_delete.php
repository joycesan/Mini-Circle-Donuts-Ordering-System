<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$id=(int)($_GET['id']??0);
$pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
redirect(base_url('admin/products.php?deleted=1'));
?>