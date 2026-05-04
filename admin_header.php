<?php
require_once __DIR__ . '/functions.php';
require_admin();
$adminName = $_SESSION['admin_name'] ?? 'Admin';
$siteSettings = get_settings($pdo);
$adminTheme = clean_theme($siteSettings['admin_theme'] ?? 'warm', ['warm','minimal','dark'], 'warm');
$unreadNotifications = (int)$pdo->query('SELECT COUNT(*) FROM notifications WHERE status = "unread"')->fetchColumn();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - <?= h($siteSettings['business_name'] ?? APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="admin-body admin-theme-<?= h($adminTheme) ?>">
<div class="admin-layout">
    <?php include __DIR__ . '/admin_sidebar.php'; ?>
    <div class="admin-main">
        <header class="admin-topbar">
            <button class="btn btn-light d-lg-none" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
            <div>
                <div class="small text-muted">Welcome back</div>
                <strong><?= h($adminName) ?></strong>
            </div>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="<?= base_url('admin/notifications.php') ?>" class="notification-bell">
                    <i class="fa-solid fa-bell"></i>
                    <span id="notifBadge" class="badge rounded-pill text-bg-danger"><?= $unreadNotifications ?></span>
                </a>
                <a href="<?= base_url('admin/logout.php') ?>" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            </div>
        </header>
        <section class="admin-content">
