<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/layout/header.php';

// جلب الإحصائيات
$stats = [
    'cars_count' => $pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn(),
    'users_count' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'active_rentals' => $pdo->query("SELECT COUNT(*) FROM rentals WHERE status = 'active'")->fetchColumn() ?? 0,
    'total_sales' => $pdo->query("SELECT SUM(total_price) FROM rentals WHERE status = 'completed'")->fetchColumn() ?? 0
];
?>

<div style="margin-bottom: 30px;">
    <h1 style="font-size: 1.8rem; margin-bottom: 10px;">لوحة المعلومات</h1>
    <p style="color: var(--gray);">ملخص لأداء المنصة والإحصائيات الحالية.</p>
</div>

<!-- Stats Grid -->
<div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <div class="stat-card">
        <div class="stat-icon bg-blue-soft">🚗</div>
        <div class="stat-info">
            <h3><?php echo $stats['cars_count']; ?></h3>
            <p>إجمالي السيارات</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-purple-soft">👥</div>
        <div class="stat-info">
            <h3><?php echo $stats['users_count']; ?></h3>
            <p>المستخدمين المسجلين</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-green-soft">💰</div>
        <div class="stat-info">
            <h3><?php echo number_format($stats['total_sales']); ?></h3>
            <p>إجمالي المبيعات (ريال)</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-red-soft">🔑</div>
        <div class="stat-info">
            <h3><?php echo $stats['active_rentals']; ?></h3>
            <p>تأجيرات نشطة</p>
        </div>
    </div>
</div>

<!-- Recent Cars -->
<div class="table-container">
    <div class="table-header">
        <h3 style="margin: 0;">أحدث السيارات المضافة</h3>
        <a href="cars.php" class="btn btn-primary btn-sm">عرض الكل</a>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>الصورة</th>
                <th>اسم السيارة</th>
                <th>الموديل</th>
                <th>السعر</th>
                <th>الحالة</th>
                <th>تاريخ الإضافة</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $recentCars = $pdo->query("SELECT * FROM cars ORDER BY created_at DESC LIMIT 5")->fetchAll();
            foreach ($recentCars as $car):
            ?>
            <tr>
                <td><?php echo $car['id']; ?></td>
                <td>
                    <img src="../../assets/uploads/<?php echo htmlspecialchars($car['image']); ?>" 
                         alt="car" 
                         style="width: 50px; height: 35px; object-fit: cover; border-radius: 4px;"
                         onerror="this.src='../../assets/uploads/default-car.jpg'">
                </td>
                <td><?php echo htmlspecialchars($car['name']); ?></td>
                <td><?php echo htmlspecialchars($car['model']); ?></td>
                <td><?php echo number_format($car['price'], 2); ?> ريال</td>
                <td>
                    <span class="badge <?php echo $car['status'] == 'available' ? 'badge-success' : 'badge-warning'; ?>">
                        <?php echo $car['status'] == 'available' ? 'متاح' : 'غير متاح'; ?>
                    </span>
                </td>
                <td><?php echo date('Y-m-d', strtotime($car['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
