<?php
/**
 * صفحة اختبار بسيطة جداً
 * بدون جلسات معقدة ولا توجيهات
 */

require_once 'config/db.php';

// جلب السيارات
try {
    $stmt = $pdo->query("SELECT * FROM cars");
    $cars = $stmt->fetchAll();
} catch (PDOException $e) {
    die("خطأ في قاعدة البيانات: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <title>صفحة اختبار</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .car-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .car-card { background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .car-img { width: 100%; height: 200px; object-fit: cover; border-radius: 4px; background: #eee; }
        .status { padding: 5px; border-radius: 4px; display: inline-block; margin-top: 10px; font-size: 0.8em; }
        .ok { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <h1>🚗 صفحة الاختبار المباشر</h1>
    <p>إذا كنت ترى هذه الصفحة، فهذا يعني أن السيرفر وقاعدة البيانات يعملان بنجاح.</p>
    
    <div class="car-grid">
        <?php foreach ($cars as $car): ?>
            <div class="car-card">
                <?php 
                $imgName = htmlspecialchars($car['image']);
                $imgPath = "assets/uploads/$imgName";
                ?>
                <img src="<?php echo $imgPath; ?>" alt="<?php echo $car['name']; ?>" class="car-img">
                
                <h3><?php echo htmlspecialchars($car['name']); ?></h3>
                <p>السعر: <?php echo number_format($car['price']); ?> ريال</p>
                
                <div class="status <?php echo file_exists($imgPath) ? 'ok' : 'error'; ?>">
                    ملف الصورة: <?php echo file_exists($imgPath) ? '✅ موجود' : '❌ مفقود'; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <hr>
    <h3>أدوات الإصلاح:</h3>
    <ul>
        <li><a href="fix_session.php">إصلاح مشكلة التوجيه المتكرر (Fix Redirect Loop)</a></li>
        <li><a href="fix_images.php">إصلاح الصور المفقودة (Fix Images)</a></li>
        <li><a href="index.php">العودة للموقع الرئيسي</a></li>
    </ul>
</body>
</html>
