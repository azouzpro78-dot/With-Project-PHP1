<?php
/**
 * API EndPoint - Toggle Favorite
 */
session_start();

require_once __DIR__ . '/../../../config/db.php';
require_once __DIR__ . '/../../Models/Favorite.php';
require_once __DIR__ . '/../../Helpers/Response.php';

// تعيين نوع المحتوى JSON
header('Content-Type: application/json');

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'يجب تسجيل الدخول أولاً']);
    exit;
}

// قراءة البيانات من الطلب
$input = json_decode(file_get_contents('php://input'), true);
$carId = $input['car_id'] ?? null;

if (!$carId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'معرف السيارة مفقود']);
    exit;
}

try {
    $favoriteModel = new Favorite($pdo);
    $action = $favoriteModel->toggle($_SESSION['user_id'], $carId);
    
    echo json_encode([
        'success' => true,
        'action' => $action,
        'message' => ($action === 'added') ? 'تمت الإضافة للمفضلة' : 'تم الحذف من المفضلة'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'حدث خطأ في الخادم']);
}
