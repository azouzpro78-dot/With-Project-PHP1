<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Helpers/Response.php';
require_once __DIR__ . '/../Models/Favorite.php';

if (!isset($_SESSION['user_id'])) { Response::redirect('login.php'); }

$favoriteModel = new Favorite($pdo);
$favorites = $favoriteModel->getUserFavorites($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المفضلة - شركة السيارات</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .page-header {
            background: var(--white);
            padding: var(--space-xl);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            margin-bottom: var(--space-2xl);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .empty-state {
            text-align: center;
            padding: var(--space-3xl);
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container navbar-content">
        <div class="navbar-brand">🚗 شركة السيارات</div>
        <ul class="navbar-nav">
            <li><a href="home.php">الرئيسية</a></li>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="../admin/dashboard.php">🔧 لوحة التحكم</a></li>
            <?php endif; ?>
            <li><a href="my_favorites.php" class="active">المفضلة</a></li>
            <li><a href="profile.php">الملف الشخصي</a></li>
        </ul>
    </div>
</nav>

<div class="container" style="padding-top: var(--space-2xl); padding-bottom: var(--space-3xl);">

    <div class="page-header">
        <h1>❤️ المفضلة</h1>
        <a href="home.php" class="btn btn-outline">العودة للرئيسية</a>
    </div>

    <?php if (count($favorites) > 0): ?>
        <div class="grid grid-auto">
            <?php foreach ($favorites as $car): ?>
                <div class="car-card" id="fav-card-<?php echo $car['id']; ?>">
                    <img 
                        src="../../assets/uploads/<?php echo htmlspecialchars($car['image']); ?>" 
                        alt="<?php echo htmlspecialchars($car['name']); ?>"
                        class="car-card-image"
                        onerror="this.src='../../assets/uploads/default-car.jpg'">
                    
                    <div class="car-card-body">
                        <h3 class="car-card-title"><?php echo htmlspecialchars($car['name']); ?></h3>
                        
                        <div class="car-card-details">
                            <div>📅 الموديل: <?php echo htmlspecialchars($car['model']); ?></div>
                            <div class="car-card-price">
                                <?php echo number_format($car['price'], 2); ?> ريال
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: var(--space-sm); margin-top: var(--space-md);">
                            <a href="car_details.php?id=<?php echo $car['id']; ?>" class="btn btn-primary" style="flex: 1;">
                                عرض التفاصيل
                            </a>
                            <button class="btn btn-danger" onclick="removeFromFavorites(<?php echo $car['id']; ?>)" title="إزالة من المفضلة">
                                🗑️
                            </button>
                        </div>
                        <div style="font-size: 0.8rem; color: var(--gray); margin-top: 10px; text-align: left;">
                            أضيف في: <?php echo date('Y-m-d', strtotime($car['favorited_at'])); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div style="font-size: 4rem; margin-bottom: 20px;">💔</div>
            <h3>قائمة المفضلة فارغة</h3>
            <p style="color: var(--gray);">لم تقم بإضافة أي سيارات للمفضلة بعد.</p>
            <a href="home.php" class="btn btn-primary" style="margin-top: 20px;">تصفح السيارات</a>
        </div>
    <?php endif; ?>

</div>

<script>
    function removeFromFavorites(carId) {
        if (!confirm('هل أنت متأكد من إزالة السيارة من المفضلة؟')) return;

        fetch('api/toggle_favorite.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ car_id: carId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.action === 'removed') {
                const card = document.getElementById('fav-card-' + carId);
                card.style.opacity = '0';
                setTimeout(() => {
                    card.remove();
                    // Check if list is empty reload
                    if (document.querySelectorAll('.car-card').length === 0) {
                        location.reload();
                    }
                }, 300);
            } else {
                alert('حدث خطأ ما');
            }
        })
        .catch(err => console.error(err));
    }
</script>

</body>
</html>
