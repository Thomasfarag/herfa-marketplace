<?php
$pageTitle = 'إدارة المستخدمين — حرفة';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/User.php';
requireLogin(); requireAdmin();

$userObj = new User();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete') {
    $userObj->delete((int)$_POST['user_id']);
    redirect(SITE_URL.'/admin/users.php', 'تم حذف المستخدم! 🗑️');
}

$users = $userObj->getAll();
$currentAdmin = 'users';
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
        <a href="orders.php" class="nav-item"><i class="fas fa-shopping-cart"></i> الطلبات</a>
        <a href="users.php" class="nav-item active"><i class="fas fa-users"></i> المستخدمين</a>
        <hr style="border-color:var(--border-color);margin:20px 0;">
        <a href="<?= SITE_URL ?>/index.php" class="nav-item"><i class="fas fa-globe"></i> الموقع</a>
        <a href="<?= SITE_URL ?>/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> خروج</a>
    </aside>
    <main class="admin-main">
        <div class="admin-header">
            <button class="admin-mobile-toggle"><i class="fas fa-bars"></i></button><h1>👥 إدارة المستخدمين</h1></div>
        <?php showFlash(); ?>
        <div class="table">
        <table class="data-table">
            <thead><tr><th>الاسم</th><th>الإيميل</th><th>الموبايل</th><th>النوع</th><th>تاريخ التسجيل</th><th>إجراءات</th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><strong><?= clean($u['name']) ?></strong></td>
                    <td style="color:var(--text-secondary);"><?= clean($u['email']) ?></td>
                    <td><?= clean($u['phone'] ?? '-') ?></td>
                    <td><span class="order-status <?= $u['role'] === 'admin' ? 'status-confirmed' : 'status-delivered' ?>"><?= $u['role'] === 'admin' ? 'أدمن' : 'عميل' ?></span></td>
                    <td style="color:var(--text-secondary);font-size:0.85rem;"><?= date('Y/m/d', strtotime($u['created_at'])) ?></td>
                    <td>
                        <?php if ($u['role'] !== 'admin'): ?>
                        <form method="POST" onsubmit="return confirm('متأكد تحذف المستخدم؟')"><input type="hidden" name="action" value="delete"><input type="hidden" name="user_id" value="<?= $u['id'] ?>"><button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                        <?php else: ?>
                        <span style="color:var(--text-secondary);font-size:0.8rem;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </main>
</div>
</body>
</html>
