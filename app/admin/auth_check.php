<?php
if (session_status() === PHP_SESSION_NONE) {
    // تعيين مسار الكوكيز إلى الجذر لضمان مشاركتها بين admin و user
    session_set_cookie_params(0, '/');
    session_start();
}

require_once __DIR__ . '/../Helpers/Response.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    Response::redirect('../user/login.php', 'يجب تسجيل الدخول أولاً', 'danger');
}

// التحقق من الصلاحية (Admin)
// نفترض أن الدور مخزن في الجلسة، وإلا يجب جلبه من قاعدة البيانات
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // محاولة التحقق من قاعدة البيانات إذا لم تكن في الجلسة (للتأكد)
    require_once __DIR__ . '/../../config/db.php';
    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user || $user['role'] !== 'admin') {
        Response::redirect('../user/home.php', 'ليس لديك صلاحية الوصول لهذه الصفحة', 'danger');
    }
    
    // تحديث الجلسة
    $_SESSION['role'] = 'admin';
}
?>
