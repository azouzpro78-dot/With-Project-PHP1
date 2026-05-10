<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>تشخيص الأخطاء (Debug Tool)</h1>";
echo "<hr>";

// 1. فحص PHP ومسارات
echo "<h3>1. معلومات النظام</h3>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Current File: " . __DIR__ . "<br>";

// 2. فحص الجلسات
echo "<h3>2. فحص الجلسات</h3>";
session_start();
echo "Session Status: Active<br>";
echo "Session ID: " . session_id() . "<br>";
echo "Cookie Path: " . ini_get('session.cookie_path') . "<br>";
echo "Session Variables:<pre>";
print_r($_SESSION);
echo "</pre>";

// 3. فحص قاعدة البيانات
echo "<h3>3. فحص قاعدة البيانات</h3>";
try {
    require_once 'config/db.php';
    echo "✅ ملف config/db.php تم تحميله بنجاح<br>";
    
    if (isset($pdo)) {
        echo "✅ كائن PDO موجود<br>";
        $stmt = $pdo->query("SELECT COUNT(*) FROM cars");
        echo "✅ الاتصال ناجح! عدد السيارات: " . $stmt->fetchColumn() . "<br>";
        
        // فحص الصور في القاعدة
        echo "<h4>الصور في قاعدة البيانات:</h4><pre>";
        $images = $pdo->query("SELECT name, image FROM cars LIMIT 5")->fetchAll();
        print_r($images);
        echo "</pre>";
        
    } else {
        echo "❌ كائن PDO غير موجود!<br>";
    }
} catch (Exception $e) {
    echo "❌ خطأ في الاتصال: " . $e->getMessage() . "<br>";
}

// 4. فحص ملفات الصور
echo "<h3>4. فحص ملفات الصور</h3>";
$uploadDir = __DIR__ . '/assets/uploads/';
echo "مسار الصور المتوقع: $uploadDir<br>";
if (is_dir($uploadDir)) {
    echo "✅ المجلد موجود<br>";
    $files = scandir($uploadDir);
    echo "الملفات الموجودة:<pre>";
    print_r($files);
    echo "</pre>";
} else {
    echo "❌ المجلد غير موجود!<br>";
}

echo "<hr>";
echo "<a href='index.php'>حاول الذهاب للصفحة الرئيسية</a>";
?>
