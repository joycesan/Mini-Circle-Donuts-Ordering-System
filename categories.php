<?php
require_once __DIR__ . '/../includes/admin_header.php';
$edit=null;
if(isset($_GET['edit'])){ $stmt=$pdo->prepare('SELECT * FROM categories WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch(); }
$categories=$pdo->query('SELECT c.*, COUNT(p.id) product_count FROM categories c LEFT JOIN products p ON p.category_id=c.id GROUP BY c.id ORDER BY c.category_name ASC')->fetchAll();
?>
<h1 class="admin-title mb-4">Categories</h1>
<div class="row g-4">
<div class="col-lg-4">
<form class="soft-card p-4" method="post" action="<?= base_url('admin/category_save.php') ?>">
<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
<h5><?= $edit?'Edit':'Add' ?> Category</h5>
<input name="category_name" class="form-control mt-2" value="<?= h($edit['category_name']??'') ?>" placeholder="Tops" required>
<button class="btn btn-pink w-100 mt-3">Save Category</button>
</form>
</div>
<div class="col-lg-8"><div class="soft-card p-3"><table class="table"><thead><tr><th>Category</th><th>Products</th><th>Actions</th></tr></thead><tbody>
<?php foreach($categories as $c): ?><tr><td><?= h($c['category_name']) ?></td><td><?= (int)$c['product_count'] ?></td><td><a class="btn btn-sm btn-outline-dark" href="<?= base_url('admin/categories.php?edit='.(int)$c['id']) ?>">Edit</a> <a class="btn btn-sm btn-outline-danger confirm-delete" href="<?= base_url('admin/category_delete.php?id='.(int)$c['id']) ?>">Delete</a></td></tr><?php endforeach; ?>
</tbody></table></div></div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>