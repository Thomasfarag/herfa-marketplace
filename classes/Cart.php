<?php
// ===================================
// كلاس السلة — Session-based Cart
// ===================================
require_once __DIR__ . '/Database.php';

class Cart {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        if (session_status() === PHP_SESSION_NONE) session_start();
    }

    private function getSessionId() { return session_id(); }
    private function getUserId() { return $_SESSION['user_id'] ?? null; }

    public function add($product_id, $quantity = 1) {
        $sid = $this->getSessionId();
        $uid = $this->getUserId();
        $stmt = $this->db->prepare("SELECT id, stock FROM products WHERE id = ? AND status = 'active'");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        if (!$product) return ['success' => false, 'message' => 'المنتج مش موجود!'];
        if ($product['stock'] < $quantity) return ['success' => false, 'message' => 'الكمية مش متوفرة!'];

        $stmt = $this->db->prepare("SELECT id, quantity FROM cart WHERE session_id = ? AND product_id = ?");
        $stmt->execute([$sid, $product_id]);
        $existing = $stmt->fetch();

        if ($existing) {
            $newQty = $existing['quantity'] + $quantity;
            if ($newQty > $product['stock']) return ['success' => false, 'message' => 'وصلت لأقصى كمية!'];
            $this->db->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$newQty, $existing['id']]);
        } else {
            $this->db->prepare("INSERT INTO cart (session_id, user_id, product_id, quantity) VALUES (?, ?, ?, ?)")->execute([$sid, $uid, $product_id, $quantity]);
        }
        return ['success' => true, 'message' => 'تم الإضافة للسلة! 🛒', 'count' => $this->count()];
    }

    public function updateQuantity($product_id, $quantity) {
        if ($quantity <= 0) return $this->remove($product_id);
        $stmt = $this->db->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $p = $stmt->fetch();
        if ($quantity > $p['stock']) return ['success' => false, 'message' => 'الكمية مش متوفرة!'];
        $this->db->prepare("UPDATE cart SET quantity = ? WHERE session_id = ? AND product_id = ?")->execute([$quantity, $this->getSessionId(), $product_id]);
        return ['success' => true, 'message' => 'تم التحديث! ✅'];
    }

    public function remove($product_id) {
        $this->db->prepare("DELETE FROM cart WHERE session_id = ? AND product_id = ?")->execute([$this->getSessionId(), $product_id]);
        return ['success' => true, 'message' => 'تم الحذف! 🗑️', 'count' => $this->count()];
    }

    public function getItems() {
        $stmt = $this->db->prepare("SELECT c.*, p.name, p.price, p.image, p.stock, p.artist_name FROM cart c JOIN products p ON c.product_id = p.id WHERE c.session_id = ?");
        $stmt->execute([$this->getSessionId()]);
        return $stmt->fetchAll();
    }

    public function getTotal() {
        $total = 0;
        foreach ($this->getItems() as $item) $total += $item['price'] * $item['quantity'];
        return $total;
    }

    public function count() {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(quantity), 0) as total FROM cart WHERE session_id = ?");
        $stmt->execute([$this->getSessionId()]);
        return (int) $stmt->fetch()['total'];
    }

    public function clear() {
        $this->db->prepare("DELETE FROM cart WHERE session_id = ?")->execute([$this->getSessionId()]);
    }
}
