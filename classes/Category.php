<?php
// ===================================
// كلاس الأقسام
// ===================================

require_once __DIR__ . '/Database.php';

class Category {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // جيب كل الأقسام
    public function getAll() {
        $stmt = $this->db->query("SELECT c.*, COUNT(p.id) as product_count 
                                   FROM categories c 
                                   LEFT JOIN products p ON c.id = p.category_id AND p.status = 'active'
                                   GROUP BY c.id 
                                   ORDER BY c.name");
        return $stmt->fetchAll();
    }

    // قسم واحد
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // إضافة قسم
    public function create($name, $description = null, $icon = null) {
        $stmt = $this->db->prepare("INSERT INTO categories (name, description, icon) VALUES (?, ?, ?)");
        try {
            $stmt->execute([$name, $description, $icon]);
            return ['success' => true, 'id' => $this->db->lastInsertId()];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'حصل مشكلة في إضافة القسم!'];
        }
    }

    // تعديل قسم
    public function update($id, $name, $description = null, $icon = null) {
        $stmt = $this->db->prepare("UPDATE categories SET name = ?, description = ?, icon = ? WHERE id = ?");
        try {
            $stmt->execute([$name, $description, $icon, $id]);
            return ['success' => true];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'حصل مشكلة في تعديل القسم!'];
        }
    }

    // حذف قسم
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    // عدد الأقسام
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM categories");
        return $stmt->fetch()['total'];
    }
}
