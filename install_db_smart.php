<?php
echo "====================================\n";
echo "جاري محاولة الاتصال وإنشاء قاعدة البيانات...\n";
echo "====================================\n\n";

$host = 'localhost';
$user = 'root';
// قائمة بكلمات المرور المحتملة: فارغة، sqllogin، root، password
$passwords = ['', 'sqllogin', 'root', 'password'];
$connected = false;
$pdo = null;

foreach ($passwords as $pass) {
    try {
        echo "محاولة الاتصال بكلمة مرور: " . ($pass === '' ? '(بدون)' : $pass) . "... ";
        $pdo = new PDO("mysql:host=$host", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "✅ نجح الاتصال!\n";
        $connected = true;
        
        // تحديث ملف الإعدادات بكلمة المرور الصحيحة
        if ($pass !== 'sqllogin') { // إذا كانت مختلفة عن المكتوب حالياً
             echo "تحديث ملف config/db.php بكلمة المرور الصحيحة...\n";
             $configFile = __DIR__ . '/config/db.php';
             if (file_exists($configFile)) {
                 $content = file_get_contents($configFile);
                 $content = str_replace("\$pass = 'sqllogin';", "\$pass = '$pass';", $content);
                 file_put_contents($configFile, $content);
             }
        }
        
        break;
    } catch (PDOException $e) {
        echo "❌ فشل\n";
    }
}

if (!$connected) {
    die("\n❌ فشل الاتصال بجميع كلمات المرور المحتملة.\n");
}

try {
    // 2. قراءة وتنفيذ ملف SQL
    echo "\nجاري إنشاء الجداول من Car_Company_Enhanced.sql...\n";
    $sqlFile = __DIR__ . '/Car_Company_Enhanced.sql';
    if (!file_exists($sqlFile)) {
        die("ملف SQL غير موجود!\n");
    }
    
    $sql = file_get_contents($sqlFile);
    $pdo->exec($sql);
    
    echo "\n✅✅ تم إنشاء قاعدة البيانات car_company وتعبئتها بنجاح!\n";
    
} catch (PDOException $e) {
    echo "\n❌ حدث خطأ أثناء تنفيذ الاستعلامات:\n" . $e->getMessage() . "\n";
}
?>
