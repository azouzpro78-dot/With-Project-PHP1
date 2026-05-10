<?php
require_once '../config/db.php';
require_once '../user/session.php';

// تأكد من Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../user/login.php");
    exit();
}

// إضافة مستخدم جديد (Admin فقط)
if(isset($_POST['add_user'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // التحقق من وجود المستخدم
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);
    if(!$stmt->fetch()){
        $stmt = $pdo->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
        $stmt->execute([$username,$password,$role]);
    }
}

// حذف مستخدم
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
    $stmt->execute([$id]);
}

// تعديل المستخدم
if(isset($_POST['edit_user'])){
    $id = $_POST['id'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    $stmt = $pdo->prepare("UPDATE users SET username=?, role=? WHERE id=?");
    $stmt->execute([$username,$role,$id]);
}

// جلب كل المستخدمين
$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<h2>إدارة المستخدمين</h2>
<p><a href="dashboard.php">العودة للوحة التحكم</a></p>

<h3>إضافة مستخدم جديد:</h3>
<form method="POST">
    <label>اسم المستخدم:</label><input type="text" name="username" required>
    <label>كلمة المرور:</label><input type="password" name="password" required>
    <label>الصلاحية:</label>
    <select name="role">
        <option value="user">مستخدم</option>
        <option value="admin">Admin</option>
    </select>
    <button type="submit" name="add_user">إضافة</button>
</form>

<h3>المستخدمون الحاليون:</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>الاسم</th>
        <th>الصلاحية</th>
        <th>التحكم</th>
    </tr>
    <?php foreach($users as $user): ?>
    <tr>
        <form method="POST">
            <td><input type="text" name="username" value="<?php echo $user['username']; ?>"></td>
            <td>
                <select name="role">
                    <option value="user" <?php if($user['role']=='user') echo 'selected'; ?>>مستخدم</option>
                    <option value="admin" <?php if($user['role']=='admin') echo 'selected'; ?>>Admin</option>
                </select>
            </td>
            <td>
                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                <button type="submit" name="edit_user">تعديل</button>
                <a href="?delete=<?php echo $user['id']; ?>" onclick="return confirm('هل أنت متأكد؟')">حذف</a>
            </td>
        </form>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
