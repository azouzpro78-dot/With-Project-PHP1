<?php
print"جاري التحميل";
session_start();
require_once '../../config/db.php';
// حماية الوصول للـ Admin فقط
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    die("❌ غير مسموح لك بالوصول لهذا السكربت");}
$cars = [// مصفوفة السيارات مع روابط الصور
    ['name'=>'Toyota Camry','model'=>'2022','price'=>25000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/9/93/2018_Toyota_Camry_%28ASV70R%29_RSX_sedan_%282018-11-12%29_01.jpg/2560px-2018_Toyota_Camry_%28ASV70R%29_RSX_sedan_%282018-11-12%29_01.jpg'],
    ['name'=>'Honda Civic','model'=>'2021','price'=>19000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/2/25/2019_Honda_Civic_1.0_Front.jpg/2560px-2019_Honda_Civic_1.0_Front.jpg'],
    ['name'=>'Ford Mustang','model'=>'2023','price'=>45000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0c/2018_Ford_Mustang_GT_5.0.jpg/2560px-2018_Ford_Mustang_GT_5.0.jpg'],
    ['name'=>'Chevrolet Corvette','model'=>'2023','price'=>65000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e8/2019_Chevrolet_Corvette_Stingray.jpg/2560px-2019_Chevrolet_Corvette_Stingray.jpg'],
    ['name'=>'BMW M3','model'=>'2023','price'=>70000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/b/b0/2021_BMW_M3_Competition_fq08_02.jpg/2560px-2021_BMW_M3_Competition_fq08_02.jpg'],
    ['name'=>'Audi R8','model'=>'2022','price'=>140000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6f/2020_Audi_R8_V10.jpg/2560px-2020_Audi_R8_V10.jpg'],
    ['name'=>'Mercedes-Benz S-Class','model'=>'2023','price'=>110000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/3/30/2021_Mercedes-Benz_S_500_%28V223%29.jpg/2560px-2021_Mercedes-Benz_S_500_%28V223%29.jpg'],
    ['name'=>'Lexus RX','model'=>'2022','price'=>45000,'type'=>'rent','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/5/56/2016_Lexus_RX_350_F_Sport.jpg/2560px-2016_Lexus_RX_350_F_Sport.jpg'],
    ['name'=>'Jeep Wrangler','model'=>'2023','price'=>38000,'type'=>'rent','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/2018_Jeep_Wrangler_Unlimited_Sahara.jpg/2560px-2018_Jeep_Wrangler_Unlimited_Sahara.jpg'],
    ['name'=>'Tesla Model S','model'=>'2023','price'=>90000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e6/Tesla_Model_S_02_2013.jpg/2560px-Tesla_Model_S_02_2013.jpg'],
    ['name'=>'Porsche 911','model'=>'2023','price'=>120000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/9/92/2019_Porsche_911_Carrera_S.jpg/2560px-2019_Porsche_911_Carrera_S.jpg'],
    ['name'=>'Nissan GT-R','model'=>'2023','price'=>115000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/1/10/2018_Nissan_GT-R.jpg/2560px-2018_Nissan_GT-R.jpg'],
    ['name'=>'Volkswagen Golf','model'=>'2021','price'=>22000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0f/2018_Volkswagen_Golf_1.5_TSI.jpg/2560px-2018_Volkswagen_Golf_1.5_TSI.jpg'],
    ['name'=>'Hyundai Elantra','model'=>'2021','price'=>20000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/d/d9/2021_Hyundai_Elantra_Sport.jpg/2560px-2021_Hyundai_Elantra_Sport.jpg'],
    ['name'=>'Mazda CX-5','model'=>'2022','price'=>28000,'type'=>'rent','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/1/15/2018_Mazda_CX-5_%28KF2W%29.jpg/2560px-2018_Mazda_CX-5_%28KF2W%29.jpg'],
    ['name'=>'Kia Sportage','model'=>'2022','price'=>27000,'type'=>'rent','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/7/7e/2022_Kia_Sportage.jpg/2560px-2022_Kia_Sportage.jpg'],
    ['name'=>'Ford Explorer','model'=>'2022','price'=>35000,'type'=>'rent','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/6/65/2020_Ford_Explorer_ST_Line.jpg/2560px-2020_Ford_Explorer_ST_Line.jpg'],
    ['name'=>'Subaru Outback','model'=>'2021','price'=>31000,'type'=>'rent','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/7/75/2020_Subaru_Outback.jpg/2560px-2020_Subaru_Outback.jpg'],
    ['name'=>'Honda Accord','model'=>'2021','price'=>23000,'type'=>'sale','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6a/2018_Honda_Accord_Sport_2.0T.jpg/2560px-2018_Honda_Accord_Sport_2.0T.jpg'],
    ['name'=>'Chevrolet Tahoe','model'=>'2023','price'=>48000,'type'=>'rent','image_url'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/2/2d/2021_Chevrolet_Tahoe_Premier.jpg/2560px-2021_Chevrolet_Tahoe_Premier.jpg']
];
// مجلد رفع الصور
$upload_dir = __DIR__ . '/../../assets/uploads/';
if(!file_exists($upload_dir)){
    mkdir($upload_dir, 0755, true);
}
// تحميل الصور وربطها بالسيارات
foreach($cars as $car){
    $image_name = basename($car['image_url']);
    $image_path = $upload_dir . $image_name;
 // تحميل الصورة من الإنترنت
    if(!file_exists($image_path)){
        file_put_contents($image_path, file_get_contents($car['image_url']));
    }
// تحقق إذا السيارة موجودة مسبقًا
    $stmt_check = $pdo->prepare("SELECT * FROM cars WHERE name=? AND model=?");
    $stmt_check->execute([$car['name'], $car['model']]);
    if(!$stmt_check->fetch()){
        // إدراج سيارة جديدة
        $stmt = $pdo->prepare("INSERT INTO cars (name, model, price, type, status, image) VALUES (?, ?, ?, ?, 'available', ?)");
        $stmt->execute([$car['name'], $car['model'], $car['price'], $car['type'], $image_name]);
    } else {
        // تحديث الصورة فقط
        $stmt = $pdo->prepare("UPDATE cars SET image=? WHERE name=? AND model=?");
        $stmt->execute([$image_name, $car['name'], $car['model']]);
    }}
echo "✅ تم تحميل وتنزيل جميع السيارات مع الصور بنجاح!";
