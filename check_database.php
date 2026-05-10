<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فحص الاتصال بقاعدة البيانات</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 800px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2em;
        }
        
        .status {
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            font-size: 1.1em;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }
        
        .info {
            background: #d1ecf1;
            color: #0c5460;
            border: 2px solid #bee5eb;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        
        .info-label {
            font-weight: bold;
            color: #555;
        }
        
        .info-value {
            color: #333;
            background: #f8f9fa;
            padding: 8px 12px;
            border-radius: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
            text-align: right;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #667eea;
            color: white;
            font-weight: bold;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .icon {
            font-size: 3em;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 فحص الاتصال بقاعدة البيانات</h1>
        
        <?php
        // معلومات الاتصال
        $host = 'localhost';
        $dbname = 'car_company';
        $username = 'root';
        $password = 'Azouz779149654';
        
        try {
            // محاولة الاتصال
            $pdo = new PDO(
                "mysql:host=$host;charset=utf8mb4", 
                $username, 
                $password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            
            echo '<div class="status success">';
            echo '<div class="icon">✅</div>';
            echo '<strong>نجح الاتصال بـ MySQL!</strong><br>';
            echo 'تم الاتصال بخادم MySQL بنجاح';
            echo '</div>';
            
            // التحقق من وجود قاعدة البيانات
            $stmt = $pdo->query("SHOW DATABASES LIKE '$dbname'");
            $dbExists = $stmt->rowCount() > 0;
            
            if ($dbExists) {
                // الاتصال بقاعدة البيانات
                $pdo->exec("USE $dbname");
                
                echo '<div class="status success">';
                echo '<div class="icon">🎉</div>';
                echo '<strong>قاعدة البيانات موجودة وجاهزة!</strong><br>';
                echo "قاعدة البيانات '$dbname' موجودة ويمكن الوصول إليها";
                echo '</div>';
                
                // عرض معلومات القاعدة
                echo '<div class="info-grid">';
                echo '<div class="info-label">اسم القاعدة:</div>';
                echo '<div class="info-value">' . $dbname . '</div>';
                
                echo '<div class="info-label">المضيف:</div>';
                echo '<div class="info-value">' . $host . '</div>';
                
                echo '<div class="info-label">المستخدم:</div>';
                echo '<div class="info-value">' . $username . '</div>';
                
                // عدد الجداول
                $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
                echo '<div class="info-label">عدد الجداول:</div>';
                echo '<div class="info-value">' . count($tables) . '</div>';
                echo '</div>';
                
                // عرض الجداول
                if (!empty($tables)) {
                    echo '<h2 style="margin-top: 30px; color: #333;">📊 الجداول الموجودة:</h2>';
                    echo '<table>';
                    echo '<thead><tr><th>#</th><th>اسم الجدول</th><th>عدد السجلات</th></tr></thead>';
                    echo '<tbody>';
                    
                    foreach ($tables as $index => $table) {
                        $count = $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
                        echo '<tr>';
                        echo '<td>' . ($index + 1) . '</td>';
                        echo '<td>' . $table . '</td>';
                        echo '<td>' . $count . '</td>';
                        echo '</tr>';
                    }
                    
                    echo '</tbody></table>';
                }
                
                // عرض المستخدمين
                if (in_array('users', $tables)) {
                    $users = $pdo->query("SELECT id, name, email, role FROM users")->fetchAll();
                    if (!empty($users)) {
                        echo '<h2 style="margin-top: 30px; color: #333;">👥 المستخدمون:</h2>';
                        echo '<table>';
                        echo '<thead><tr><th>ID</th><th>الاسم</th><th>البريد</th><th>الدور</th></tr></thead>';
                        echo '<tbody>';
                        
                        foreach ($users as $user) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($user['id']) . '</td>';
                            echo '<td>' . htmlspecialchars($user['name']) . '</td>';
                            echo '<td>' . htmlspecialchars($user['email']) . '</td>';
                            echo '<td>' . htmlspecialchars($user['role']) . '</td>';
                            echo '</tr>';
                        }
                        
                        echo '</tbody></table>';
                    }
                }
                
            } else {
                echo '<div class="status error">';
                echo '<div class="icon">⚠️</div>';
                echo '<strong>قاعدة البيانات غير موجودة!</strong><br>';
                echo "قاعدة البيانات '$dbname' غير موجودة. يجب إنشاؤها أولاً.<br><br>";
                echo '<strong>الحل:</strong><br>';
                echo '1. قم بتشغيل ملف create_database.bat<br>';
                echo '2. أو استخدم سطر الأوامر لإنشاء القاعدة<br>';
                echo '3. راجع ملف DATABASE_SETUP.md للتعليمات';
                echo '</div>';
            }
            
        } catch (PDOException $e) {
            echo '<div class="status error">';
            echo '<div class="icon">❌</div>';
            echo '<strong>فشل الاتصال!</strong><br>';
            echo 'الخطأ: ' . htmlspecialchars($e->getMessage()) . '<br><br>';
            echo '<strong>الأسباب المحتملة:</strong><br>';
            echo '• MySQL غير مشغل<br>';
            echo '• اسم المستخدم أو كلمة المرور خاطئة<br>';
            echo '• المضيف (host) خاطئ<br>';
            echo '<br><strong>الحل:</strong><br>';
            echo '1. تأكد من تشغيل MySQL<br>';
            echo '2. تحقق من بيانات الاتصال في config/db.php<br>';
            echo '3. جرب تسجيل الدخول من سطر الأوامر:<br>';
            echo '<code style="background: #f8f9fa; padding: 5px 10px; display: inline-block; margin-top: 10px; border-radius: 5px;">';
            echo 'mysql -u root -psqllogin';
            echo '</code>';
            echo '</div>';
        }
        ?>
        
        <div style="text-align: center;">
            <a href="index.php" class="btn">العودة للصفحة الرئيسية</a>
        </div>
    </div>
</body>
</html>
