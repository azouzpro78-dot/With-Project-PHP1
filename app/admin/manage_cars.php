<?php
/**
 * إدارة السيارات - CRUD كامل
 * مع رفع الصور والتحقق الكامل
 */

session_start();

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Helpers/Security.php';
require_once __DIR__ . '/../Helpers/Validation.php';
require_once __DIR__ . '/../Helpers/Response.php';
require_once __DIR__ . '/../Models/Car.php';

// التحقق من الصلاحيات
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    Response::redirect('../user/login.php', 'يجب تسجيل الدخول كمشرف', 'error');
}

$carModel = new Car($pdo);
$errors = [];
$message = '';
$action = $_GET['action'] ?? 'list';
$carId = $_GET['id'] ?? null;

// إضافة أو تعديل سيارة
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // التحقق من CSRF
    if (!isset($_POST['csrf_token']) || !Security::verifyCSRFToken($_POST['csrf_token'])) {
        Response::error('خطأ في التحقق من الأمان', null, 403);
    }
    
    $data = [
        'name' => Security::clean($_POST['name'] ?? ''),
        'model' => Security::clean($_POST['model'] ?? ''),
        'year' => $_POST['year'] ?? null,
        'color' => Security::clean($_POST['color'] ?? ''),
        'mileage' => $_POST['mileage'] ?? 0,
        'description' => Security::clean($_POST['description'] ?? ''),
        'features' => $_POST['features'] ?? null,
        'price' => $_POST['price'] ?? 0,
        'rental_price_per_day' => $_POST['rental_price_per_day'] ?? null,
        'type' => $_POST['type'] ?? 'sale',
        'status' => $_POST['status'] ?? 'available',
        'image' => 'default-car.jpg'
    ];
    
    // التحقق من البيانات
    $validator = new Validation();
    $validator->required('name', $data['name'], 'اسم السيارة');
    $validator->required('model', $data['model'], 'الموديل');
    $validator->required('price', $data['price'], 'السعر');
    $validator->numeric('price', $data['price'], 'السعر');
    
    if ($data['year']) {
        $validator->between('year', $data['year'], 1900, 2100, 'السنة');
    }
    
    $errors = $validator->getErrors();
    
    // التعامل مع رفع الصورة
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        if (Security::isValidImageFile($_FILES['image'])) {
            if (Security::isValidFileSize($_FILES['image']['size'], 5)) {
                $filename = Security::generateUniqueFilename($_FILES['image']['name']);
                $uploadPath = __DIR__ . '/../../assets/uploads/' . $filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $data['image'] = $filename;
                }
            } else {
                $errors['image'] = 'حجم الملف يجب ألا يتجاوز 5 ميجابايت';
            }
        } else {
            $errors['image'] = 'نوع الملف غير مدعوم (jpg, png, gif, webp فقط)';
        }
    } elseif ($action === 'add') {
        $data['image'] = 'default-car.jpg';
    } elseif ($action === 'edit' && $carId) {
        // الاحتفاظ بالصورة القديمة
        $oldCar = $carModel->findById($carId);
        $data['image'] = $oldCar['image'];
    }
    
    if (empty($errors)) {
        try {
            if ($action === 'add') {
                $newId = $carModel->create($data);
                if ($newId) {
                    Response::redirect('manage_cars.php', 'تم إضافة السيارة بنجاح', 'success');
                }
            } elseif ($action === 'edit' && $carId) {
                $success = $carModel->update($carId, $data);
                if ($success) {
                    Response::redirect('manage_cars.php', 'تم تحديث السيارة بنجاح', 'success');
                }
            }
        } catch (Exception $e) {
            $message = $e->getMessage();
        }
    }
}

// حذف سيارة
if ($action === 'delete' && $carId) {
    if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
        try {
            $carModel->delete($carId);
            Response::redirect('manage_cars.php', 'تم حذف السيارة بنجاح', 'success');
        } catch (Exception $e) {
            $message = $e->getMessage();
        }
    }
}

// جلب البيانات
if ($action === 'edit' && $carId) {
    $car = $carModel->findById($carId);
    if (!$car) {
        Response::redirect('manage_cars.php', 'السيارة غير موجودة', 'error');
    }
}

$allCars = $carModel->getAll();
$flashMessage = Response::getFlashMessage();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة السيارات - المشرف</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">🚗 شركة السيارات</div>
        <p style="color: var(--gray); font-size: var(--font-size-sm); margin: 0;">لوحة تحكم المشرف</p>
    </div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php">📊 الرئيسية</a></li>
        <li><a href="manage_cars.php" class="active">🚗 إدارة السيارات</a></li>
        <li><a href="manage_users.php">👥 إدارة المستخدمين</a></li>
        <li><a href="manage_rentals.php">📅 إدارة التأجيرات</a></li>
        <li><a href="manage_sales.php">💰 إدارة المبيعات</a></li>
        <li><a href="../user/logout.php" style="color: var(--error);">🚪 تسجيل الخروج</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
    
    <?php if ($action === 'list'): ?>
        <!-- Car List View -->
        <h1 style="margin-bottom: var(--space-lg);">🚗 إدارة السيارات</h1>
        
        <?php if ($flashMessage): ?>
            <div class="alert alert-<?php echo $flashMessage['type']; ?>">
                <?php echo htmlspecialchars($flashMessage['message']); ?>
            </div>
        <?php endif; ?>
        
        <div style="margin-bottom: var(--space-xl);">
            <a href="?action=add" class="btn btn-primary btn-lg">➕ إضافة سيارة جديدة</a>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>صورة</th>
                        <th>الاسم</th>
                        <th>الموديل</th>
                        <th>السنة</th>
                        <th>السعر</th>
                        <th>النوع</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allCars as $car): ?>
                        <tr>
                            <td><?php echo $car['id']; ?></td>
                            <td>
                                <img src="../../assets/uploads/<?php echo htmlspecialchars($car['image']); ?>" 
                                     alt="Car" 
                                     style="width: 60px; height: 40px; object-fit: cover; border-radius: 6px;"
                                     onerror="this.src='../../assets/uploads/default-car.jpg'">
                            </td>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($car['name']); ?></td>
                            <td><?php echo htmlspecialchars($car['model']); ?></td>
                            <td><?php echo $car['year'] ?? '-'; ?></td>
                            <td style="font-weight: 700; color: var(--primary);">
                                <?php echo number_format($car['price'], 2); ?> ريال
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $car['type'] === 'sale' ? 'success' : 'info'; ?>">
                                    <?php echo $car['type']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-<?php 
                                    echo $car['status'] === 'available' ? 'success' : 
                                        ($car['status'] === 'sold' ? 'danger' : 'warning'); 
                                ?>">
                                    <?php echo $car['status']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="?action=edit&id=<?php echo $car['id']; ?>" class="btn btn-sm btn-secondary">تعديل</a>
                                <a href="?action=delete&id=<?php echo $car['id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('هل أنت متأكد من حذف هذه السيارة؟');">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
    <?php else: ?>
        <!-- Add/Edit Form -->
        <h1 style="margin-bottom: var(--space-lg);">
            <?php echo $action === 'add' ? '➕ إضافة سيارة جديدة' : '✏️ تعديل بيانات السيارة'; ?>
        </h1>
        
        <div class="card">
            <?php if ($message): ?>
                <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <?php echo Security::csrfField(); ?>
                
                <div class="grid grid-2">
                    <div class="form-group">
                        <label for="name" class="form-label">اسم السيارة *</label>
                        <input type="text" id="name" name="name" class="form-control" 
                               value="<?php echo htmlspecialchars($car['name'] ?? $_POST['name'] ?? ''); ?>" required>
                        <?php if (isset($errors['name'])): ?>
                            <div class="form-error"><?php echo $errors['name']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="model" class="form-label">الموديل *</label>
                        <input type="text" id="model" name="model" class="form-control" 
                               value="<?php echo htmlspecialchars($car['model'] ?? $_POST['model'] ?? ''); ?>" required>
                    </div>
                </div>
                
                <div class="grid grid-2">
                    <div class="form-group">
                        <label for="year" class="form-label">السنة</label>
                        <input type="number" id="year" name="year" class="form-control" 
                               value="<?php echo htmlspecialchars($car['year'] ?? $_POST['year'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="color" class="form-label">اللون</label>
                        <input type="text" id="color" name="color" class="form-control" 
                               value="<?php echo htmlspecialchars($car['color'] ?? $_POST['color'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="grid grid-2">
                    <div class="form-group">
                        <label for="price" class="form-label">السعر (ريال) *</label>
                        <input type="number" step="0.01" id="price" name="price" class="form-control" 
                               value="<?php echo htmlspecialchars($car['price'] ?? $_POST['price'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="rental_price_per_day" class="form-label">سعر التأجير اليومي</label>
                        <input type="number" step="0.01" id="rental_price_per_day" name="rental_price_per_day" class="form-control" 
                               value="<?php echo htmlspecialchars($car['rental_price_per_day'] ?? $_POST['rental_price_per_day'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="grid grid-2">
                    <div class="form-group">
                        <label for="type" class="form-label">النوع *</label>
                        <select id="type" name="type" class="form-select" required>
                            <option value="sale" <?php echo (($car['type'] ?? $_POST['type'] ?? '') === 'sale') ? 'selected' : ''; ?>>للبيع</option>
                            <option value="rent" <?php echo (($car['type'] ?? $_POST['type'] ?? '') === 'rent') ? 'selected' : ''; ?>>للإيجار</option>
                            <option value="both" <?php echo (($car['type'] ?? $_POST['type'] ?? '') === 'both') ? 'selected' : ''; ?>>كلاهما</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="status" class="form-label">الحالة *</label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="available" <?php echo (($car['status'] ?? $_POST['status'] ?? '') === 'available') ? 'selected' : ''; ?>>متاحة</option>
                            <option value="sold" <?php echo (($car['status'] ?? $_POST['status'] ?? '') === 'sold') ? 'selected' : ''; ?>>مباعة</option>
                            <option value="rented" <?php echo (($car['status'] ?? $_POST['status'] ?? '') === 'rented') ? 'selected' : ''; ?>>مؤجرة</option>
                            <option value="maintenance" <?php echo (($car['status'] ?? $_POST['status'] ?? '') === 'maintenance') ? 'selected' : ''; ?>>صيانة</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">الوصف</label>
                    <textarea id="description" name="description" class="form-control"><?php echo htmlspecialchars($car['description'] ?? $_POST['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image" class="form-label">الصورة</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*">
                    <?php if (isset($car['image']) && $car['image'] !== 'default-car.jpg'): ?>
                        <div style="margin-top: var(--space-sm);">
                            <img src="../../assets/uploads/<?php echo htmlspecialchars($car['image']); ?>" 
                                 alt="Current" style="max-width: 200px; border-radius: var(--radius-md);">
                        </div>
                    <?php endif; ?>
                    <?php if (isset($errors['image'])): ?>
                        <div class="form-error"><?php echo $errors['image']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div style="display: flex; gap: var(--space-md); margin-top: var(--space-xl);">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $action === 'add' ? 'إضافة السيارة' : 'حفظ التعديلات'; ?>
                    </button>
                    <a href="manage_cars.php" class="btn btn-outline">إلغاء</a>
                </div>
            </form>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
