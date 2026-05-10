<?php
/**
 * تفاصيل السيارة - مع تفعيل الشراء والتأجير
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

$id = $_GET['id'] ?? null;
if (!$id) {
    Response::redirect('home.php', 'رقم السيارة غير موجود', 'error');
}

$carModel = new Car($pdo);
$car = $carModel->findById($id);

if (!$car) {
    Response::redirect('home.php', 'السيارة غير موجودة', 'error');
}

$flashMessage = Response::getFlashMessage();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($car['name']); ?> - تفاصيل</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container navbar-content">
        <div class="navbar-brand">🚗 شركة السيارات</div>
        <ul class="navbar-nav">
            <li><a href="home.php">الرئيسية</a></li>
            <li><a href="cart.php">🛒 السلة</a></li>
            <li><a href="my_favorites.php">المفضلة</a></li>
            <li><a href="profile.php">الملف الشخصي</a></li>
            <li><a href="logout.php" style="color: var(--error);">خروج</a></li>
        </ul>
    </div>
</nav>

<div class="container" style="padding: 40px 0;">

    <?php if ($flashMessage): ?>
        <div class="alert alert-<?php echo $flashMessage['type']; ?>" style="margin-bottom: 20px;">
            <?php echo htmlspecialchars($flashMessage['message']); ?>
        </div>
    <?php endif; ?>

    <div class="card" style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            <div>
                <img 
                    src="../../assets/uploads/<?php echo htmlspecialchars($car['image']); ?>" 
                    alt="<?php echo htmlspecialchars($car['name']); ?>"
                    style="width: 100%; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);"
                    onerror="this.src='../../assets/uploads/default-car.jpg'">
            </div>
            
            <div>
                <h1 style="margin-bottom: 10px; color: var(--primary-dark);"><?php echo htmlspecialchars($car['name']); ?></h1>
                <div style="margin-bottom: 20px; color: #777; font-size: 1.1em;"><?php echo htmlspecialchars($car['model']); ?> - <?php echo htmlspecialchars($car['year']); ?></div>
                
                <div style="display: flex; gap: 10px; margin-bottom: 30px;">
                    <div class="badge badge-success"><?php echo $car['status']; ?></div>
                    <div class="badge badge-info"><?php echo $car['type'] === 'sale' ? 'للبيع' : ($car['type'] === 'rent' ? 'للإيجار' : 'بيع وتأجير'); ?></div>
                </div>
                
                <h2 style="color: var(--primary); font-size: 2.2em; margin-bottom: 10px;">
                    <?php echo number_format($car['price'], 2); ?> <span style="font-size: 0.5em; color: #666;">ريال</span>
                </h2>
                
                <?php if (($car['type'] === 'rent' || $car['type'] === 'both') && $car['rental_price_per_day']): ?>
                    <div style="color: var(--secondary); font-size: 1.2em; margin-bottom: 20px;">
                        أو إيجار يومي: <strong><?php echo number_format($car['rental_price_per_day'], 2); ?></strong> ريال
                    </div>
                <?php endif; ?>
                
                <p style="color: #666; line-height: 1.7; margin-bottom: 30px; background: #f9f9f9; padding: 15px; border-radius: 8px;">
                    <?php echo nl2br(htmlspecialchars($car['description'] ?? 'لا يوجد وصف متاح.')); ?>
                </p>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    
                    <!-- زر الشراء -->
                    <?php if ($car['type'] === 'sale' || $car['type'] === 'both'): ?>
                        <?php if ($car['status'] === 'available'): ?>
                            <a href="cart_handler.php?action=add&id=<?php echo $car['id']; ?>&type=sale" class="btn btn-primary btn-lg" style="text-align: center;">
                                🛒 شراء الآن
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-lg" disabled>غير متاح حالياً</button>
                        <?php endif; ?>
                    <?php endif; ?>

                    <!-- خيارات التأجير -->
                    <?php if ($car['type'] === 'rent' || $car['type'] === 'both'): ?>
                        <?php if ($car['status'] === 'available'): ?>
                            <form action="cart_handler.php" method="GET" style="grid-column: span 2; background: #f0f7ff; padding: 20px; border-radius: 10px; margin-top: 10px;">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="id" value="<?php echo $car['id']; ?>">
                                <input type="hidden" name="type" value="rent">
                                
                                <h4 style="margin-bottom: 15px; color: var(--primary);">📅 خيارات التأجير</h4>
                                <div style="display: flex; gap: 10px; align-items: flex-end;">
                                    <div style="flex: 1;">
                                        <label style="display: block; margin-bottom: 5px; font-weight: bold;">عدد الأيام:</label>
                                        <input type="number" name="days" value="1" min="1" max="30" class="form-control" style="width: 100%;">
                                    </div>
                                    <button type="submit" class="btn btn-secondary btn-lg" style="flex: 1;">
                                        📄 حجز تأجير
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
    
    <div style="margin-top: 30px;">
        <a href="home.php" class="btn btn-outline">⬅️ العودة للرئيسية</a>
    </div>
</div>

</body>
</html>
