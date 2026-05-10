<?php
/**
 * صفحة سلة المشتريات
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Helpers/Cart.php';
require_once __DIR__ . '/../Helpers/Response.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    Response::redirect('login.php');
}

$items = Cart::getItems();
$total = Cart::getTotal();
$flashMessage = Response::getFlashMessage();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سلة المشتريات</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .cart-container {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: var(--space-xl);
            margin-top: var(--space-xl);
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: 100px 1fr auto auto;
            gap: var(--space-md);
            align-items: center;
            padding: var(--space-md);
            border-bottom: 1px solid var(--gray-light);
            transition: background 0.3s;
        }
        
        .cart-item:hover {
            background: var(--light);
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .cart-img {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: var(--radius-sm);
        }
        
        .cart-summary {
            background: var(--light);
            padding: var(--space-lg);
            border-radius: var(--radius-md);
            margin-top: var(--space-xl);
            text-align: left;
        }
        
        .total-price {
            font-size: var(--font-size-2xl);
            color: var(--primary);
            font-weight: bold;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container navbar-content">
        <div class="navbar-brand">🛒 السلة</div>
        <ul class="navbar-nav">
            <li><a href="home.php">الرئيسية</a></li>
            <li><a href="profile.php">الملف الشخصي</a></li>
        </ul>
    </div>
</nav>

<div class="container" style="padding-bottom: 50px;">

    <!-- Flash Message -->
    <?php if ($flashMessage): ?>
        <div class="alert alert-<?php echo $flashMessage['type']; ?>" style="margin-top: 20px;">
            <?php echo htmlspecialchars($flashMessage['message']); ?>
        </div>
    <?php endif; ?>

    <h1 style="margin-top: 30px;">سلة المشتريات</h1>

    <?php if (count($items) > 0): ?>
        <div class="cart-container">
            <!-- الهيدر -->
            <div style="font-weight: bold; padding: 10px; border-bottom: 2px solid #eee; display: grid; grid-template-columns: 100px 1fr auto auto;">
                <span>الصورة</span>
                <span>التفاصيل</span>
                <span>الحذف</span>
                <span>السعر</span>
            </div>

            <?php foreach ($items as $key => $item): ?>
                <div class="cart-item">
                    <img src="../../assets/uploads/<?php echo htmlspecialchars($item['image']); ?>" class="cart-img" onerror="this.src='../../assets/uploads/default-car.jpg'">
                    
                    <div>
                        <h3 style="margin:0; font-size: 1.1em;"><?php echo htmlspecialchars($item['name']); ?></h3>
                        <span class="badge badge-<?php echo $item['type'] === 'sale' ? 'success' : 'info'; ?>">
                            <?php echo $item['type'] === 'sale' ? 'شراء' : 'تأجير'; ?>
                        </span>
                        <?php if ($item['type'] === 'rent'): ?>
                            <span style="color: grey; font-size: 0.9em;">(<?php echo $item['days']; ?> أيام)</span>
                        <?php endif; ?>
                    </div>
                    
                    <div>
                        <a href="cart_handler.php?action=remove&key=<?php echo $key; ?>" class="btn btn-outline" style="border-color: #dc3545; color: #dc3545;">🗑️ حذف</a>
                    </div>
                    
                    <div style="font-weight: bold;">
                        <?php echo number_format($item['total'], 2); ?> ريال
                    </div>
                </div>
            <?php endforeach; ?>
            
            <div class="cart-summary">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 1.2em;">المجموع الكلي:</span>
                    <span class="total-price"><?php echo number_format($total, 2); ?> ريال</span>
                </div>
                
                <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
                    <a href="cart_handler.php?action=clear" class="btn btn-outline">تفريغ السلة</a>
                    <a href="home.php" class="btn btn-outline">متابعة التسوق</a>
                    <a href="checkout.php" class="btn btn-primary btn-lg">إتمام الطلب ✅</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state" style="background: white; padding: 50px; border-radius: 10px; text-align: center; margin-top: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            <div style="font-size: 4em;">🛒</div>
            <h2>السلة فارغة</h2>
            <p>لم تقم بإضافة أي سيارات بعد.</p>
            <a href="home.php" class="btn btn-primary" style="margin-top: 20px;">تصفح السيارات</a>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
