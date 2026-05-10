<?php
/**
 * Favorite Model
 * التعامل مع المفضلة
 */

require_once __DIR__ . '/../../config/db.php';

class Favorite {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * تبديل حالة المفضلة (إضافة/حذف)
     * @return string 'added' or 'removed'
     */
    public function toggle($userId, $carId) {
        // التحقق مما إذا كانت موجودة
        if ($this->isFavorite($userId, $carId)) {
            $this->remove($userId, $carId);
            return 'removed';
        } else {
            $this->add($userId, $carId);
            return 'added';
        }
    }
    
    /**
     * إضافة للمفضلة
     */
    public function add($userId, $carId) {
        $stmt = $this->pdo->prepare("INSERT IGNORE INTO favorites (user_id, car_id) VALUES (?, ?)");
        return $stmt->execute([$userId, $carId]);
    }
    
    /**
     * حذف من المفضلة
     */
    public function remove($userId, $carId) {
        $stmt = $this->pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND car_id = ?");
        return $stmt->execute([$userId, $carId]);
    }
    
    /**
     * هل السيارة في المفضلة؟
     */
    public function isFavorite($userId, $carId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM favorites WHERE user_id = ? AND car_id = ?");
        $stmt->execute([$userId, $carId]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * الحصول على مفضلة المستخدم
     */
    public function getUserFavorites($userId) {
        $stmt = $this->pdo->prepare("
            SELECT c.*, f.created_at as favorited_at 
            FROM cars c 
            JOIN favorites f ON c.id = f.car_id 
            WHERE f.user_id = ? 
            ORDER BY f.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * الحصول على معرفات السيارات المفضلة للمستخدم (مصفوفة)
     * مفيد لتظليل زر القلب في الواجهة
     */
    public function getUserFavoriteIds($userId) {
        $stmt = $this->pdo->prepare("SELECT car_id FROM favorites WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
