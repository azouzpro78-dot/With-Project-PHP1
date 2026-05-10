<?php
session_start();

// مدة الجلسة بالثواني (مثلاً 30 دقيقة)
$session_timeout = 30 * 60;

// تحقق إذا كان المستخدم مسجل الدخول
if(isset($_SESSION['last_activity'])){
    if(time() - $_SESSION['last_activity'] > $session_timeout){
        // انتهاء الجلسة
        session_unset();
        session_destroy();
        header("Location: login.php?expired=1");
        exit();
    }
}

// تحديث آخر نشاط
$_SESSION['last_activity'] = time();
?>
