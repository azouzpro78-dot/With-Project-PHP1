<?php
/**
 * Assign Real Images to Cars
 * يقوم هذا السكربت بتعيين الصور الحقيقية الموجودة في مجلد Uploads إلى السيارات في قاعدة البيانات
 */

require_once __DIR__ . '/config/db.php';

// مسار الصور
$uploadsDir = __DIR__ . '/assets/uploads';

// الحصول على جميع ملفات الصور (jpg, jpeg, png)
$images = glob($uploadsDir . '/*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE);

if (empty($images)) {
    die("❌ لم يتم العثور على صور في المجلد $uploadsDir");
}

// تنظيف المسارات للحصول على اسم الملف فقط
$imageFiles = array_map('basename', $images);
// إزالة الصور الافتراضية إذا كنت لا تريدها (اختياري)
$imageFiles = array_filter($imageFiles, function($img) {
    return $img !== 'default-car.jpg' && strpos($img, 'default') === false;
});
// إعادة ترتيب الفهارس
$imageFiles = array_values($imageFiles);

if (empty($imageFiles)) {
    die("❌ لا توجد صور صالحة للاستخدام.");
}

echo "تم العثور على " . count($imageFiles) . " صورة.<br>";

// جلب جميع السيارات
$stmt = $pdo->query("SELECT id, name FROM cars");
$cars = $stmt->fetchAll();

if (empty($cars)) {
    die("❌ لا توجد سيارات في قاعدة البيانات.");
}

echo "تم العثور على " . count($cars) . " سيارة.<br>";

$imgIndex = 0;
$count = count($imageFiles);

foreach ($cars as $car) {
    // اختيار صورة بالترتيب (تدوير)
    $selectedImage = $imageFiles[$imgIndex % $count];
    
    // تحديث السيارة
    $updateStmt = $pdo->prepare("UPDATE cars SET image = ? WHERE id = ?");
    $updateStmt->execute([$selectedImage, $car['id']]);
    
    echo "✅ تم تحديث السيارة: {$car['name']} -> الصورة: $selectedImage<br>";
    
    $imgIndex++;
}

echo "<hr><h3>🎉 تم تحديث جميع صور السيارات بنجاح!</h3>";
echo "<a href='app/user/home.php'>الذهاب للمتجر</a>";
