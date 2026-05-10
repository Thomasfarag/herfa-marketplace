<?php
$pageTitle = 'حسابي — حرفة';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/classes/User.php';

requireLogin();
$userObj = new User();
$user = $userObj->getById($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'update_profile') {
        $result = $userObj->updateProfile($_SESSION['user_id'], clean($_POST['name']), clean($_POST['phone']), clean($_POST['address']));
        redirect(SITE_URL.'/profile.php', $result['message'], $result['success'] ? 'success' : 'error');
    } elseif ($action === 'change_password') {
        $result = $userObj->changePassword($_SESSION['user_id'], $_POST['current_password'], $_POST['new_password']);
        redirect(SITE_URL.'/profile.php', $result['message'], $result['success'] ? 'success' : 'error');
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="page-header"><div class="container"><h1>👤 حسابي</h1></div></div>

<section class="section" style="padding-top:20px;">
    <div class="container" style="max-width:600px;">
        <?php showFlash(); ?>
        <div class="auth-card" style="max-width:100%;margin-bottom:25px;">
            <h3 style="margin-bottom:20px;"><i class="fas fa-user-edit" style="color:var(--accent-gold);"></i> تعديل البيانات</h3>
            <form method="POST">
                <input type="hidden" name="action" value="update_profile">
                <div class="form-group"><label>الاسم</label><input type="text" name="name" value="<?= clean($user['name']) ?>" required></div>
                <div class="form-group"><label>الإيميل</label><input type="email" value="<?= clean($user['email']) ?>" disabled style="opacity:0.5;"></div>
                <div class="form-group"><label>الموبايل</label><input type="text" name="phone" value="<?= clean($user['phone'] ?? '') ?>"></div>
                <div class="form-group"><label>العنوان</label><textarea name="address"><?= clean($user['address'] ?? '') ?></textarea></div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
            </form>
        </div>
        <div class="auth-card" style="max-width:100%;">
            <h3 style="margin-bottom:20px;"><i class="fas fa-lock" style="color:var(--accent-gold);"></i> تغيير الباسورد</h3>
            <form method="POST">
                <input type="hidden" name="action" value="change_password">
                <div class="form-group"><label>الباسورد الحالي</label><input type="password" name="current_password" required></div>
                <div class="form-group"><label>الباسورد الجديد</label><input type="password" name="new_password" required></div>
                <button type="submit" class="btn btn-secondary"><i class="fas fa-key"></i> غير الباسورد</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
