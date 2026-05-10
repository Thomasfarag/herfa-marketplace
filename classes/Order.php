<?php
// ===================================
// كلاس الطلبات
// ===================================
require_once __DIR__ . '/Database.php';

class Order {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($userId, $cartItems, $shippingData) {
        try {
            $this->db->beginTransaction();
            $total = 0;
            foreach ($cartItems as $item) $total += $item['price'] * $item['quantity'];

            $stmt = $this->db->prepare("INSERT INTO orders (user_id, total_amount, shipping_name, shipping_phone, shipping_address, shipping_city, payment_method, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $total, $shippingData['name'], $shippingData['phone'], $shippingData['address'], $shippingData['city'] ?? null, $shippingData['payment_method'] ?? 'cash_on_delivery', $shippingData['notes'] ?? null]);
            $orderId = $this->db->lastInsertId();

            $stmt = $this->db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($cartItems as $item) {
                $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
                $this->db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")->execute([$item['quantity'], $item['product_id']]);
            }

            $this->db->commit();
            return ['success' => true, 'order_id' => $orderId, 'message' => 'تم تأكيد الطلب بنجاح! 🎉'];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'حصل مشكلة في الطلب!'];
        }
    }

    public function getByUserId($userId) {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT o.*, u.name as user_name, u.email as user_email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getOrderItems($orderId) {
        $stmt = $this->db->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status) {
        $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $id]);
        return ['success' => true, 'message' => 'تم تحديث حالة الطلب! ✅'];
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
        return $stmt->fetchAll();
    }

    public function count() {
        return (int) $this->db->query("SELECT COUNT(*) as total FROM orders")->fetch()['total'];
    }

    public function totalRevenue() {
        $r = $this->db->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE status != 'cancelled'")->fetch();
        return $r['total'];
    }

    public function getRecent($limit = 5) {
        $stmt = $this->db->prepare("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}
