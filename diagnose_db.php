<?php
echo "برنامج تشخيص وفحص الاتصال بقاعدة البيانات\n";
echo "-----------------------------------------\n";

$hosts = ['127.0.0.1', 'localhost'];
$users = ['root', 'admin'];
$passwords = ['Azouz779149654', 'root', 'sqllogin', '123456', 'password'];
$ports = [3306, 3307, 3308, 8889]; // 8889 هو الافتراضي لـ MAMP أحياناً

foreach ($hosts as $host) {
    foreach ($ports as $port) {
        foreach ($users as $user) {
            foreach ($passwords as $pass) {
                // عرض التسمية النصية لكلمة المرور
                $passLabel = ($pass === '') ? '(empty)' : $pass;
                
                try {
                    // Timeout قصير لتسريع الفحص
                    $dsn = "mysql:host=$host;port=$port;connect_timeout=1";
                    $pdo = new PDO($dsn, $user, $pass);
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    
                    echo "\n✅✅✅ تم العثور على اتصال ناجح! ✅✅✅\n";
                    echo "Host: $host\n";
                    echo "Port: $port\n";
                    echo "User: $user\n";
                    echo "Pass: $passLabel\n";
                    
                    // محاولة إنشاء القاعدة الآن فوراً
                    echo "\n>> جاري إنشاء قاعدة البيانات...\n";
                    $sqlFile = __DIR__ . '/Car_Company_Enhanced.sql';
                    $sql = file_get_contents($sqlFile);
                    $pdo->exec($sql);
                    echo ">> تم تنفيذ ملف SQL بنجاح!\n";
                    
                    // تحديث ملف الإعدادات
                    $configFile = __DIR__ . '/config/db.php';
                    if (file_exists($configFile)) {
                        $content = file_get_contents($configFile);
                        $content = preg_replace("/host\s*=\s*'.*?'/", "host = '$host'", $content);
                        $content = preg_replace("/user\s*=\s*'.*?'/", "user = '$user'", $content);
                        $content = preg_replace("/pass\s*=\s*'.*?'/", "pass = '$pass'", $content);
                        // إضافة المنفذ إذا لم يكن 3306
                        if ($port != 3306) {
                            $content = str_replace("\$dsn = \"mysql:host=\$host;dbname=\$db;charset=\$charset\";", 
                                                 "\$dsn = \"mysql:host=\$host;port=$port;dbname=\$db;charset=\$charset\";", $content);
                        }
                        file_put_contents($configFile, $content);
                        echo ">> تم تحديث ملف الإعدادات config/db.php\n";
                    }
                    
                    exit(0); // نجاح وخروج
                    
                } catch (PDOException $e) {
                    // فشل، استمر في المحاولة
                    // echo ".";
                }
            }
        }
    }
}

echo "\n\n❌ للأسف، لم نتمكن من الاتصال بأي إعدادات شائعة.\n";
echo "تأكد أن MySQL يعمل فعلياً.\n";
?>
