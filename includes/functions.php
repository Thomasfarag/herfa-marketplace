<?php
// === دوال مساعدة ===

// تنظيف المدخلات
function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// فورمات الأسعار
function formatPrice($price) {
    return number_format($price, 2) . ' ج.م';
}

// حالة الطلب بالعربي
function orderStatus($status) {
    $statuses = [
        'pending' => 'في الانتظار',
        'confirmed' => 'تم التأكيد',
        'shipped' => 'تم الشحن',
        'delivered' => 'تم التوصيل',
        'cancelled' => 'ملغي'
    ];
    return $statuses[$status] ?? $status;
}

// CSRF Token
function generateToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// رفع صورة
function uploadImage($file, $dir = null) {
    $dir = $dir ?? __DIR__ . '/../uploads/products/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!in_array($file['type'], $allowed)) return ['success' => false, 'message' => 'نوع الملف مش مسموح!'];
    if ($file['size'] > 5 * 1024 * 1024) return ['success' => false, 'message' => 'الملف أكبر من 5MB!'];

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('prod_') . '.' . $ext;
    $path = $dir . $filename;

    if (move_uploaded_file($file['tmp_name'], $path)) {
        return ['success' => true, 'filename' => $filename];
    }
    return ['success' => false, 'message' => 'فشل رفع الملف!'];
}

// التأكد إن المستخدم مسجل دخول
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . SITE_URL . '/login.php');
        exit;
    }
}

// التأكد إنه أدمن
function requireAdmin() {
    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        header('Location: ' . SITE_URL . '/index.php');
        exit;
    }
}

// Redirect with message
function redirect($url, $message = '', $type = 'success') {
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
    header("Location: $url");
    exit;
}

// Show flash message
function showFlash() {
    if (isset($_SESSION['flash_message'])) {
        $msg = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'success';
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        echo "<div class='alert alert-{$type}'><i class='fas fa-" . ($type === 'success' ? 'check-circle' : 'exclamation-circle') . "'></i> {$msg}</div>";
    }
}
