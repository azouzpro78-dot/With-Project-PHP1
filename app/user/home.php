<?php
/**
 * الصفحة الرئيسية للمستخدم
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Helpers/Security.php';
require_once __DIR__ . '/../Helpers/Response.php';
require_once __DIR__ . '/../Models/Car.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    Response::redirect('login.php', 'يجب تسجيل الدخول أولاً', 'warning');
}

// التحقق من انتهاء الجلسة (30 دقيقة)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    session_unset();
    session_destroy();
    Response::redirect('login.php', 'انتهت صلاحية الجلسة', 'warning');
}

$_SESSION['last_activity'] = time();

$carModel = new Car($pdo);

// الحصول على الفلاتر من الطلب
$filters = [
    'status' => 'available',
    'search' => $_GET['search'] ?? '',
    'type' => $_GET['type'] ?? '',
    'min_price' => $_GET['min_price'] ?? '',
    'max_price' => $_GET['max_price'] ?? ''
];

$cars = $carModel->getAll($filters);
$flashMessage = Response::getFlashMessage();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفحة الرئيسية - شركة السيارات</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .page-header {
            background: var(--white);
            padding: var(--space-2xl);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            margin-bottom: var(--space-2xl);
        }
        .welcome-text {
            font-size: var(--font-size-3xl);
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: var(--space-sm);
        }
        .filter-section {
            background: var(--white);
            padding: var(--space-xl);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            margin-bottom: var(--space-2xl);
        }
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-md);
            margin-bottom: var(--space-md);
        }
        .empty-state {
            text-align: center;
            padding: var(--space-3xl);
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
        }
        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: var(--space-lg);
        }
        .cars-count {
            color: var(--gray);
            margin-bottom: var(--space-lg);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="container navbar-content">
        <div class="navbar-brand">🚗 شركة السيارات</div>
        <ul class="navbar-nav">
            <li><a href="home.php" class="active">الرئيسية</a></li>
            <li><a href="cart.php">🛒 السلة</a></li>
            <li><a href="my_favorites.php">المفضلة</a></li>
            <li><a href="profile.php">الملف الشخصي</a></li>
            <li><a href="logout.php" style="color: var(--error);">تسجيل الخروج</a></li>
        </ul>
    </div>
</nav>

<div class="container" style="padding-top: var(--space-2xl); padding-bottom: var(--space-3xl);">
    
    <!-- Header -->
    <div class="page-header">
        <div class="welcome-text">مرحباً <?php echo htmlspecialchars($_SESSION['username'] ?? 'ضيف'); ?>! 👋</div>
        <p style="color: var(--gray);">اكتشف مجموعتنا المتميزة من السيارات</p>
    </div>

    <!-- Flash Message -->
    <?php if ($flashMessage): ?>
        <div class="alert alert-<?php echo $flashMessage['type']; ?>">
            <?php echo htmlspecialchars($flashMessage['message']); ?>
        </div>
    <?php endif; ?>

    <!-- Filters -->
    <div class="filter-section">
        <h3 style="margin-bottom: var(--space-lg);">🔍 بحث وفلترة</h3>
        
        <form method="GET" action="">
            <div class="filter-grid">
                <div class="form-group" style="margin: 0;">
                    <label for="search" class="form-label">البحث</label>
                    <input 
                        type="text" 
                        id="search" 
                        name="search" 
                        class="form-control" 
                        placeholder="ابحث عن سيارة..."
                        value="<?php echo htmlspecialchars($filters['search']); ?>">
                </div>
                
                <div class="form-group" style="margin: 0;">
                    <label for="type" class="form-label">النوع</label>
                    <select id="type" name="type" class="form-select">
                        <option value="">الكل</option>
                        <option value="sale" <?php echo $filters['type'] === 'sale' ? 'selected' : ''; ?>>للبيع</option>
                        <option value="rent" <?php echo $filters['type'] === 'rent' ? 'selected' : ''; ?>>للإيجار</option>
                        <option value="both" <?php echo $filters['type'] === 'both' ? 'selected' : ''; ?>>كلاهما</option>
                    </select>
                </div>
                
                <div class="form-group" style="margin: 0;">
                    <label for="min_price" class="form-label">السعر من</label>
                    <input 
                        type="number" 
                        id="min_price" 
                        name="min_price" 
                        class="form-control" 
                        placeholder="0"
                        value="<?php echo htmlspecialchars($filters['min_price']); ?>">
                </div>
                
                <div class="form-group" style="margin: 0;">
                    <label for="max_price" class="form-label">السعر إلى</label>
                    <input 
                        type="number" 
                        id="max_price" 
                        name="max_price" 
                        class="form-control" 
                        placeholder="1000000"
                        value="<?php echo htmlspecialchars($filters['max_price']); ?>">
                </div>
            </div>
            
            <div style="display: flex; gap: var(--space-md); margin-top: var(--space-md);">
                <button type="submit" class="btn btn-primary">تطبيق الفلاتر</button>
                <a href="home.php" class="btn btn-outline">إعادة تعيين</a>
            </div>
        </form>
    </div>

    <!-- Cars Count -->
    <div class="cars-count">
        عدد السيارات المتاحة: <strong><?php echo count($cars); ?></strong>
    </div>

    <!-- Cars Grid -->
    <?php if (count($cars) > 0): ?>
        <div class="grid grid-auto">
            <?php foreach ($cars as $car): ?>
                <div class="car-card fade-in">
                    <img 
                        src="../../assets/uploads/<?php echo htmlspecialchars($car['image']); ?>" 
                        alt="<?php echo htmlspecialchars($car['name']); ?>"
                        class="car-card-image"
                        onerror="this.src='../../assets/uploads/default-car.jpg'">
                    
                    <div class="car-card-body">
                        <h3 class="car-card-title">
                            <?php echo htmlspecialchars($car['name']); ?>
                        </h3>
                        
                        <div class="car-card-details">
                            <div>📅 الموديل: <?php echo htmlspecialchars($car['model']); ?></div>
                            <?php if ($car['year']): ?>
                                <div>🗓️ السنة: <?php echo htmlspecialchars($car['year']); ?></div>
                            <?php endif; ?>
                            <div>
                                <?php if ($car['type'] === 'sale' || $car['type'] === 'both'): ?>
                                    <span class="badge badge-success">للبيع</span>
                                <?php endif; ?>
                                <?php if ($car['type'] === 'rent' || $car['type'] === 'both'): ?>
                                    <span class="badge badge-info">للإيجار</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="car-card-price">
                            <?php echo number_format($car['price'], 2); ?> ريال
                        </div>
                        
                        <?php if ($car['rental_price_per_day'] && ($car['type'] === 'rent' || $car['type'] === 'both')): ?>
                            <div style="color: var(--info); font-size: var(--font-size-sm); margin-bottom: var(--space-md);">
                                💰 إيجار يومي: <?php echo number_format($car['rental_price_per_day'], 2); ?> ريال
                            </div>
                        <?php endif; ?>
                        
                        <div style="display: flex; gap: var(--space-sm); margin-top: auto;">
                            <a href="car_details.php?id=<?php echo $car['id']; ?>" class="btn btn-outline" style="flex: 1;">
                                التفاصيل
                            </a>
                            
                            <?php if ($car['status'] === 'available' && ($car['type'] === 'sale' || $car['type'] === 'both')): ?>
                                <a href="cart_handler.php?action=add&id=<?php echo $car['id']; ?>&type=sale" class="btn btn-primary" title="شراء الآن">
                                    🛒
                                </a>
                            <?php endif; ?>
                            
                            <?php if ($car['status'] === 'available' && ($car['type'] === 'rent' || $car['type'] === 'both')): ?>
                                <a href="car_details.php?id=<?php echo $car['id']; ?>" class="btn btn-secondary" title="تأجير">
                                    📅
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon">🔍</div>
            <h3>لم يتم العثور على سيارات</h3>
            <p style="color: var(--gray);">جرب تغيير معايير البحث أو الفلاتر</p>
            <a href="home.php" class="btn btn-primary" style="margin-top: var(--space-lg);">
                عرض جميع السيارات
            </a>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
