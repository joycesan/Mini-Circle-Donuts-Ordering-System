<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/functions.php';
$siteSettings = get_settings($pdo);
$cartCount = array_sum($_SESSION['cart'] ?? []);
$customerTheme = clean_theme($siteSettings['customer_theme'] ?? 'pastel', ['donut','pastel','cafe','minimal','dark','nature'], 'pastel');
$customerBgImage = $siteSettings['customer_background_image'] ?? null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($siteSettings['business_name'] ?? APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    <?php if (!empty($customerBgImage)): ?>
    <style>:root{--customer-bg-image:url('<?= h(upload_url($customerBgImage)) ?>');}</style>
    <?php endif; ?>
</head>
<body class="customer-body theme-<?= h($customerTheme) ?> <?= !empty($customerBgImage) ? 'custom-bg' : '' ?>">
<nav class="navbar navbar-expand-lg sticky-top customer-nav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url('index.php') ?>">
            <span class="brand-badge"><i class="fa-solid fa-shirt"></i></span>
            <span><?= h($siteSettings['business_name'] ?? APP_NAME) ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('products.php') ?>">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('track_order.php') ?>">Track Order</a></li>
                <li class="nav-item"><a class="btn btn-pink position-relative" href="<?= base_url('cart.php') ?>"><i class="fa-solid fa-cart-shopping"></i> Cart <span class="badge text-bg-light"><?= (int)$cartCount ?></span></a></li>
                <li class="nav-item"><a class="nav-link small" href="<?= base_url('admin/login.php') ?>">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>
<main>
