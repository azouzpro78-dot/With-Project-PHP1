<?php
echo "====================================\n";
echo "جاري إنشاء قاعدة البيانات...\n";
echo "Creating Database...\n";
echo "====================================\n\n";

// إعدادات الاتصال
$host = 'localhost';
$user = 'root';
$pass = 'sqllogin'; // كلمة المرور الافتراضية في Herd

try {
    // 1. الاتصال بالسيرفر فقط (بدون تحديد قاعدة البيانات)
    echo "[1/4] الاتصال بخادم MySQL...\n";
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 2. قراءة ملف SQL
    echo "[2/4] قراءة ملف SQL...\n";
    $sqlFile = __DIR__ . '/Car_Company_Enhanced.sql';
    if (!file_exists($sqlFile)) {
        die("خطأ: ملف قاعدة البيانات غير موجود: $sqlFile\n");
    }
    $sql = file_get_contents($sqlFile);
    
    // 3. تنفيذ الأوامر
    echo "[3/4] تنفيذ الأوامر (قد يستغرق لحظات)...\n";
    $pdo->exec($sql);
    
    echo "\n[4/4] ✅ تم إنشاء قاعدة البيانات 'car_company' بنجاح!\n";
    echo "====================================\n";
    echo "المستخدمين:\n";
    echo "- Admin: admin@company.com / admin123\n";
    echo "- User: user@example.com / user123\n";
    echo "====================================\n";

} catch (PDOException $e) {
    echo "\n❌ حدث خطأ:\n";
    echo $e->getMessage() . "\n";
    echo "------------------------------------\n";
    echo "تأكد أن:\n";
    echo "1. سيرفر Herd يعمل\n";
    echo "2. كلمة المرور هي 'sqllogin' (الافتراضية)\n";
}
?>
