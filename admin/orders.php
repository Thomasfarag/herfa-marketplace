<?php
$pageTitle = 'إدارة الطلبات — حرفة';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/Order.php';
requireLogin(); requireAdmin();

$orderObj = new Order();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $orderObj->updateStatus((int)$_POST['order_id'], clean($_POST['status']));
    redirect(SITE_URL.'/admin/orders.php', 'تم تحديث حالة الطلب! ✅');
}

$orders = $orderObj->getAll();
$currentAdmin = 'orders';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="brand">🤲 حرفة</div>
        <a href="index.php" class="nav-item"><i class="fas fa-home"></i> الرئيسية</a>
        <a href="products.php" class="nav-item"><i class="fas fa-box"></i> المنتجات</a>
        <a href="categories.php" class="nav-item"><i class="fas fa-tags"></i> الأقسام</a>
        <a href="orders.php" class="nav-item active"><i class="fas fa-shopping-cart"></i> الطلبات</a>
        <a href="users.php" class="nav-item"><i class="fas fa-users"></i> المستخدمين</a>
        <hr style="border-color:var(--border-color);margin:20px 0;">
        <a href="<?= SITE_URL ?>/index.php" class="nav-item"><i class="fas fa-globe"></i> الموقع</a>
        <a href="<?= SITE_URL ?>/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> خروج</a>
    </aside>
    <main class="admin-main">
        <div class="admin-header">
            <button class="admin-mobile-toggle"><i class="fas fa-bars"></i></button><h1>🛒 إدارة الطلبات</h1></div>
        <?php showFlash(); ?>
        <?php if (empty($orders)): ?>
            <div class="empty-state"><i class="fas fa-box-open"></i><h3>مفيش طلبات لسه</h3></div>
        <?php else: ?>
        <div class="table">
        <table class="data-table">
            <thead><tr><th>#</th><th>العميل</th><th>المبلغ</th><th>العنوان</th><th>الدفع</th><th>الحالة</th><th>التاريخ</th><th>تغيير الحالة</th></tr></thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= $o['id'] ?></td>
                    <td><strong><?= clean($o['user_name']) ?></strong></td>
                    <td style="color:var(--accent-gold);font-weight:700;"><?= formatPrice($o['total_amount']) ?></td>
                    <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--text-secondary);"><?= clean($o['shipping_address']) ?></td>
                    <td><?= $o['payment_method'] === 'cash_on_delivery' ? '💵 كاش' : '📱 محفظة' ?></td>
                    <td><span class="order-status status-<?= $o['status'] ?>"><?= orderStatus($o['status']) ?></span></td>
                    <td style="color:var(--text-secondary);font-size:0.85rem;"><?= date('m/d h:i A', strtotime($o['created_at'])) ?></td>
                    <td>
                        <form method="POST" style="display:flex;gap:5px;">
                            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                            <select name="status" style="padding:6px 10px;background:var(--bg-glass);border:1px solid var(--border-color);border-radius:8px;color:var(--text-primary);font-family:'Cairo';font-size:0.8rem;">
                                <?php foreach(['pending','confirmed','shipped','delivered','cancelled'] as $s): ?>
                                <option value="<?=$s?>" <?=$o['status']===$s?'selected':''?>><?=orderStatus($s)?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-primary btn-sm"><i class="fas fa-check"></i></button>
                        </form>
                    </td>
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
