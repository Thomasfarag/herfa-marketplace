<?php
$pageTitle = 'تسجيل الدخول — حرفة';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/classes/User.php';

if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $userObj = new User();
    $result = $userObj->login($email, $password);
    if ($result['success']) {
        redirect(($_SESSION['user_role'] === 'admin') ? SITE_URL.'/admin/index.php' : SITE_URL.'/index.php', $result['message']);
    } else {
        $error = $result['message'];
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="auth-page">
    <div class="auth-card animate-fadeInUp">
        <h2>👋 أهلاً بيك</h2>
        <p class="subtitle">سجل دخول عشان تكمل تسوقك</p>
        <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>الإيميل</label>
                <input type="email" name="email" placeholder="example@mail.com" required value="<?= clean($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>الباسورد</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> دخول</button>
        </form>
        <p class="auth-footer">مش معانا لسه؟ <a href="register.php">سجل حساب جديد</a></p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
