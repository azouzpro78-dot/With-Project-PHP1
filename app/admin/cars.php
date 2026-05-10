<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Models/Car.php';
require_once __DIR__ . '/layout/header.php';

$carModel = new Car($pdo);
$cars = $carModel->getAll(); // Fetch all cars

$flashMessage = Response::getFlashMessage();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h1 style="font-size: 1.8rem; margin-bottom: 5px;">إدارة السيارات</h1>
        <p style="color: var(--gray);">إضافة، تعديل، وحذف السيارات من النظام.</p>
    </div>
    <a href="car_form.php" class="btn btn-primary">➕ إضافة سيارة جديدة</a>
</div>

<?php if ($flashMessage): ?>
    <div class="alert alert-<?php echo $flashMessage['type']; ?>" style="margin-bottom: 20px;">
        <?php echo htmlspecialchars($flashMessage['message']); ?>
    </div>
<?php endif; ?>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th width="80">الصورة</th>
                <th>اسم السيارة</th>
                <th>الموديل</th>
                <th>السعر</th>
                <th>الحالة</th>
                <th>النوع</th>
                <th width="150">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cars as $car): ?>
            <tr>
                <td><?php echo $car['id']; ?></td>
                <td>
                    <img src="../../assets/uploads/<?php echo htmlspecialchars($car['image']); ?>" 
                         alt="car" 
                         style="width: 60px; height: 40px; object-fit: cover; border-radius: 6px;"
                         onerror="this.src='../../assets/uploads/default-car.jpg'">
                </td>
                <td>
                    <div style="font-weight: bold;"><?php echo htmlspecialchars($car['name']); ?></div>
                    <small style="color: var(--gray);"><?php echo htmlspecialchars($car['year']); ?></small>
                </td>
                <td><?php echo htmlspecialchars($car['model']); ?></td>
                <td>
                    <div style="font-weight: bold;"><?php echo number_format($car['price']); ?> </div>
                    <?php if($car['rental_price_per_day']): ?>
                        <small style="color: var(--info);">إيجار: <?php echo $car['rental_price_per_day']; ?></small>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge <?php 
                        echo match($car['status']) {
                            'available' => 'badge-success',
                            'sold' => 'badge-danger',
                            'rented' => 'badge-warning',
                            default => 'badge-warning'
                        };
                    ?>">
                        <?php echo $car['status']; ?>
                    </span>
                </td>
                <td><?php echo $car['type'] == 'sale' ? 'بيع' : ($car['type'] == 'rent' ? 'إيجار' : 'كلاهما'); ?></td>
                <td>
                    <div style="display: flex; gap: 5px;">
                        <a href="car_form.php?id=<?php echo $car['id']; ?>" class="action-btn btn-edit" title="تعديل">✏️</a>
                        <a href="delete_car.php?id=<?php echo $car['id']; ?>" 
                           class="action-btn btn-delete" 
                           onclick="return confirm('هل أنت متأكد من حذف هذه السيارة؟ لا يمكن التراجع عن هذا الإجراء.');"
                           title="حذف">🗑️</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
