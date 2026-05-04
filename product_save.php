<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
verify_csrf();
$id=(int)($_POST['id']??0);
$image=null;
try { $image=safe_upload($_FILES['image'] ?? [], 'assets/uploads/products'); } catch(Throwable $e){ die(h($e->getMessage())); }
if($id){
    if($image){
        $stmt=$pdo->prepare('UPDATE products SET category_id=?, product_name=?, description=?, price=?, stock=?, status=?, image=? WHERE id=?');
        $stmt->execute([$_POST['category_id'],$_POST['product_name'],$_POST['description'],$_POST['price'],$_POST['stock'],$_POST['status'],$image,$id]);
    } else {
        $stmt=$pdo->prepare('UPDATE products SET category_id=?, product_name=?, description=?, price=?, stock=?, status=? WHERE id=?');
        $stmt->execute([$_POST['category_id'],$_POST['product_name'],$_POST['description'],$_POST['price'],$_POST['stock'],$_POST['status'],$id]);
    }
} else {
    $stmt=$pdo->prepare('INSERT INTO products(category_id, product_name, description, price, stock, image, status, created_at) VALUES(?,?,?,?,?,?,?,NOW())');
    $stmt->execute([$_POST['category_id'],$_POST['product_name'],$_POST['description'],$_POST['price'],$_POST['stock'],$image,$_POST['status']]);
}
redirect(base_url('admin/products.php?saved=1'));
?>