<?php
$pageTitle = 'لوحة التحكم — حرفة';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/Product.php';
require_once __DIR__ . '/../classes/Category.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Order.php';

requireLogin();
requireAdmin();

$productObj = new Product();
$categoryObj = new Category();
$userObj = new User();
$orderObj = new Order();

$totalProducts = $productObj->count();
$totalCategories = $categoryObj->count();
$totalUsers = $userObj->count();
$totalOrders = $orderObj->count();
$totalRevenue = $orderObj->totalRevenue();
$recentOrders = $orderObj->getRecent(5);
$currentAdmin = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">

</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="brand">🤲 حرفة</div>
        <a href="index.php" class="nav-item <?= $currentAdmin === 'index' ? 'active' : '' ?>"><i class="fas fa-home"></i> الرئيسية</a>
        <a href="products.php" class="nav-item <?= $currentAdmin === 'products' ? 'active' : '' ?>"><i class="fas fa-box"></i> المنتجات</a>
        <a href="categories.php" class="nav-item <?= $currentAdmin === 'categories' ? 'active' : '' ?>"><i class="fas fa-tags"></i> الأقسام</a>
        <a href="orders.php" class="nav-item <?= $currentAdmin === 'orders' ? 'active' : '' ?>"><i class="fas fa-shopping-cart"></i> الطلبات</a>
        <a href="users.php" class="nav-item <?= $currentAdmin === 'users' ? 'active' : '' ?>"><i class="fas fa-users"></i> المستخدمين</a>
        <hr style="border-color:var(--border-color);margin:20px 0;">
        <a href="<?= SITE_URL ?>/index.php" class="nav-item"><i class="fas fa-globe"></i> الموقع</a>
        <a href="<?= SITE_URL ?>/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> خروج</a>
    </aside>
    <main class="admin-main">
        <div class="admin-header">
            <button class="admin-mobile-toggle"><i class="fas fa-bars"></i></button>
            <h1>👋 أهلاً يا <?= clean($_SESSION['user_name']) ?></h1>
        </div>

        <div class="admin-cards">
            <div class="admin-card"><div class="card-icon" style="color:var(--accent-gold);">📦</div><div class="card-body"><div class="card-value"><?= $totalProducts ?></div><div class="card-label">إجمالي المنتجات</div></div></div>
            <div class="admin-card"><div class="card-icon" style="color:var(--accent-purple);">🛒</div><div class="card-body"><div class="card-value"><?= $totalOrders ?></div><div class="card-label">إجمالي الطلبات</div></div></div>
            <div class="admin-card"><div class="card-icon" style="color:var(--accent-coral);">👥</div><div class="card-body"><div class="card-value"><?= $totalUsers ?></div><div class="card-label">إجمالي العملاء</div></div></div>
            <div class="admin-card"><div class="card-icon" style="color:#10b981;">💰</div><div class="card-body"><div class="card-value"><?= number_format($totalRevenue) ?></div><div class="card-label">إجمالي المبيعات (ج.م)</div></div></div>
        </div>

        <h3 style="margin-bottom:15px;">🕐 آخر الطلبات</h3>
        <?php if (empty($recentOrders)): ?>
            <p style="color:var(--text-secondary);">مفيش طلبات لسه</p>
        <?php else: ?>
        <div class="table">
        <table class="data-table">
            <thead><tr><th>#</th><th>العميل</th><th>المبلغ</th><th>الحالة</th><th>التاريخ</th></tr></thead>
            <tbody>
                <?php foreach ($recentOrders as $o): ?>
                <tr>
                    <td>#<?= $o['id'] ?></td>
                    <td><?= clean($o['user_name']) ?></td>
                    <td style="font-weight:700;color:var(--accent-gold);"><?= formatPrice($o['total_amount']) ?></td>
                    <td><span class="order-status status-<?= $o['status'] ?>"><?= orderStatus($o['status']) ?></span></td>
                    <td style="color:var(--text-secondary);"><?= date('m/d h:i A', strtotime($o['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>