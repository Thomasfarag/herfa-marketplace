<?php
// ===================================
// كلاس المستخدمين — تسجيل ودخول
// ===================================

require_once __DIR__ . '/Database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // تسجيل مستخدم جديد
    public function register($name, $email, $password, $phone = null) {
        // التأكد إن الإيميل مش موجود
        if ($this->emailExists($email)) {
            return ['success' => false, 'message' => 'الإيميل ده مسجل قبل كده!'];
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)");
        
        try {
            $stmt->execute([$name, $email, $hashedPassword, $phone]);
            return ['success' => true, 'message' => 'تم التسجيل بنجاح! 🎉', 'user_id' => $this->db->lastInsertId()];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'حصل مشكلة، جرب تاني!'];
        }
    }

    // تسجيل الدخول
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // تحديث الـ session
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            return ['success' => true, 'message' => 'أهلاً بيك يا ' . $user['name'] . '! 👋', 'user' => $user];
        }

        return ['success' => false, 'message' => 'الإيميل أو الباسورد غلط!'];
    }

    // التأكد إن الإيميل موجود
    public function emailExists($email) {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }

    // جيب بيانات مستخدم
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT id, name, email, phone, address, role, avatar, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // تحديث البروفايل
    public function updateProfile($id, $name, $phone, $address) {
        $stmt = $this->db->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
        try {
            $stmt->execute([$name, $phone, $address, $id]);
            $_SESSION['user_name'] = $name;
            return ['success' => true, 'message' => 'تم تحديث البروفايل! ✅'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'حصل مشكلة في التحديث!'];
        }
    }

    // تغيير الباسورد
    public function changePassword($id, $currentPassword, $newPassword) {
        $stmt = $this->db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();

        if (!password_verify($currentPassword, $user['password'])) {
            return ['success' => false, 'message' => 'الباسورد الحالي غلط!'];
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $id]);

        return ['success' => true, 'message' => 'تم تغيير الباسورد! 🔒'];
    }

    // جيب كل المستخدمين (للأدمن)
    public function getAll() {
        $stmt = $this->db->query("SELECT id, name, email, phone, role, created_at FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    // عدد المستخدمين
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM users WHERE role = 'customer'");
        return $stmt->fetch()['total'];
    }

    // حذف مستخدم
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }
}
