<?php
require_once __DIR__ . '/includes/functions.php';

$adminCount = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if ($adminCount > 0) {
    redirect(base_url('admin/login.php?setup=done'));
}

$settings = get_settings($pdo);
$gcash = get_gcash_settings($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $businessName = trim($_POST['business_name'] ?? '');
    $businessContact = trim($_POST['business_contact'] ?? '');
    $businessAddress = trim($_POST['business_address'] ?? '');
    $deliveryFee = (float)($_POST['delivery_fee'] ?? 0);
    $openingHours = trim($_POST['opening_hours'] ?? '');
    $customerTheme = clean_theme($_POST['customer_theme'] ?? 'pastel', ['donut','pastel','cafe','minimal','dark','nature'], 'pastel');
    $adminTheme = clean_theme($_POST['admin_theme'] ?? 'warm', ['warm','minimal','dark'], 'warm');

    $ownerName = trim($_POST['owner_name'] ?? '');
    $ownerEmail = trim($_POST['owner_email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $gcashName = trim($_POST['gcash_name'] ?? '');
    $gcashNumber = trim($_POST['gcash_number'] ?? '');

    if ($businessName === '' || $ownerName === '' || $ownerEmail === '' || $password === '') {
        $error = 'Please complete the required fields.';
    } elseif (!filter_var($ownerEmail, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid owner email.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $customerBg = safe_upload($_FILES['customer_background_image'] ?? [], 'assets/uploads/backgrounds');
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('INSERT INTO admins (name, email, password, photo, created_at) VALUES (?, ?, ?, NULL, NOW())');
            $stmt->execute([$ownerName, $ownerEmail, password_hash($password, PASSWORD_DEFAULT)]);
            $ownerAdminId = (int)$pdo->lastInsertId();

            $settingsId = $pdo->query('SELECT id FROM settings ORDER BY id ASC LIMIT 1')->fetchColumn();
            if ($settingsId) {
                $stmt = $pdo->prepare('UPDATE settings SET business_name=?, business_contact=?, business_address=?, delivery_fee=?, opening_hours=?, customer_theme=?, customer_background_image=COALESCE(?, customer_background_image), admin_theme=? WHERE id=?');
                $stmt->execute([$businessName, $businessContact, $businessAddress, $deliveryFee, $openingHours, $customerTheme, $customerBg, $adminTheme, $settingsId]);
            } else {
                $stmt = $pdo->prepare('INSERT INTO settings (business_name, business_contact, business_address, delivery_fee, opening_hours, customer_theme, customer_background_image, admin_theme) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$businessName, $businessContact, $businessAddress, $deliveryFee, $openingHours, $customerTheme, $customerBg, $adminTheme]);
            }

            $gcashId = $pdo->query('SELECT id FROM gcash_settings ORDER BY id ASC LIMIT 1')->fetchColumn();
            if ($gcashId) {
                $stmt = $pdo->prepare('UPDATE gcash_settings SET gcash_name=?, gcash_number=? WHERE id=?');
                $stmt->execute([$gcashName, $gcashNumber, $gcashId]);
            } else {
                $stmt = $pdo->prepare('INSERT INTO gcash_settings (gcash_name, gcash_number, payment_gateway, mode) VALUES (?, ?, "paymongo", "test")');
                $stmt->execute([$gcashName, $gcashNumber]);
            }

            $pdo->commit();
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $ownerAdminId;
            $_SESSION['admin_name'] = $ownerName;
            redirect(base_url('admin/dashboard.php?owner_setup=success'));
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Setup failed. Please try again.';
            if (APP_ENV === 'local') $error .= ' ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Owner Setup - <?= h(APP_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="login-body">
<div class="container py-5">
    <div class="setup-card mx-auto">
        <div class="text-center mb-4">
            <div class="brand-badge mx-auto mb-2"><i class="fa-solid fa-user-shield"></i></div>
            <h2 class="fw-bold mb-1">Owner Setup</h2>
            <p class="text-muted mb-0">Create the first admin account and set the fashion store details for the real business owner.</p>
        </div>

        <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

        <form method="post" enctype="multipart/form-data" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <h5 class="mb-3"><i class="fa-solid fa-store me-2 text-pink"></i>Business Details</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Business Name <span class="text-danger">*</span></label>
                    <input type="text" name="business_name" class="form-control" value="<?= h($_POST['business_name'] ?? $settings['business_name']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Business Contact</label>
                    <input type="text" name="business_contact" class="form-control" value="<?= h($_POST['business_contact'] ?? $settings['business_contact']) ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Business Address</label>
                    <input type="text" name="business_address" class="form-control" value="<?= h($_POST['business_address'] ?? $settings['business_address']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Delivery Fee</label>
                    <input type="number" step="0.01" min="0" name="delivery_fee" class="form-control" value="<?= h($_POST['delivery_fee'] ?? $settings['delivery_fee']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Opening Hours</label>
                    <input type="text" name="opening_hours" class="form-control" value="<?= h($_POST['opening_hours'] ?? $settings['opening_hours']) ?>" placeholder="Example: 9:00 AM - 6:00 PM">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Customer Website Background</label>
                    <select name="customer_theme" class="form-select">
                        <option value="donut" <?= ($_POST['customer_theme'] ?? $settings['customer_theme'] ?? 'donut')==='donut'?'selected':'' ?>>Fashion Rose / Pink</option>
                        <option value="pastel" <?= ($_POST['customer_theme'] ?? $settings['customer_theme'] ?? '')==='pastel'?'selected':'' ?>>Soft Pastel</option>
                        <option value="cafe" <?= ($_POST['customer_theme'] ?? $settings['customer_theme'] ?? '')==='cafe'?'selected':'' ?>>Vintage Boutique / Brown</option>
                        <option value="minimal" <?= ($_POST['customer_theme'] ?? $settings['customer_theme'] ?? '')==='minimal'?'selected':'' ?>>Clean Minimal</option>
                        <option value="nature" <?= ($_POST['customer_theme'] ?? $settings['customer_theme'] ?? '')==='nature'?'selected':'' ?>>Fresh Clean / Green</option>
                        <option value="dark" <?= ($_POST['customer_theme'] ?? $settings['customer_theme'] ?? '')==='dark'?'selected':'' ?>>Dark Elegant</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Upload Own Background Optional</label>
                    <input type="file" name="customer_background_image" class="form-control" accept="image/*">
                    <small class="text-muted">Use this kung gusto mo ng mas fashion-style background for your online clothing shop.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Admin Panel Theme</label>
                    <select name="admin_theme" class="form-select">
                        <option value="warm" <?= ($_POST['admin_theme'] ?? $settings['admin_theme'] ?? 'warm')==='warm'?'selected':'' ?>>Warm Boutique</option>
                        <option value="minimal" <?= ($_POST['admin_theme'] ?? $settings['admin_theme'] ?? '')==='minimal'?'selected':'' ?>>Clean Minimal</option>
                        <option value="dark" <?= ($_POST['admin_theme'] ?? $settings['admin_theme'] ?? '')==='dark'?'selected':'' ?>>Dark Admin</option>
                    </select>
                </div>
            </div>

            <h5 class="mb-3"><i class="fa-solid fa-crown me-2 text-pink"></i>Owner Admin Account</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Owner Name <span class="text-danger">*</span></label>
                    <input type="text" name="owner_name" class="form-control" value="<?= h($_POST['owner_name'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Owner Email <span class="text-danger">*</span></label>
                    <input type="email" name="owner_email" class="form-control" value="<?= h($_POST['owner_email'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" minlength="8" required>
                    <small class="text-muted">Minimum 8 characters.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                    <input type="password" name="confirm_password" class="form-control" minlength="8" required>
                </div>
            </div>

            <h5 class="mb-3"><i class="fa-solid fa-wallet me-2 text-pink"></i>GCash Details</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">GCash Account Name</label>
                    <input type="text" name="gcash_name" class="form-control" value="<?= h($_POST['gcash_name'] ?? $gcash['gcash_name']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">GCash Number</label>
                    <input type="text" name="gcash_number" class="form-control" value="<?= h($_POST['gcash_number'] ?? $gcash['gcash_number']) ?>">
                </div>
            </div>

            <div class="alert alert-warning small">
                <b>Important:</b> After creating the owner admin, this setup page will automatically close because the system will already have an admin account.
            </div>

            <button class="btn btn-pink btn-lg w-100"><i class="fa-solid fa-check me-2"></i>Create Owner Admin</button>
        </form>
    </div>
</div>
</body>
</html>
