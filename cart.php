<?php
$pageTitle = 'السلة — حرفة';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/classes/Cart.php';

$cart = new Cart();
$items = $cart->getItems();
$total = $cart->getTotal();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="page-header"><div class="container"><h1>🛒 السلة</h1></div></div>

<section class="section" style="padding-top:20px;">
    <div class="container">
        <?php showFlash(); ?>
        <?php if (empty($items)): ?>
            <div class="empty-state">
                <i class="fas fa-shopping-bag"></i>
                <h3>السلة فاضية!</h3>
                <p>لسه ما ضفتش حاجة. يلا اتفرج على المنتجات الجميلة 😍</p>
                <a href="products.php" class="btn btn-primary"><i class="fas fa-shopping-bag"></i> تصفح المنتجات</a>
            </div>
        <?php else: ?>
            <table class="cart-table">
                <thead>
                    <tr><th>المنتج</th><th>السعر</th><th>الكمية</th><th>الإجمالي</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <div class="cart-item-info">
                                <?php if ($item['image']): ?>
                                    <img src="<?= SITE_URL ?>/uploads/products/<?= clean($item['image']) ?>" class="cart-item-img" alt="">
                                <?php else: ?>
                                    <div class="cart-item-img" style="display:flex;align-items:center;justify-content:center;color:var(--text-secondary);"><i class="fas fa-image"></i></div>
                                <?php endif; ?>
                                <div>
                                    <div class="cart-item-name"><?= clean($item['name']) ?></div>
                                    <div class="cart-item-artist"><?= clean($item['artist_name']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= formatPrice($item['price']) ?></td>
                        <td>
                            <div class="qty-control">
                                <button class="qty-btn" onclick="updateQty(<?= $item['product_id'] ?>, -1)">-</button>
                                <span class="qty-value" id="qty-<?= $item['product_id'] ?>"><?= $item['quantity'] ?></span>
                                <button class="qty-btn" onclick="updateQty(<?= $item['product_id'] ?>, 1)">+</button>
                            </div>
                        </td>
                        <td style="font-weight:700;color:var(--accent-gold);"><?= formatPrice($item['price'] * $item['quantity']) ?></td>
                        <td><button onclick="removeFromCart(<?= $item['product_id'] ?>)" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-summary" style="max-width:400px;margin-right:auto;">
                <h3 style="margin-bottom:15px;">ملخص الطلب</h3>
                <div class="cart-summary-row"><span>المنتجات (<?= count($items) ?>)</span><span><?= formatPrice($total) ?></span></div>
                <div class="cart-summary-row"><span>التوصيل</span><span style="color:#10b981;">مجاني 🎉</span></div>
                <div class="cart-summary-row total"><span>الإجمالي</span><span><?= formatPrice($total) ?></span></div>
                <a href="checkout.php" class="btn btn-primary btn-lg" style="width:100%;margin-top:20px;justify-content:center;">
                    <i class="fas fa-credit-card"></i> أكمل الطلب
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
