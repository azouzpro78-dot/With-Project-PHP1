<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/layout/header.php';

$userModel = new User($pdo);
$users = $userModel->getAll();

if (isset($_GET['delete'])) {
    if ($_GET['delete'] == $_SESSION['user_id']) {
        echo "<script>alert('لا يمكنك حذف حسابك الحالي!');</script>";
    } else {
        $userModel->delete($_GET['delete']);
        echo "<script>window.location.href = 'users.php';</script>";
    }
}

if (isset($_GET['toggle_role'])) {
    $id = $_GET['toggle_role'];
    if ($id == $_SESSION['user_id']) {
        echo "<script>alert('لا يمكنك تغيير صلاحياتك!');</script>";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET role = IF(role='admin', 'user', 'admin') WHERE id = ?");
        $stmt->execute([$id]);
        echo "<script>window.location.href = 'users.php';</script>";
    }
}
?>

<div style="margin-bottom: 20px;">
    <h1 style="font-size: 1.8rem; margin-bottom: 5px;">إدارة المستخدمين</h1>
    <p style="color: var(--gray);">عرض وإدارة المستخدمين المسجلين في النظام.</p>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>رقم الهاتف</th>
                <th>الدور</th>
                <th>تاريخ التسجيل</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['phone'] ?? '-'); ?></td>
                <td>
                    <span class="badge <?php echo $user['role'] == 'admin' ? 'badge-danger' : 'badge-success'; ?>">
                        <?php echo $user['role']; ?>
                    </span>
                </td>
                <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                <td>
                    <div style="display: flex; gap: 5px;">
                        <a href="?toggle_role=<?php echo $user['id']; ?>" 
                           class="action-btn btn-edit" 
                           onclick="return confirm('هل أنت متأكد من تغيير صلاحيات هذا المستخدم؟');"
                           title="تبديل الصلاحية (Admin/User)">🔑</a>
                           
                        <?php if($user['id'] != $_SESSION['user_id']): ?>
                        <a href="?delete=<?php echo $user['id']; ?>" 
                           class="action-btn btn-delete" 
                           onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');"
                           title="حذف">🗑️</a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
