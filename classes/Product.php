<?php
// ===================================
// كلاس المنتجات — CRUD كامل
// ===================================

require_once __DIR__ . '/Database.php';

class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // جيب كل المنتجات (مع فلتر)
    public function getAll($category_id = null, $search = null, $limit = null, $offset = 0) {
        $sql = "SELECT p.*, c.name as category_name FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.status = 'active'";
        $params = [];

        if ($category_id) {
            $sql .= " AND p.category_id = ?";
            $params[] = $category_id;
        }

        if ($search) {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR p.artist_name LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $sql .= " ORDER BY p.created_at DESC";

        if ($limit) {
            $sql .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // عدد المنتجات (للـ pagination)
    public function countAll($category_id = null, $search = null) {
        $sql = "SELECT COUNT(*) as total FROM products WHERE status = 'active'";
        $params = [];

        if ($category_id) {
            $sql .= " AND category_id = ?";
            $params[] = $category_id;
        }

        if ($search) {
            $sql .= " AND (name LIKE ? OR description LIKE ? OR artist_name LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    }

    // المنتجات المميزة
    public function getFeatured($limit = 8) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name FROM products p 
                                     LEFT JOIN categories c ON p.category_id = c.id 
                                     WHERE p.is_featured = 1 AND p.status = 'active' 
                                     ORDER BY p.created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    // أحدث المنتجات
    public function getLatest($limit = 8) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name FROM products p 
                                     LEFT JOIN categories c ON p.category_id = c.id 
                                     WHERE p.status = 'active' 
                                     ORDER BY p.created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    // منتج واحد بالـ ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name FROM products p 
                                     LEFT JOIN categories c ON p.category_id = c.id 
                                     WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // زيادة المشاهدات
    public function incrementViews($id) {
        $stmt = $this->db->prepare("UPDATE products SET views = views + 1 WHERE id = ?");
        $stmt->execute([$id]);
    }

    // منتجات مشابهة
    public function getRelated($category_id, $exclude_id, $limit = 4) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name FROM products p 
                                     LEFT JOIN categories c ON p.category_id = c.id 
                                     WHERE p.category_id = ? AND p.id != ? AND p.status = 'active' 
                                     ORDER BY RAND() LIMIT ?");
        $stmt->execute([$category_id, $exclude_id, $limit]);
        return $stmt->fetchAll();
    }

    // إضافة منتج
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO products (category_id, name, description, price, old_price, image, stock, artist_name, is_featured, status) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        try {
            $stmt->execute([
                $data['category_id'], $data['name'], $data['description'],
                $data['price'], $data['old_price'] ?: null, $data['image'] ?? null,
                $data['stock'], $data['artist_name'], $data['is_featured'] ?? 0,
                $data['status'] ?? 'active'
            ]);
            return ['success' => true, 'id' => $this->db->lastInsertId()];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'حصل مشكلة في إضافة المنتج!'];
        }
    }

    // تعديل منتج
    public function update($id, $data) {
        $sql = "UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, old_price = ?, 
                stock = ?, artist_name = ?, is_featured = ?, status = ?";
        $params = [
            $data['category_id'], $data['name'], $data['description'],
            $data['price'], $data['old_price'] ?: null,
            $data['stock'], $data['artist_name'], $data['is_featured'] ?? 0,
            $data['status'] ?? 'active'
        ];

        if (!empty($data['image'])) {
            $sql .= ", image = ?";
            $params[] = $data['image'];
        }

        $sql .= " WHERE id = ?";
        $params[] = $id;

        $stmt = $this->db->prepare($sql);
        try {
            $stmt->execute($params);
            return ['success' => true];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'حصل مشكلة في تعديل المنتج!'];
        }
    }

    // حذف منتج
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    // عدد المنتجات الكلي
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM products WHERE status = 'active'");
        return $stmt->fetch()['total'];
    }

    // جيب كل المنتجات (للأدمن - بما فيهم المخفية)
    public function getAllAdmin() {
        $stmt = $this->db->query("SELECT p.*, c.name as category_name FROM products p 
                                   LEFT JOIN categories c ON p.category_id = c.id 
                                   ORDER BY p.created_at DESC");
        return $stmt->fetchAll();
    }
}
