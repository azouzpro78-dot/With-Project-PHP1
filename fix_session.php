<?php
/**
 * أداة إعادة تعيين الجلسة
 * استخدم هذا الملف إذا واجهت مشكلة "Too many redirects"
 */

session_start();

// تفريغ الجلسة
$_SESSION = array();

// حذف الكوكيز الخاصة بالجلسة
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// تدمير الجلسة
session_destroy();

echo "<h1>تم إعادة تعيين الجلسة بنجاح ✅</h1>";
echo "<p>سيتم توجيهك للصفحة الرئيسية خلال 3 ثواني...</p>";
echo "<meta http-equiv='refresh' content='3;url=index.php'>";
echo "<br><a href='index.php'>الذهاب للصفحة الرئيسية الآن</a>";
?>
