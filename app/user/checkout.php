<?php
/**
 * صفحة إتمام الطلب
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Helpers/Cart.php';
require_once __DIR__ . '/../Helpers/Response.php';

// التحقق من تسجيل الدخول والسلة
if (!isset($_SESSION['user_id'])) {
    Response::redirect('login.php');
}

if (Cart::count() === 0) {
    Response::redirect('home.php', 'السلة فارغة', 'warning');
}

$user_id = $_SESSION['user_id'];
$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // معالجة الطلب
    try {
        $pdo->beginTransaction();
        
        $items = Cart::getItems();
        
        foreach ($items as $item) {
            if ($item['type'] === 'sale') {
                // تسجيل عملية شراء
                $stmt = $pdo->prepare("INSERT INTO purchases (user_id, car_id, price, status) VALUES (?, ?, ?, 'pending')");
                $stmt->execute([$user_id, $item['id'], $item['price']]);
                
                // تحديث حالة السيارة
                $updateStmt = $pdo->prepare("UPDATE cars SET status = 'sold' WHERE id = ?");
                $updateStmt->execute([$item['id']]);
                
            } elseif ($item['type'] === 'rent') {
                // تسجيل عملية تأجير
                $rentStart = date('Y-m-d'); // افتراضياً اليوم
                $rentEnd = date('Y-m-d', strtotime("+$item[days] days"));
                
                $stmt = $pdo->prepare("INSERT INTO rentals (user_id, car_id, rent_start, rent_end, total_price, status) VALUES (?, ?, ?, ?, ?, 'pending')");
                $stmt->execute([$user_id, $item['id'], $rentStart, $rentEnd, $item['total']]);
                
                // تحديث حالة السيارة
                $updateStmt = $pdo->prepare("UPDATE cars SET status = 'rented' WHERE id = ?");
                $updateStmt->execute([$item['id']]);
            }
        }
        
        $pdo->commit();
        Cart::clear();
        $success = true;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = 'حدث خطأ أثناء المعالجة: ' . $e->getMessage();
    }
}

$items = Cart::getItems();
$total = Cart::getTotal();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إتمام الطلب</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container navbar-content">
        <div class="navbar-brand">💳 الدفع</div>
    </div>
</nav>

<div class="container" style="padding: 50px 0;">
    
    <?php if ($success): ?>
        <div class="card" style="text-align: center; padding: 50px;">
            <div style="font-size: 5em; margin-bottom: 20px;">✅</div>
            <h1 style="color: var(--success);">تم استلام طلبك بنجاح!</h1>
            <p>شكراً لك، سيتم مراجعة طلبك والتواصل معك قريباً.</p>
            <div style="margin-top: 30px;">
                <a href="home.php" class="btn btn-primary">عودة للرئيسية</a>
            </div>
        </div>
    <?php else: ?>
        
        <?php if ($message): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <!-- نموذج الدفع -->
            <div class="card" style="padding: 30px; background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <h2 style="margin-bottom: 20px;">بيانات الدفع</h2>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">الاسم الكامل</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">طريقة الدفع</label>
                        <select class="form-select">
                            <option>الدفع عند الاستلام</option>
                            <option>تحويل بنكي</option>
                            <option>بطاقة ائتمان (قريباً)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">ملاحظات إضافية</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">تأكيد الطلب (<?php echo number_format($total, 2); ?> ريال)</button>
                </form>
            </div>
            
            <!-- ملخص الطلب -->
            <div class="card" style="padding: 30px; background: #f9f9f9; border-radius: 10px; height: fit-content;">
                <h3 style="margin-bottom: 20px;">ملخص الطلب</h3>
                <?php foreach ($items as $item): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                        <span><?php echo htmlspecialchars($item['name']); ?></span>
                        <span style="font-weight: bold;"><?php echo number_format($item['total'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
                <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #ddd; display: flex; justify-content: space-between; font-size: 1.2em; font-weight: bold;">
                    <span>المجموع:</span>
                    <span style="color: var(--primary);"><?php echo number_format($total, 2); ?> ريال</span>
                </div>
            </div>
        </div>
        
    <?php endif; ?>
</div>

</body>
</html>
