<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin(); verify_csrf();
$id=(int)($_POST['id']??0);
if($id){ $pdo->prepare('UPDATE categories SET category_name=? WHERE id=?')->execute([$_POST['category_name'],$id]); }
else { $pdo->prepare('INSERT INTO categories(category_name, created_at) VALUES(?,NOW())')->execute([$_POST['category_name']]); }
redirect(base_url('admin/categories.php?saved=1'));
?>