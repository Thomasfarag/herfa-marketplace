<?php
$pageTitle = 'حساب جديد — حرفة';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/classes/User.php';

if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';

    if (strlen($password) < 6) { $error = 'الباسورد لازم يكون 6 حروف على الأقل!'; }
    elseif ($password !== $confirm) { $error = 'الباسوردين مش متطابقين!'; }
    else {
        $userObj = new User();
        $result = $userObj->register($name, $email, $password, $phone);
        if ($result['success']) {
            $userObj->login($email, $password);
            redirect(SITE_URL.'/index.php', 'أهلاً بيك في حرفة! 🎉');
        } else { $error = $result['message']; }
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="auth-page">
    <div class="auth-card animate-fadeInUp">
        <h2>🚀 حساب جديد</h2>
        <p class="subtitle">انضم لمجتمع حرفة وابدأ تسوقك</p>
        <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group"><label>الاسم</label><input type="text" name="name" placeholder="اسمك الكامل" required value="<?= clean($_POST['name'] ?? '') ?>"></div>
            <div class="form-group"><label>الإيميل</label><input type="email" name="email" placeholder="example@mail.com" required value="<?= clean($_POST['email'] ?? '') ?>"></div>
            <div class="form-group"><label>رقم الموبايل</label><input type="text" name="phone" placeholder="01xxxxxxxxx" value="<?= clean($_POST['phone'] ?? '') ?>"></div>
            <div class="form-group"><label>الباسورد</label><input type="password" name="password" placeholder="6 حروف على الأقل" required></div>
            <div class="form-group"><label>تأكيد الباسورد</label><input type="password" name="password_confirm" placeholder="اكتب الباسورد تاني" required></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus"></i> سجل حساب</button>
        </form>
        <p class="auth-footer">عندك حساب؟ <a href="login.php">سجل دخول</a></p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
