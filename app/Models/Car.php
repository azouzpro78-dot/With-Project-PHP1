<?php
/**
 * Car Model
 * التعامل مع جدول السيارات
 */

require_once __DIR__ . '/../../config/db.php';

class Car {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * إضافة سيارة جديدة
     */
    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO cars (
                name, model, year, color, mileage, description, features,
                price, rental_price_per_day, type, status, image
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['name'],
            $data['model'],
            $data['year'],
            $data['color'],
            $data['mileage'],
            $data['description'],
            $data['features'] ?? null,
            $data['price'],
            $data['rental_price_per_day'],
            $data['type'],
            $data['status'],
            $data['image'] ?? 'default-car.jpg'
        ]);
        
        return $this->pdo->lastInsertId();
    }
    
    /**
     * الحصول على سيارة بالمعرف
     */
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM cars WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * الحصول على جميع السيارات
     */
    public function getAll($filters = []) {
        $sql = "SELECT * FROM cars WHERE 1=1";
        $params = [];
        
        // فلترة حسب الحالة
        if (!empty($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }
        
        // فلترة حسب النوع
        if (!empty($filters['type'])) {
            $sql .= " AND type = ?";
            $params[] = $filters['type'];
        }
        
        // البحث بالاسم
        if (!empty($filters['search'])) {
            $sql .= " AND (name LIKE ? OR model LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        // فلترة حسب السعر
        if (!empty($filters['min_price'])) {
            $sql .= " AND price >= ?";
            $params[] = $filters['min_price'];
        }
        
        if (!empty($filters['max_price'])) {
            $sql .= " AND price <= ?";
            $params[] = $filters['max_price'];
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * تحديث بيانات السيارة
     */
    public function update($id, $data) {
        $fields = [];
        $values = [];
        
        $allowedFields = [
            'name', 'model', 'year', 'color', 'mileage', 'description', 
            'features', 'price', 'rental_price_per_day', 'type', 'status', 'image'
        ];
        
        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $fields[] = "$key = ?";
                
                // تنظيف البيانات
                if ($value === '' && in_array($key, ['year', 'rental_price_per_day', 'description', 'features'])) {
                    $value = null;
                }
                if ($key === 'mileage' && $value === '') {
                    $value = 0;
                }
                
                $values[] = $value;
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $values[] = $id;
        $sql = "UPDATE cars SET " . implode(', ', $fields) . " WHERE id = ?";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }
    
    /**
     * حذف سيارة
     */
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM cars WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * تحديث حالة السيارة
     */
    public function updateStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE cars SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
    
    /**
     * عدد السيارات
     */
    public function count($status = null) {
        if ($status) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM cars WHERE status = ?");
            $stmt->execute([$status]);
        } else {
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM cars");
        }
        return $stmt->fetchColumn();
    }
    
    /**
     * إضافة صورة للسيارة
     */
    public function addImage($carId, $filename, $isPrimary = false) {
        $stmt = $this->pdo->prepare("
            INSERT INTO car_images (car_id, filename, is_primary) 
            VALUES (?, ?, ?)
        ");
        return $stmt->execute([$carId, $filename, $isPrimary]);
    }
    
    /**
     * الحصول على صور السيارة
     */
    public function getImages($carId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM car_images 
            WHERE car_id = ? 
            ORDER BY is_primary DESC, created_at ASC
        ");
        $stmt->execute([$carId]);
        return $stmt->fetchAll();
    }
    
    /**
     * حذف صورة
     */
    public function deleteImage($imageId) {
        $stmt = $this->pdo->prepare("DELETE FROM car_images WHERE id = ?");
        return $stmt->execute([$imageId]);
    }
}
