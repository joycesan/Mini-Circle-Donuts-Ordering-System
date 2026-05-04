<?php
require_once __DIR__ . '/../includes/admin_header.php';
$settings=get_settings($pdo); $gcash=get_gcash_settings($pdo);
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $logo=null; $qr=null; $customerBg=null;
    try{
        $logo=safe_upload($_FILES['business_logo'] ?? [], 'assets/uploads/logo');
        $qr=safe_upload($_FILES['gcash_qr'] ?? [], 'assets/uploads/logo');
        $customerBg=safe_upload($_FILES['customer_background_image'] ?? [], 'assets/uploads/backgrounds');
    }catch(Throwable $e){ die(h($e->getMessage())); }

    $customerTheme = clean_theme($_POST['customer_theme'] ?? 'pastel', ['donut','pastel','cafe','minimal','dark','nature'], 'pastel');
    $adminTheme = clean_theme($_POST['admin_theme'] ?? 'warm', ['warm','minimal','dark'], 'warm');
    $removeCustomerBg = isset($_POST['remove_customer_background']);

    $pdo->prepare('UPDATE settings SET business_name=?, business_contact=?, business_address=?, delivery_fee=?, opening_hours=?, business_logo=COALESCE(?, business_logo), customer_theme=?, customer_background_image=CASE WHEN ?=1 THEN NULL ELSE COALESCE(?, customer_background_image) END, admin_theme=? WHERE id=1')
        ->execute([$_POST['business_name'],$_POST['business_contact'],$_POST['business_address'],$_POST['delivery_fee'],$_POST['opening_hours'],$logo,$customerTheme,$removeCustomerBg ? 1 : 0,$customerBg,$adminTheme]);
    $pdo->prepare('UPDATE gcash_settings SET gcash_name=?, gcash_number=?, gcash_qr=COALESCE(?, gcash_qr), payment_gateway=?, public_key=?, secret_key=?, webhook_secret=?, mode=? WHERE id=1')
        ->execute([$_POST['gcash_name'],$_POST['gcash_number'],$qr,$_POST['payment_gateway'],$_POST['public_key'],$_POST['secret_key'],$_POST['webhook_secret'],$_POST['mode']]);
    redirect(base_url('admin/settings.php?saved=1'));
}
?>
<h1 class="admin-title mb-4">Settings / Theme / GCash</h1>
<?php if(isset($_GET['saved'])): ?><div class="alert alert-success">Settings saved.</div><?php endif; ?>
<form class="soft-card p-4" method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
<div class="row g-4">
<div class="col-lg-6">
<h5>Business Info</h5>
<label class="form-label mt-2">Business Name</label><input name="business_name" class="form-control" value="<?= h($settings['business_name']) ?>">
<label class="form-label mt-2">Contact</label><input name="business_contact" class="form-control" value="<?= h($settings['business_contact']) ?>">
<label class="form-label mt-2">Address</label><textarea name="business_address" class="form-control"><?= h($settings['business_address']) ?></textarea>
<label class="form-label mt-2">Delivery Fee</label><input type="number" step="0.01" name="delivery_fee" class="form-control" value="<?= h($settings['delivery_fee']) ?>">
<label class="form-label mt-2">Opening Hours</label><input name="opening_hours" class="form-control" value="<?= h($settings['opening_hours']) ?>">
<label class="form-label mt-2">Logo</label><input type="file" name="business_logo" class="form-control" accept="image/*">

<div class="theme-box mt-4">
    <h5><i class="fa-solid fa-palette me-2 text-pink"></i>Theme / Background</h5>
    <p class="small text-muted mb-2">Pwede palitan ng owner ang customer website background para bumagay sa ukay, boutique, o ibang clothing business.</p>
    <label class="form-label mt-2">Customer Background Preset</label>
    <select name="customer_theme" class="form-select">
        <option value="donut" <?= ($settings['customer_theme']??'donut')==='donut'?'selected':'' ?>>Fashion Rose / Pink</option>
        <option value="pastel" <?= ($settings['customer_theme']??'')==='pastel'?'selected':'' ?>>Soft Pastel</option>
        <option value="cafe" <?= ($settings['customer_theme']??'')==='cafe'?'selected':'' ?>>Vintage Boutique / Brown</option>
        <option value="minimal" <?= ($settings['customer_theme']??'')==='minimal'?'selected':'' ?>>Clean Minimal</option>
        <option value="nature" <?= ($settings['customer_theme']??'')==='nature'?'selected':'' ?>>Fresh Clean / Green</option>
        <option value="dark" <?= ($settings['customer_theme']??'')==='dark'?'selected':'' ?>>Dark Elegant</option>
    </select>

    <label class="form-label mt-2">Upload Custom Customer Background</label>
    <input type="file" name="customer_background_image" class="form-control" accept="image/*">
    <small class="text-muted">Recommended size: 1920x1080 JPG/PNG/WEBP. This will override the preset background image.</small>
    <?php if(!empty($settings['customer_background_image'])): ?>
        <div class="mt-2">
            <img class="theme-preview" src="<?= h(upload_url($settings['customer_background_image'])) ?>" alt="Current background">
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="remove_customer_background" id="removeBg">
                <label class="form-check-label" for="removeBg">Remove current uploaded background</label>
            </div>
        </div>
    <?php endif; ?>

    <label class="form-label mt-3">Admin Panel Theme</label>
    <select name="admin_theme" class="form-select">
        <option value="warm" <?= ($settings['admin_theme']??'warm')==='warm'?'selected':'' ?>>Warm Boutique</option>
        <option value="minimal" <?= ($settings['admin_theme']??'')==='minimal'?'selected':'' ?>>Clean Minimal</option>
        <option value="dark" <?= ($settings['admin_theme']??'')==='dark'?'selected':'' ?>>Dark Admin</option>
    </select>
</div>
</div>
<div class="col-lg-6">
<h5>GCash / PayMongo</h5>
<label class="form-label mt-2">GCash Name</label><input name="gcash_name" class="form-control" value="<?= h($gcash['gcash_name']) ?>">
<label class="form-label mt-2">GCash Number</label><input name="gcash_number" class="form-control" value="<?= h($gcash['gcash_number']) ?>">
<label class="form-label mt-2">GCash QR</label><input type="file" name="gcash_qr" class="form-control" accept="image/*">
<?php if(!empty($gcash['gcash_qr'])): ?><img class="gcash-qr mt-2" src="<?= h(upload_url($gcash['gcash_qr'])) ?>"><?php endif; ?>
<label class="form-label mt-2">Gateway</label><select name="payment_gateway" class="form-select"><option value="paymongo">PayMongo</option><option value="manual">Manual Only</option></select>
<label class="form-label mt-2">Public Key</label><input name="public_key" class="form-control" value="<?= h(PAYMONGO_PUBLIC_KEY) ?>" placeholder="Store in .env for live site">
<label class="form-label mt-2">Secret Key</label><input name="secret_key" class="form-control" value="" placeholder="Use .env instead of saving here">
<label class="form-label mt-2">Webhook Secret</label><input name="webhook_secret" class="form-control" value="" placeholder="Use .env instead of saving here">
<label class="form-label mt-2">Mode</label><select name="mode" class="form-select"><option value="test" <?= ($gcash['mode']??'test')==='test'?'selected':'' ?>>test</option><option value="live" <?= ($gcash['mode']??'')==='live'?'selected':'' ?>>live</option></select>
<p class="small text-muted mt-2">For security, live API keys should be placed in the .env file, not shown in frontend JavaScript.</p>
</div>
</div>
<button class="btn btn-pink mt-4">Save Settings</button>
</form>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>