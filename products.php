<?php
require_once __DIR__ . '/../includes/admin_header.php';
$edit=null;
if(isset($_GET['edit'])){ $stmt=$pdo->prepare('SELECT * FROM products WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch(); }
$cats=$pdo->query('SELECT * FROM categories ORDER BY category_name ASC')->fetchAll();
$products=$pdo->query('SELECT p.*, c.category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC')->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="admin-title">Products</h1></div>
<?php if(isset($_GET['saved'])): ?><div class="alert alert-success">Product saved.</div><?php endif; ?>
<div class="row g-4">
<div class="col-lg-4">
<form class="soft-card p-4" method="post" action="<?= base_url('admin/product_save.php') ?>" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
<input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
<h5><?= $edit?'Edit':'Add' ?> Product</h5>
<label class="form-label mt-2">Category</label><select name="category_id" class="form-select" required><?php foreach($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= ($edit['category_id']??'')==$c['id']?'selected':'' ?>><?= h($c['category_name']) ?></option><?php endforeach; ?></select>
<label class="form-label mt-2">Product Name</label><input name="product_name" class="form-control" value="<?= h($edit['product_name'] ?? '') ?>" required>
<label class="form-label mt-2">Description</label><textarea name="description" class="form-control"><?= h($edit['description'] ?? '') ?></textarea>
<label class="form-label mt-2">Price</label><input type="number" step="0.01" name="price" class="form-control" value="<?= h($edit['price'] ?? '') ?>" required>
<label class="form-label mt-2">Stock</label><input type="number" name="stock" class="form-control" value="<?= h($edit['stock'] ?? '0') ?>" required>
<label class="form-label mt-2">Status</label><select name="status" class="form-select"><?php foreach(['Available','Sold Out','Hidden'] as $s): ?><option <?= ($edit['status']??'Available')===$s?'selected':'' ?>><?= h($s) ?></option><?php endforeach; ?></select>
<label class="form-label mt-2">Image</label><input type="file" name="image" class="form-control" accept="image/*">
<?php if(!empty($edit['image'])): ?><img class="admin-thumb mt-2" src="<?= h(upload_url($edit['image'])) ?>"><?php endif; ?>
<button class="btn btn-pink w-100 mt-3">Save Product</button>
<?php if($edit): ?><a href="<?= base_url('admin/products.php') ?>" class="btn btn-light w-100 mt-2">Cancel Edit</a><?php endif; ?>
</form>
</div>
<div class="col-lg-8">
<div class="soft-card p-3"><div class="table-responsive"><table class="table align-middle data-table">
<thead><tr><th>Image</th><th>Name</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($products as $p): ?><tr>
<td><img class="admin-thumb" src="<?= h(upload_url($p['image'])) ?>"></td><td><strong><?= h($p['product_name']) ?></strong><div class="small text-muted"><?= h($p['category_name']) ?></div></td><td><?= money($p['price']) ?></td><td><?= (int)$p['stock'] ?></td><td><?= h($p['status']) ?></td>
<td><a class="btn btn-sm btn-outline-dark" href="<?= base_url('admin/products.php?edit='.(int)$p['id']) ?>">Edit</a> <a class="btn btn-sm btn-outline-danger confirm-delete" href="<?= base_url('admin/product_delete.php?id='.(int)$p['id']) ?>">Delete</a></td>
</tr><?php endforeach; ?>
</tbody></table></div></div>
</div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>