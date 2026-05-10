<?php
echo "====================================\n";
echo "جاري إنشاء قاعدة البيانات car_company...\n";
echo "Creating Database...\n";
echo "====================================\n\n";

// إعدادات الاتصال
$host = 'localhost';
$user = 'root';
$pass = 'Azouz779149654';

try {
    // 1. الاتصال بالسيرفر
    echo "[1/3] الاتصال بخادم MySQL...\n";
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 2. قراءة ملف SQL
    echo "[2/3] قراءة ملف SQL المحسن...\n";
    $sqlFile = __DIR__ . '/Car_Company_Enhanced.sql';
    if (!file_exists($sqlFile)) {
        die("خطأ: ملف قاعدة البيانات غير موجود: $sqlFile\n");
    }
    
    // قراءة الملف
    $sql = file_get_contents($sqlFile);
    
    // 3. تنفيذ الأوامر
    echo "[3/3] تنفيذ الأوامر (إنشاء الجداول والبيانات)...\n";
    
    // قد يكون الملف كبيراً، لذا ننفذه كأمر واحد (MySQL يمكنه التعامل مع ذلك عادة)
    // أو يمكن تقسيمه إذا لزم الأمر، لكن PDO->exec عادة تعمل جيداً مع السكربتات
    $pdo->exec($sql);
    
    echo "\n✅✅✅ تم إنشاء قاعدة البيانات بنجاح! ✅✅✅\n";
    echo "====================================\n";
    echo "تم تثبيت الجداول التالية:\n";
    
    // التحقق من الجداول
    $pdo->exec("USE car_company");
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $t) {
        echo "- $t\n";
    }
    
    echo "\nمعلومات الدخول الافتراضية:\n";
    echo "Admin: admin@company.com / admin123\n";
    
} catch (PDOException $e) {
    echo "\n❌ حدث خطأ:\n";
    echo $e->getMessage() . "\n";
}
?>
