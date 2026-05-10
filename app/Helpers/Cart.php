<?php
/**
 * Cart Helper
 * إدارة سلة المشتريات (شراء وتأجير)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Cart {
    
    // إضافة عنصر للسلة
    public static function add($id, $type, $price, $name, $image, $days = 1) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        // مفتاح فريد للمنتج (يعتمد على النوع والسيارة)
        $key = $type . '_' . $id;
        
        if (isset($_SESSION['cart'][$key])) {
            // إذا كان موجوداً، نكتفي بتحديثه (للسيارات عادة قطعة واحدة، لكن يمكن التعديل)
            return false; // السيارة موجودة بالفعل
        }
        
        $_SESSION['cart'][$key] = [
            'id' => $id,
            'type' => $type, // 'sale' or 'rent'
            'price' => $price,
            'name' => $name,
            'image' => $image,
            'days' => $days,
            'total' => ($type === 'rent') ? ($price * $days) : $price
        ];
        
        return true;
    }
    
    // حذف عنصر
    public static function remove($key) {
        if (isset($_SESSION['cart'][$key])) {
            unset($_SESSION['cart'][$key]);
            return true;
        }
        return false;
    }
    
    // تفريغ السلة
    public static function clear() {
        $_SESSION['cart'] = [];
    }
    
    // الحصول على المحتوى
    public static function getItems() {
        return $_SESSION['cart'] ?? [];
    }
    
    // حساب المجموع الكلي
    public static function getTotal() {
        $total = 0;
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $total += $item['total'];
            }
        }
        return $total;
    }
    
    // عدد العناصر
    public static function count() {
        return isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
    }
}
