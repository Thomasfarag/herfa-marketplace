<?php
$pageTitle = 'إدارة الأقسام — حرفة';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/Category.php';
requireLogin(); requireAdmin();

$categoryObj = new Category();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $categoryObj->create(clean($_POST['name']), clean($_POST['description']), clean($_POST['icon']));
        redirect(SITE_URL.'/admin/categories.php', 'تم إضافة القسم! ✅');
    } elseif ($action === 'update') {
        $categoryObj->update((int)$_POST['cat_id'], clean($_POST['name']), clean($_POST['description']), clean($_POST['icon']));
        redirect(SITE_URL.'/admin/categories.php', 'تم التعديل! ✅');
    } elseif ($action === 'delete') {
        $categoryObj->delete((int)$_POST['cat_id']);
        redirect(SITE_URL.'/admin/categories.php', 'تم الحذف! 🗑️');
    }
}

$categories = $categoryObj->getAll();
$currentAdmin = 'categories';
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
        <a href="categories.php" class="nav-item active"><i class="fas fa-tags"></i> الأقسام</a>
        <a href="orders.php" class="nav-item"><i class="fas fa-shopping-cart"></i> الطلبات</a>
        <a href="users.php" class="nav-item"><i class="fas fa-users"></i> المستخدمين</a>
        <hr style="border-color:var(--border-color);margin:20px 0;">
        <a href="<?= SITE_URL ?>/index.php" class="nav-item"><i class="fas fa-globe"></i> الموقع</a>
        <a href="<?= SITE_URL ?>/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> خروج</a>
    </aside>
    <main class="admin-main">
        <div class="admin-header">
            <button class="admin-mobile-toggle"><i class="fas fa-bars"></i></button>
            <h1>🏷️ إدارة الأقسام</h1>
            <button onclick="openModal('addCatModal')" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة قسم</button>
        </div>
        <?php showFlash(); ?>
        <div class="table">
        <table class="data-table">
            <thead><tr><th>الأيقونة</th><th>الاسم</th><th>الوصف</th><th>المنتجات</th><th>إجراءات</th></tr></thead>
            <tbody>
                <?php foreach ($categories as $c): ?>
                <tr>
                    <td><i class="fas <?= clean($c['icon']) ?>" style="font-size:1.3rem;color:var(--accent-gold);"></i></td>
                    <td><strong><?= clean($c['name']) ?></strong></td>
                    <td style="color:var(--text-secondary);max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= clean($c['description'] ?? '') ?></td>
                    <td><?= $c['product_count'] ?></td>
                    <td style="display:flex;gap:5px;">
                        <button onclick='editCat(<?= json_encode($c) ?>)' class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('متأكد تحذف القسم؟ كل المنتجات اللي فيه هتتحذف!')"><input type="hidden" name="action" value="delete"><input type="hidden" name="cat_id" value="<?= $c['id'] ?>"><button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <div class="modal-overlay" id="addCatModal">
            <div class="modal">
                <h3>➕ قسم جديد</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="create">
                    <div class="form-group"><label>الاسم</label><input type="text" name="name" required></div>
                    <div class="form-group"><label>الوصف</label><textarea name="description"></textarea></div>
                    <div class="form-group"><label>أيقونة FontAwesome</label><input type="text" name="icon" placeholder="مثلاً: fa-palette" value="fa-star"></div>
                    <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary">حفظ</button><button type="button" onclick="closeModal('addCatModal')" class="btn btn-secondary">إلغاء</button></div>
                </form>
            </div>
        </div>
        <div class="modal-overlay" id="editCatModal">
            <div class="modal">
                <h3>✏️ تعديل القسم</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="cat_id" id="ec_id">
                    <div class="form-group"><label>الاسم</label><input type="text" name="name" id="ec_name" required></div>
                    <div class="form-group"><label>الوصف</label><textarea name="description" id="ec_desc"></textarea></div>
                    <div class="form-group"><label>أيقونة</label><input type="text" name="icon" id="ec_icon"></div>
                    <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary">حفظ</button><button type="button" onclick="closeModal('editCatModal')" class="btn btn-secondary">إلغاء</button></div>
                </form>
            </div>
        </div>
    </main>
</div>
<script>
function editCat(c){document.getElementById('ec_id').value=c.id;document.getElementById('ec_name').value=c.name;document.getElementById('ec_desc').value=c.description||'';document.getElementById('ec_icon').value=c.icon||'';openModal('editCatModal');}
function openModal(id){document.getElementById(id).classList.add('active');}
function closeModal(id){document.getElementById(id).classList.remove('active');}
</script>
</body>
</html>
