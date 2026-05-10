<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/layout/header.php';

// معالجة تغيير الحالة
if (isset($_POST['update_status']) && isset($_POST['rental_id'])) {
    $status = $_POST['status'];
    $rental_id = $_POST['rental_id'];
    
    $stmt = $pdo->prepare("UPDATE rentals SET status = ? WHERE id = ?");
    $stmt->execute([$status, $rental_id]);
    
    // إذا اكتمل الطلب، نغير حالة السيارة إلى available
    if ($status === 'completed' || $status === 'cancelled') {
        $rental = $pdo->query("SELECT car_id FROM rentals WHERE id = $rental_id")->fetch();
        if ($rental) {
            $pdo->prepare("UPDATE cars SET status = 'available' WHERE id = ?")->execute([$rental['car_id']]);
        }
    }
    // إذا أصبح نشطاً، نغير حالة السيارة إلى rented
    if ($status === 'active') {
        $rental = $pdo->query("SELECT car_id FROM rentals WHERE id = $rental_id")->fetch();
        if ($rental) {
            $pdo->prepare("UPDATE cars SET status = 'rented' WHERE id = ?")->execute([$rental['car_id']]);
        }
    }
    
    echo "<script>window.location.href = 'orders.php';</script>";
}

// جلب جميع التأجيرات
$sql = "
    SELECT r.*, u.name as user_name, c.name as car_name, c.image as car_image
    FROM rentals r
    JOIN users u ON r.user_id = u.id
    JOIN cars c ON r.car_id = c.id
    ORDER BY r.created_at DESC
";
$rentals = $pdo->query($sql)->fetchAll();
?>

<div style="margin-bottom: 20px;">
    <h1 style="font-size: 1.8rem; margin-bottom: 5px;">إدارة الطلبات والتأجيرات</h1>
    <p style="color: var(--gray);">متابعة طلبات التأجير وتحديث حالاتها.</p>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>المستخدم</th>
                <th>السيارة</th>
                <th>الفترة</th>
                <th>السعر الكلي</th>
                <th>الحالة</th>
                <th>تاريخ الطلب</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rentals as $rental): ?>
            <tr>
                <td><?php echo $rental['id']; ?></td>
                <td><?php echo htmlspecialchars($rental['user_name']); ?></td>
                <td>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <img src="../../assets/uploads/<?php echo htmlspecialchars($rental['car_image']); ?>" 
                             style="width: 40px; height: 30px; border-radius: 4px; object-fit: cover;">
                        <?php echo htmlspecialchars($rental['car_name']); ?>
                    </div>
                </td>
                <td>
                    من: <?php echo $rental['rent_start']; ?><br>
                    إلى: <?php echo $rental['rent_end']; ?>
                </td>
                <td><?php echo number_format($rental['total_price'], 2); ?> ريال</td>
                <td>
                    <span class="badge <?php 
                        echo match($rental['status']) {
                            'pending' => 'badge-warning',
                            'active' => 'badge-success',
                            'completed' => 'badge-info',
                            'cancelled' => 'badge-danger',
                            default => ''
                        };
                    ?>">
                        <?php echo $rental['status']; ?>
                    </span>
                </td>
                <td><?php echo date('Y-m-d', strtotime($rental['created_at'])); ?></td>
                <td>
                    <form method="POST" style="display: inline-flex; gap: 5px;">
                        <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                        <select name="status" style="padding: 5px; border-radius: 4px; border: 1px solid #ccc;">
                            <option value="pending" <?php echo $rental['status']=='pending'?'selected':''; ?>>Pending</option>
                            <option value="active" <?php echo $rental['status']=='active'?'selected':''; ?>>Active</option>
                            <option value="completed" <?php echo $rental['status']=='completed'?'selected':''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $rental['status']=='cancelled'?'selected':''; ?>>Cancelled</option>
                        </select>
                        <button type="submit" name="update_status" class="btn btn-primary btn-sm">تحديث</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
