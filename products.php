<?php
$pageTitle = 'المنتجات — حرفة';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/classes/Product.php';
require_once __DIR__ . '/classes/Category.php';

$productObj = new Product();
$categoryObj = new Category();
$categories = $categoryObj->getAll();

$categoryFilter = $_GET['category'] ?? null;
$search = $_GET['search'] ?? null;
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$products = $productObj->getAll($categoryFilter, $search, $perPage, $offset);
$totalProducts = $productObj->countAll($categoryFilter, $search);
$totalPages = ceil($totalProducts / $perPage);

$currentCat = $categoryFilter ? $categoryObj->getById($categoryFilter) : null;

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="page-header">
    <div class="container">
        <h1><?= $currentCat ? clean($currentCat['name']) : ($search ? 'نتائج البحث: ' . clean($search) : 'كل المنتجات') ?></h1>
        <p><?= $totalProducts ?> منتج</p>
    </div>
</div>

<section class="section" style="padding-top:20px;">
    <div class="container">
        <!-- فلتر وبحث -->
        <div style="display:flex;gap:15px;flex-wrap:wrap;margin-bottom:30px;align-items:center;">
            <form method="GET" style="display:flex;gap:10px;flex:1;min-width:250px;">
                <input type="text" name="search" placeholder="دور على منتج أو فنان..." value="<?= clean($search ?? '') ?>" class="form-group" style="flex:1;margin:0;padding:12px 16px;background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-sm);color:var(--text-primary);font-family:'Cairo',sans-serif;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
            </form>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="products.php" class="btn btn-sm <?= !$categoryFilter ? 'btn-primary' : 'btn-secondary' ?>">الكل</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="products.php?category=<?= $cat['id'] ?>" class="btn btn-sm <?= $categoryFilter == $cat['id'] ? 'btn-primary' : 'btn-secondary' ?>">
                        <?= clean($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <h3>مفيش نتائج</h3>
                <p>جرب تبحث بكلمة تانية أو تصفح قسم مختلف</p>
                <a href="products.php" class="btn btn-primary">كل المنتجات</a>
            </div>
        <?php else: ?>
            <div class="products-grid stagger">
                <?php foreach ($products as $product): ?>
                <div class="product-card animate-fadeInUp">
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
                            <button onclick="addToCart(<?= $product['id'] ?>)" class="btn btn-primary btn-sm"><i class="fas fa-cart-plus"></i></button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
            <div style="display:flex;justify-content:center;gap:8px;margin-top:40px;">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?><?= $categoryFilter ? '&category='.$categoryFilter : '' ?><?= $search ? '&search='.urlencode($search) : '' ?>" 
                       class="btn btn-sm <?= $i == $page ? 'btn-primary' : 'btn-secondary' ?>"><?= $i ?></a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
