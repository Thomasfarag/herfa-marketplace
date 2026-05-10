<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/classes/Product.php';

$productObj = new Product();
$id = (int)($_GET['id'] ?? 0);
$product = $productObj->getById($id);

if (!$product) { header('Location: products.php'); exit; }

$productObj->incrementViews($id);
$related = $productObj->getRelated($product['category_id'], $id, 4);
$pageTitle = clean($product['name']) . ' — حرفة';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="section" style="padding-top:120px;">
    <div class="container">
        <div class="product-details-grid">
            <div class="product-detail-image animate-fadeInUp">
                <?php if ($product['image']): ?>
                    <img src="<?= SITE_URL ?>/uploads/products/<?= clean($product['image']) ?>" alt="<?= clean($product['name']) ?>">
                <?php else: ?>
                    <div class="product-placeholder" style="height:100%;font-size:5rem;"><i class="fas fa-hand-sparkles"></i></div>
                <?php endif; ?>
            </div>
            <div class="product-detail-info animate-fadeInUp" style="animation-delay:0.15s;">
                <div class="product-category" style="font-size:0.95rem;margin-bottom:8px;">
                    <a href="products.php?category=<?= $product['category_id'] ?>"><?= clean($product['category_name']) ?></a>
                </div>
                <h1><?= clean($product['name']) ?></h1>
                <div class="product-artist" style="font-size:0.95rem;margin:10px 0;">
                    <i class="fas fa-user-circle"></i> صنع بواسطة: <strong><?= clean($product['artist_name']) ?></strong>
                </div>
                <div class="product-detail-price">
                    <?php if ($product['old_price']): ?>
                        <span class="old-price" style="font-size:1.2rem;"><?= formatPrice($product['old_price']) ?></span>
                    <?php endif; ?>
                    <?= formatPrice($product['price']) ?>
                </div>
                <p style="color:var(--text-secondary);margin-bottom:25px;line-height:1.9;">
                    <?= nl2br(clean($product['description'])) ?>
                </p>
                <div style="display:flex;gap:10px;align-items:center;margin-bottom:20px;">
                    <span style="color:var(--text-secondary);">المتاح:</span>
                    <span style="color:<?= $product['stock'] > 0 ? '#10b981' : '#ef4444' ?>;font-weight:700;">
                        <?= $product['stock'] > 0 ? $product['stock'] . ' قطعة' : 'نفد من المخزون' ?>
                    </span>
                </div>
                <div style="display:flex;gap:10px;align-items:center;margin-bottom:25px;">
                    <span style="color:var(--text-secondary);"><i class="fas fa-eye"></i> <?= $product['views'] ?> مشاهدة</span>
                </div>
                <?php if ($product['stock'] > 0): ?>
                    <button onclick="addToCart(<?= $product['id'] ?>)" class="btn btn-primary btn-lg" style="width:100%;">
                        <i class="fas fa-cart-plus"></i> أضف للسلة
                    </button>
                <?php else: ?>
                    <button class="btn btn-secondary btn-lg" style="width:100%;opacity:0.5;" disabled>نفد من المخزون</button>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($related)): ?>
        <div style="margin-top:60px;">
            <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:25px;">منتجات مشابهة 🎨</h2>
            <div class="products-grid">
                <?php foreach ($related as $rel): ?>
                <div class="product-card">
                    <a href="product-details.php?id=<?= $rel['id'] ?>">
                        <div class="product-image">
                            <?php if ($rel['image']): ?>
                                <img src="<?= SITE_URL ?>/uploads/products/<?= clean($rel['image']) ?>" alt="<?= clean($rel['name']) ?>">
                            <?php else: ?>
                                <div class="product-placeholder"><i class="fas fa-hand-sparkles"></i></div>
                            <?php endif; ?>
                        </div>
                    </a>
                    <div class="product-info">
                        <h3><?= clean($rel['name']) ?></h3>
                        <div class="product-footer">
                            <div class="product-price"><?= formatPrice($rel['price']) ?></div>
                            <button onclick="addToCart(<?= $rel['id'] ?>)" class="btn btn-primary btn-sm"><i class="fas fa-cart-plus"></i></button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
