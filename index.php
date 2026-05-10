<?php
// منع التخزين المؤقت للمتصفح لتجنب مشاكل التوجيه القديمة
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// استدعاء الجلسة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// تحديد المسار الأساسي (اختياري، للمساعدة في التوجيه)
$basePath = ''; 

// إذا كانت الجلسة موجودة، تحقق الدور
if(isset($_SESSION['user_id']) && isset($_SESSION['role'])){
    if($_SESSION['role'] === 'admin'){
        header("Location: app/admin/dashboard.php");
        exit();
    } else {
        header("Location: app/user/home.php");
        exit();
    }
} else {
    // إذا لم يكن مسجل الدخول → توجيه لتسجيل الدخول
    header("Location: app/user/login.php");
    exit();
}
