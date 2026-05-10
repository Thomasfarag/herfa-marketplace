<?php
$pageTitle = 'طلباتي — حرفة';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/classes/Order.php';

requireLogin();
$orderObj = new Order();
$orders = $orderObj->getByUserId($_SESSION['user_id']);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="page-header"><div class="container"><h1>📋 طلباتي</h1></div></div>

<section class="section" style="padding-top:20px;">
    <div class="container" style="max-width:800px;">
        <?php showFlash(); ?>
        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h3>مفيش طلبات لسه</h3>
                <p>لما تعمل أول طلب هتلاقيه هنا</p>
                <a href="products.php" class="btn btn-primary"><i class="fas fa-shopping-bag"></i> تصفح المنتجات</a>
            </div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
            <div class="order-card animate-fadeInUp">
                <div class="order-header">
                    <div>
                        <strong>طلب #<?= $order['id'] ?></strong>
                        <small style="color:var(--text-secondary);margin-right:10px;"><?= date('Y/m/d - h:i A', strtotime($order['created_at'])) ?></small>
                    </div>
                    <span class="order-status status-<?= $order['status'] ?>"><?= orderStatus($order['status']) ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div style="color:var(--text-secondary);font-size:0.9rem;">
                        <i class="fas fa-map-marker-alt"></i> <?= clean($order['shipping_address']) ?>
                    </div>
                    <div style="font-size:1.2rem;font-weight:800;color:var(--accent-gold);"><?= formatPrice($order['total_amount']) ?></div>
                </div>
                <?php
                $items = $orderObj->getOrderItems($order['id']);
                if (!empty($items)):
                ?>
                <div style="margin-top:15px;padding-top:15px;border-top:1px solid var(--border-color);">
                    <?php foreach ($items as $item): ?>
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                        <span style="color:var(--text-secondary);"><?= clean($item['name']) ?></span>
                        <span style="color:var(--text-secondary);">× <?= $item['quantity'] ?></span>
                        <span style="margin-right:auto;font-weight:600;"><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
