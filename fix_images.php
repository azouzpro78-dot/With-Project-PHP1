<?php
/**
 * أداة إصلاح الصور
 * تقوم بإنشاء صور افتراضية للسيارات المفقودة
 */

$targetDir = __DIR__ . '/assets/uploads/';

// التأكد من وجود المجلد
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// قائمة الصور المطلوبة حسب قاعدة البيانات
$images = [
    'default-car.jpg' => 'Default Car',
    'camry-2024.jpg'  => 'Toyota Camry 2024',
    'accord-2023.jpg' => 'Honda Accord 2023',
    'bmw-x5.jpg'      => 'BMW X5 2024',
    'mercedes-c.jpg'  => 'Mercedes C-Class',
    'patrol-2024.jpg' => 'Nissan Patrol'
];

echo "<h1>جاري إصلاح الصور...</h1>";

foreach ($images as $filename => $text) {
    $filepath = $targetDir . $filename;
    
    if (file_exists($filepath)) {
        echo "✅ الصورة موجودة: $filename<br>";
        continue;
    }
    
    // إنشاء صورة
    $width = 800;
    $height = 600;
    $image = imagecreatetruecolor($width, $height);
    
    // ألوان
    $bg = imagecolorallocate($image, 240, 240, 240); // رمادي فاتح
    $textColor = imagecolorallocate($image, 50, 50, 50); // رمادي غامق
    $stripeColor = imagecolorallocate($image, 100, 100, 255); // أزرق
    
    // تعبئة الخلفية
    imagefilledrectangle($image, 0, 0, $width, $height, $bg);
    
    // رسم شريط جمالي
    imagefilledrectangle($image, 0, 550, $width, 600, $stripeColor);
    
    // إضافة النص (ببساطة باستخدام imagestring لأن الخطوط قد لا تكون متوفرة)
    // لتكاليف الخط أكبر، سنستخدم imagestring ونكبره برسمه عدة مرات أو نكتفي بالوسط
    $fontSize = 5; // أكبر حجم مدمج (1-5)
    $fontWidth = imagefontwidth($fontSize);
    $fontHeight = imagefontheight($fontSize);
    
    $x = ($width - (strlen($text) * $fontWidth)) / 2;
    $y = ($height - $fontHeight) / 2;
    
    imagestring($image, $fontSize, $x, $y, $text, $textColor);
    imagestring($image, $fontSize, $x+1, $y, $text, $textColor); // تأثير bold بسيط
    
    // حفظ الصورة
    if (imagejpeg($image, $filepath, 90)) {
        echo "✅ تم إنشاء: $filename<br>";
    } else {
        echo "❌ فشل إنشاء: $filename<br>";
    }
    
    imagedestroy($image);
}

echo "<hr>";
echo "<h3>تم الانتهاء! حاول تحديث الصفحة الرئيسية الآن.</h3>";
echo "<a href='index.php'>الذهاب للصفحة الرئيسية</a>";
?>
