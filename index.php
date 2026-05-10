<?php
$pageTitle = 'حرفة — اصنع، ابدع، بيع';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/classes/Product.php';
require_once __DIR__ . '/classes/Category.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Order.php';

$productObj = new Product();
$categoryObj = new Category();
$userObj = new User();
$orderObj = new Order();

$featured = $productObj->getFeatured(8);
$categories = $categoryObj->getAll();
$totalProducts = $productObj->count();
$totalUsers = $userObj->count();
$totalOrders = $orderObj->count();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-star"></i> أول ماركت بليس للحرف اليدوية في مصر
            </div>
            <h1>موهبتك تستاهل <span>تتشاف وتتباع</span></h1>
            <p>مكان واحد يجمع كل الطلبة الموهوبين اللي بيصنعوا حاجات تحفة بإيديهم. من الكروشيه للرسم للجلود والخشب — كل حاجة هاند ميد وبحب ❤️</p>
            <div class="hero-actions">
                <a href="products.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag"></i> تصفح المنتجات
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                <a href="products.php" class="btn btn-secondary btn-lg">
                    <i class="fas fa-compass"></i> استكشف المنتجات
                </a>
                <?php else: ?>
                <a href="register.php" class="btn btn-secondary btn-lg">
                    <i class="fas fa-rocket"></i> ابدأ البيع
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- الأقسام -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>تصفح <span>الأقسام</span></h2>
            <p>كل الحرف والمواهب في مكان واحد</p>
        </div>
        <div class="categories-grid">
            <?php foreach ($categories as $cat): ?>
            <a href="products.php?category=<?= $cat['id'] ?>" class="category-card">
                <i class="fas <?= clean($cat['icon']) ?>"></i>
                <h4><?= clean($cat['name']) ?></h4>
                <small style="color:var(--text-secondary)"><?= $cat['product_count'] ?> منتج</small>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- منتجات مميزة -->
<section class="section" style="background:var(--bg-secondary);">
    <div class="container">
        <div class="section-header">
            <h2>منتجات <span>مميزة</span> ✨</h2>
            <p>أحلى المنتجات المختارة ليك من فنانين موهوبين</p>
        </div>
        <div class="products-grid">
            <?php foreach ($featured as $product): ?>
            <div class="product-card">
                <a href="product-details.php?id=<?= $product['id'] ?>">
                    <div class="product-image">
                        <?php if ($product['image']): ?>
                            <img src="<?= SITE_URL ?>/uploads/products/<?= clean($product['image']) ?>" alt="<?= clean($product['name']) ?>">
                        <?php else: ?>
                            <div class="product-placeholder"><i class="fas fa-hand-sparkles"></i></div>
                        <?php endif; ?>
                        <?php if ($product['old_price']): ?>
                            <span class="product-badge">خصم <?= round((1 - $product['price']/$product['old_price'])*100) ?>%</span>
                        <?php endif; ?>
                    </div>
                </a>
                <div class="product-info">
                    <div class="product-category"><?= clean($product['category_name']) ?></div>
                    <h3><?= clean($product['name']) ?></h3>
                    <div class="product-artist"><i class="fas fa-user-circle"></i> <?= clean($product['artist_name']) ?></div>
                    <div class="product-footer">
                        <div class="product-price">
                            <?php if ($product['old_price']): ?>
                                <span class="old-price"><?= formatPrice($product['old_price']) ?></span>
                            <?php endif; ?>
                            <?= formatPrice($product['price']) ?>
                        </div>
                        <button onclick="addToCart(<?= $product['id'] ?>)" class="btn btn-primary btn-sm">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:40px;">
            <a href="products.php" class="btn btn-secondary btn-lg"><i class="fas fa-th"></i> شوف كل المنتجات</a>
        </div>
    </div>
</section>

<!-- إحصائيات -->
<section class="section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $totalProducts ?>+</div>
                <div class="stat-label">منتج هاند ميد</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= count($categories) ?></div>
                <div class="stat-label">قسم متنوع</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $totalUsers ?>+</div>
                <div class="stat-label">فنان وعميل</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $totalOrders ?>+</div>
                <div class="stat-label">طلب مكتمل</div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
