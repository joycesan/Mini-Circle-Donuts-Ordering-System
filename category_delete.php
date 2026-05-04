<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pdo->prepare('DELETE FROM categories WHERE id=?')->execute([(int)($_GET['id']??0)]);
redirect(base_url('admin/categories.php?deleted=1'));
?>