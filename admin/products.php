<?php
$pageTitle = 'إدارة المنتجات — حرفة';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/Product.php';
require_once __DIR__ . '/../classes/Category.php';
requireLogin(); requireAdmin();

$productObj = new Product();
$categoryObj = new Category();
$categories = $categoryObj->getAll();

// معالجة الإضافة والتعديل والحذف
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create' || $action === 'update') {
        $data = [
            'category_id' => (int)$_POST['category_id'],
            'name' => clean($_POST['name']),
            'description' => clean($_POST['description']),
            'price' => (float)$_POST['price'],
            'old_price' => (float)($_POST['old_price'] ?? 0),
            'stock' => (int)$_POST['stock'],
            'artist_name' => clean($_POST['artist_name']),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'status' => $_POST['status'] ?? 'active',
        ];
        
        if (!empty($_FILES['image']['name'])) {
            $upload = uploadImage($_FILES['image']);
            if ($upload['success']) $data['image'] = $upload['filename'];
            else { redirect(SITE_URL.'/admin/products.php', $upload['message'], 'error'); }
        }
        
        if ($action === 'create') {
            $result = $productObj->create($data);
            redirect(SITE_URL.'/admin/products.php', $result['success'] ? 'تم إضافة المنتج! ✅' : $result['message'], $result['success'] ? 'success' : 'error');
        } else {
            $result = $productObj->update((int)$_POST['product_id'], $data);
            redirect(SITE_URL.'/admin/products.php', $result['success'] ? 'تم التعديل! ✅' : $result['message'], $result['success'] ? 'success' : 'error');
        }
    } elseif ($action === 'delete') {
        $productObj->delete((int)$_POST['product_id']);
        redirect(SITE_URL.'/admin/products.php', 'تم حذف المنتج! 🗑️');
    }
}

$products = $productObj->getAllAdmin();
$currentAdmin = 'products';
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
        <a href="products.php" class="nav-item active"><i class="fas fa-box"></i> المنتجات</a>
        <a href="categories.php" class="nav-item"><i class="fas fa-tags"></i> الأقسام</a>
        <a href="orders.php" class="nav-item"><i class="fas fa-shopping-cart"></i> الطلبات</a>
        <a href="users.php" class="nav-item"><i class="fas fa-users"></i> المستخدمين</a>
        <hr style="border-color:var(--border-color);margin:20px 0;">
        <a href="<?= SITE_URL ?>/index.php" class="nav-item"><i class="fas fa-globe"></i> الموقع</a>
        <a href="<?= SITE_URL ?>/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> خروج</a>
    </aside>
    <main class="admin-main">
        <div class="admin-header">
            <button class="admin-mobile-toggle"><i class="fas fa-bars"></i></button>
            <h1>📦 إدارة المنتجات</h1>
            <button onclick="openModal('addModal')" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة منتج</button>
        </div>
        <?php showFlash(); ?>

        <div class="table">
        <table class="data-table">
            <thead><tr><th>الصورة</th><th>المنتج</th><th>القسم</th><th>السعر</th><th>المخزون</th><th>الحالة</th><th>إجراءات</th></tr></thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td>
                        <?php if ($p['image']): ?>
                            <img src="<?= SITE_URL ?>/uploads/products/<?= clean($p['image']) ?>" style="width:45px;height:45px;border-radius:8px;object-fit:cover;">
                        <?php else: ?>
                            <div style="width:45px;height:45px;border-radius:8px;background:var(--bg-glass);display:flex;align-items:center;justify-content:center;"><i class="fas fa-image" style="color:var(--text-secondary);"></i></div>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= clean($p['name']) ?></strong><br><small style="color:var(--text-secondary);"><?= clean($p['artist_name']) ?></small></td>
                    <td><?= clean($p['category_name']) ?></td>
                    <td style="color:var(--accent-gold);font-weight:700;"><?= formatPrice($p['price']) ?></td>
                    <td><?= $p['stock'] ?></td>
                    <td><span class="order-status <?= $p['status'] === 'active' ? 'status-delivered' : 'status-cancelled' ?>"><?= $p['status'] === 'active' ? 'نشط' : 'مخفي' ?></span></td>
                    <td style="display:flex;gap:5px;">
                        <button onclick='editProduct(<?= json_encode($p) ?>)' class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('متأكد تحذف؟')"><input type="hidden" name="action" value="delete"><input type="hidden" name="product_id" value="<?= $p['id'] ?>"><button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <!-- Modal إضافة -->
        <div class="modal-overlay" id="addModal">
            <div class="modal">
                <h3>➕ إضافة منتج جديد</h3>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="create">
                    <div class="form-group"><label>اسم المنتج</label><input type="text" name="name" required></div>
                    <div class="form-group"><label>القسم</label><select name="category_id" required><?php foreach($categories as $c): ?><option value="<?=$c['id']?>"><?=clean($c['name'])?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label>الوصف</label><textarea name="description"></textarea></div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                        <div class="form-group"><label>السعر</label><input type="number" step="0.01" name="price" required></div>
                        <div class="form-group"><label>السعر القديم</label><input type="number" step="0.01" name="old_price"></div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                        <div class="form-group"><label>المخزون</label><input type="number" name="stock" value="1"></div>
                        <div class="form-group"><label>اسم الفنان</label><input type="text" name="artist_name"></div>
                    </div>
                    <div class="form-group"><label>صورة المنتج</label><input type="file" name="image" accept="image/*"></div>
                    <div class="form-group"><label>الحالة</label><select name="status"><option value="active">نشط</option><option value="inactive">مخفي</option></select></div>
                    <div class="form-group"><label><input type="checkbox" name="is_featured"> منتج مميز ⭐</label></div>
                    <div style="display:flex;gap:10px;">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                        <button type="button" onclick="closeModal('addModal')" class="btn btn-secondary">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal تعديل -->
        <div class="modal-overlay" id="editModal">
            <div class="modal">
                <h3>✏️ تعديل المنتج</h3>
                <form method="POST" enctype="multipart/form-data" id="editForm">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="product_id" id="edit_id">
                    <div class="form-group"><label>اسم المنتج</label><input type="text" name="name" id="edit_name" required></div>
                    <div class="form-group"><label>القسم</label><select name="category_id" id="edit_category"><?php foreach($categories as $c): ?><option value="<?=$c['id']?>"><?=clean($c['name'])?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label>الوصف</label><textarea name="description" id="edit_description"></textarea></div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                        <div class="form-group"><label>السعر</label><input type="number" step="0.01" name="price" id="edit_price" required></div>
                        <div class="form-group"><label>السعر القديم</label><input type="number" step="0.01" name="old_price" id="edit_old_price"></div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                        <div class="form-group"><label>المخزون</label><input type="number" name="stock" id="edit_stock"></div>
                        <div class="form-group"><label>اسم الفنان</label><input type="text" name="artist_name" id="edit_artist"></div>
                    </div>
                    <div class="form-group"><label>صورة جديدة (اختياري)</label><input type="file" name="image" accept="image/*"></div>
                    <div class="form-group"><label>الحالة</label><select name="status" id="edit_status"><option value="active">نشط</option><option value="inactive">مخفي</option></select></div>
                    <div class="form-group"><label><input type="checkbox" name="is_featured" id="edit_featured"> منتج مميز ⭐</label></div>
                    <div style="display:flex;gap:10px;">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                        <button type="button" onclick="closeModal('editModal')" class="btn btn-secondary">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
<script>
function editProduct(p) {
    document.getElementById('edit_id').value = p.id;
    document.getElementById('edit_name').value = p.name;
    document.getElementById('edit_category').value = p.category_id;
    document.getElementById('edit_description').value = p.description || '';
    document.getElementById('edit_price').value = p.price;
    document.getElementById('edit_old_price').value = p.old_price || '';
    document.getElementById('edit_stock').value = p.stock;
    document.getElementById('edit_artist').value = p.artist_name || '';
    document.getElementById('edit_status').value = p.status;
    document.getElementById('edit_featured').checked = p.is_featured == 1;
    openModal('editModal');
}
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }
</script>
</body>
</html>
