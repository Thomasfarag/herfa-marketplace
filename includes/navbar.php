<?php
require_once __DIR__ . '/../classes/Cart.php';
$cart = new Cart();
$cartCount = $cart->count();
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = ($_SESSION['user_role'] ?? '') === 'admin';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<nav class="navbar">
    <div class="container">
        <a href="<?= SITE_URL ?>/index.php" class="navbar-brand">
            <i class="fas fa-hand-sparkles"></i> حرفة
        </a>
        <div class="nav-links">
            <a href="<?= SITE_URL ?>/index.php" class="<?= $currentPage === 'index' ? 'active' : '' ?>">الرئيسية</a>
            <a href="<?= SITE_URL ?>/products.php" class="<?= $currentPage === 'products' ? 'active' : '' ?>">المنتجات</a>
            <?php if ($isLoggedIn): ?>
                <a href="<?= SITE_URL ?>/orders.php" class="<?= $currentPage === 'orders' ? 'active' : '' ?>">طلباتي</a>
                <a href="<?= SITE_URL ?>/profile.php" class="<?= $currentPage === 'profile' ? 'active' : '' ?>">حسابي</a>
                <?php if ($isAdmin): ?>
                    <a href="<?= SITE_URL ?>/admin/index.php">لوحة التحكم</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <div class="nav-actions">
            <a href="<?= SITE_URL ?>/cart.php" class="nav-cart">
                <i class="fas fa-shopping-bag"></i>
                <?php if ($cartCount > 0): ?>
                    <span class="cart-badge"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>
            <?php if ($isLoggedIn): ?>
                <a href="<?= SITE_URL ?>/logout.php" class="btn btn-secondary btn-sm">
                    <i class="fas fa-sign-out-alt"></i> خروج
                </a>
            <?php else: ?>
                <a href="<?= SITE_URL ?>/login.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-user"></i> دخول
                </a>
            <?php endif; ?>
            <button class="mobile-toggle"><i class="fas fa-bars"></i></button>
        </div>
    </div>
</nav>
