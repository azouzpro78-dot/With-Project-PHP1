<?php
/**
 * User Model
 * التعامل مع جدول المستخدمين
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Helpers/Security.php';

class User {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * إنشاء مستخدم جديد
     */
    public function create($name, $email, $password, $phone = null, $role = 'user') {
        try {
            $hashedPassword = Security::hashPassword($password);
            
            $stmt = $this->pdo->prepare("
                INSERT INTO users (name, email, password, phone, role) 
                VALUES (?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([$name, $email, $hashedPassword, $phone, $role]);
            return $this->pdo->lastInsertId();
            
        } catch (PDOException $e) {
            // التحقق من تكرار البريد الإلكتروني
            if ($e->getCode() == 23000) {
                throw new Exception('البريد الإلكتروني مستخدم بالفعل');
            }
            throw $e;
        }
    }
    
    /**
     * البحث عن مستخدم بالبريد الإلكتروني
     */
    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    
    /**
     * البحث عن مستخدم بالمعرف
     */
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * الحصول على جميع المستخدمين
     */
    public function getAll($role = null) {
        if ($role) {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE role = ? ORDER BY created_at DESC");
            $stmt->execute([$role]);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM users ORDER BY created_at DESC");
        }
        return $stmt->fetchAll();
    }
    
    /**
     * تحديث بيانات المستخدم
     */
    public function update($id, $data) {
        $fields = [];
        $values = [];
        
        $allowedFields = ['name', 'email', 'phone', 'role', 'is_active'];
        
        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $values[] = $id;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($values);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new Exception('البريد الإلكتروني مستخدم بالفعل');
            }
            throw $e;
        }
    }
    
    /**
     * تحديث كلمة المرور
     */
    public function updatePassword($id, $newPassword) {
        $hashedPassword = Security::hashPassword($newPassword);
        $stmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([$hashedPassword, $id]);
    }
    
    /**
     * حذف مستخدم
     */
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * تفعيل/إلغاء تفعيل المستخدم
     */
    public function toggleActive($id) {
        $stmt = $this->pdo->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * عدد المستخدمين
     */
    public function count($role = null) {
        if ($role) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE role = ?");
            $stmt->execute([$role]);
        } else {
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM users");
        }
        return $stmt->fetchColumn();
    }
    
    /**
     * التحقق من صحة تسجيل الدخول
     */
    public function authenticate($email, $password) {
        $user = $this->findByEmail($email);
        
        if (!$user) {
            return false;
        }
        
        if (!$user['is_active']) {
            throw new Exception('هذا الحساب غير مفعل');
        }
        
        if (Security::verifyPassword($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
}
