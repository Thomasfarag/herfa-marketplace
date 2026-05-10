<?php
$pageTitle = 'إتمام الطلب — حرفة';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/classes/Cart.php';
require_once __DIR__ . '/classes/Order.php';

requireLogin();
$cart = new Cart();
$items = $cart->getItems();
$total = $cart->getTotal();

if (empty($items)) { redirect(SITE_URL.'/cart.php', 'السلة فاضية!', 'error'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping = [
        'name' => clean($_POST['name'] ?? ''),
        'phone' => clean($_POST['phone'] ?? ''),
        'address' => clean($_POST['address'] ?? ''),
        'city' => clean($_POST['city'] ?? ''),
        'payment_method' => clean($_POST['payment_method'] ?? 'cash_on_delivery'),
        'notes' => clean($_POST['notes'] ?? ''),
    ];
    if (empty($shipping['name']) || empty($shipping['phone']) || empty($shipping['address'])) {
        $error = 'لازم تملا كل البيانات المطلوبة!';
    } else {
        $orderObj = new Order();
        $result = $orderObj->create($_SESSION['user_id'], $items, $shipping);
        if ($result['success']) {
            $cart->clear();
            redirect(SITE_URL.'/orders.php', 'تم تأكيد طلبك رقم #'.$result['order_id'].' بنجاح! 🎉');
        } else { $error = $result['message']; }
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="page-header"><div class="container"><h1>💳 إتمام الطلب</h1></div></div>

<section class="section" style="padding-top:20px;">
    <div class="container">
        <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="checkout-grid">
                <div>
                    <h3 style="margin-bottom:20px;">📦 بيانات التوصيل</h3>
                    <div class="form-group"><label>الاسم الكامل *</label><input type="text" name="name" required value="<?= clean($_SESSION['user_name'] ?? '') ?>"></div>
                    <div class="form-group"><label>رقم الموبايل *</label><input type="text" name="phone" required placeholder="01xxxxxxxxx"></div>
                    <div class="form-group"><label>العنوان بالتفصيل *</label><textarea name="address" required placeholder="المحافظة، المدينة، الشارع، رقم العمارة..."></textarea></div>
                    <div class="form-group"><label>المدينة</label><input type="text" name="city" placeholder="مثلاً: القاهرة"></div>
                    <div class="form-group">
                        <label>طريقة الدفع</label>
                        <select name="payment_method">
                            <option value="cash_on_delivery">الدفع عند الاستلام 💵</option>
                            <option value="e_wallet">محفظة إلكترونية 📱</option>
                        </select>
                    </div>
                    <div class="form-group"><label>ملاحظات (اختياري)</label><textarea name="notes" placeholder="أي حاجة عايز تقولهالنا..."></textarea></div>
                </div>
                <div>
                    <div class="cart-summary">
                        <h3 style="margin-bottom:15px;">ملخص الطلب</h3>
                        <?php foreach ($items as $item): ?>
                        <div class="cart-summary-row">
                            <span><?= clean($item['name']) ?> × <?= $item['quantity'] ?></span>
                            <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                        </div>
                        <?php endforeach; ?>
                        <div class="cart-summary-row"><span>التوصيل</span><span style="color:#10b981;">مجاني 🎉</span></div>
                        <div class="cart-summary-row total"><span>الإجمالي</span><span><?= formatPrice($total) ?></span></div>
                        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;margin-top:20px;justify-content:center;">
                            <i class="fas fa-check-circle"></i> تأكيد الطلب
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
