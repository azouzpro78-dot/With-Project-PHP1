<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Models/Car.php';
require_once __DIR__ . '/../Helpers/Response.php';
require_once __DIR__ . '/../Helpers/Security.php';

$carModel = new Car($pdo);
$car = null;
$isEdit = false;

// التحقق مما إذا كان تعديل
if (isset($_GET['id'])) {
    $car = $carModel->findById($_GET['id']);
    if (!$car) {
        Response::redirect('cars.php', 'السيارة غير موجودة', 'danger');
    }
    $isEdit = true;
}

// معالجة الطلب
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // التحقق من CSRF (مبسط هنا، يمكن تحسينه بإضافة Security::verifyCSRFToken)
    
    // تنظيف البيانات
    $name = trim($_POST['name']);
    $model = trim($_POST['model']);
    $year = !empty($_POST['year']) ? trim($_POST['year']) : null;
    $color = !empty($_POST['color']) ? trim($_POST['color']) : null;
    $mileage = !empty($_POST['mileage']) ? trim($_POST['mileage']) : 0;
    
    // معالجة الأسعار - تحويل السلاسل الفارغة إلى NULL
    $price = trim($_POST['price']); // السعر مطلوب
    $rentalPrice = !empty($_POST['rental_price_per_day']) ? trim($_POST['rental_price_per_day']) : null;
    
    $data = [
        'name' => $name,
        'model' => $model,
        'year' => $year,
        'color' => $color,
        'mileage' => $mileage,
        'price' => $price,
        'rental_price_per_day' => $rentalPrice,
        'type' => $_POST['type'],
        'status' => $_POST['status'],
        'description' => trim($_POST['description'])
    ];
    
    // معالجة الصورة
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $newFilename = uniqid('car_') . '.' . $ext;
            $uploadPath = __DIR__ . '/../../assets/uploads/' . $newFilename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                $data['image'] = $newFilename;
            }
        }
    }
    
    if ($isEdit) {
        // إذا لم يتم رفع صورة جديدة، نحتفظ بالقديمة
        if (!isset($data['image'])) {
            $data['image'] = $car['image'];
        }
        
        $carModel->update($car['id'], $data);
        Response::redirect('cars.php', 'تم تحديث بيانات السيارة بنجاح', 'success');
    } else {
        $carModel->create($data);
        Response::redirect('cars.php', 'تم إضافة السيارة بنجاح', 'success');
    }
}

require_once __DIR__ . '/layout/header.php';
?>

<div style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <a href="cars.php" class="btn btn-outline">⬅️ عودة</a>
        <h1 style="font-size: 1.8rem; margin: 0;"><?php echo $isEdit ? 'تعديل سيارة' : 'إضافة سيارة جديدة'; ?></h1>
    </div>

    <div class="card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: var(--shadow-md);">
        <form method="POST" enctype="multipart/form-data">
            
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">اسم السيارة</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $car['name'] ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">الموديل</label>
                    <input type="text" name="model" class="form-control" value="<?php echo $car['model'] ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">سنة الصنع</label>
                    <input type="number" name="year" class="form-control" value="<?php echo $car['year'] ?? date('Y'); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">اللون</label>
                    <input type="text" name="color" class="form-control" value="<?php echo $car['color'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">السعر (بيع)</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $car['price'] ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">سعر الإيجار (يومي)</label>
                    <input type="number" step="0.01" name="rental_price_per_day" class="form-control" value="<?php echo $car['rental_price_per_day'] ?? ''; ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">المسافة المقطوعة (كم)</label>
                    <input type="number" name="mileage" class="form-control" value="<?php echo $car['mileage'] ?? 0; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">نوع العرض</label>
                    <select name="type" class="form-control">
                        <option value="sale" <?php echo ($car['type'] ?? '') == 'sale' ? 'selected' : ''; ?>>بيع فقط</option>
                        <option value="rent" <?php echo ($car['type'] ?? '') == 'rent' ? 'selected' : ''; ?>>إيجار فقط</option>
                        <option value="both" <?php echo ($car['type'] ?? '') == 'both' ? 'selected' : ''; ?>>بيع وإيجار</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">الحالة</label>
                    <select name="status" class="form-control">
                        <option value="available" <?php echo ($car['status'] ?? '') == 'available' ? 'selected' : ''; ?>>متاح</option>
                        <option value="sold" <?php echo ($car['status'] ?? '') == 'sold' ? 'selected' : ''; ?>>مباع</option>
                        <option value="rented" <?php echo ($car['status'] ?? '') == 'rented' ? 'selected' : ''; ?>>مؤجر</option>
                        <option value="maintenance" <?php echo ($car['status'] ?? '') == 'maintenance' ? 'selected' : ''; ?>>صيانة</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">صورة السيارة</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if ($isEdit && $car['image']): ?>
                        <div style="margin-top: 10px;">
                            <img src="../../assets/uploads/<?php echo htmlspecialchars($car['image']); ?>" width="100" style="border-radius: 4px;">
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">الوصف</label>
                <textarea name="description" class="form-control" rows="4"><?php echo $car['description'] ?? ''; ?></textarea>
            </div>

            <div style="margin-top: 30px; text-align: left;">
                <button type="submit" class="btn btn-primary">
                    <?php echo $isEdit ? '💾 حفظ التعديلات' : '➕ إضافة السيارة'; ?>
                </button>
            </div>
            
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
