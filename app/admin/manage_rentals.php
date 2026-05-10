<?php
require_once '../config/db.php';
require_once '../user/session.php';

// تأكد من Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../user/login.php");
    exit();
}

// إضافة تأجير جديد
if(isset($_POST['add_rental'])){
    $car_id = $_POST['car_id'];
    $user_id = $_POST['user_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $price = $_POST['price'];

    $stmt = $pdo->prepare("INSERT INTO rentals (car_id,user_id,start_date,end_date,price) VALUES (?,?,?,?,?)");
    $stmt->execute([$car_id,$user_id,$start_date,$end_date,$price]);

    // تحديث حالة السيارة إلى "rented"
    $pdo->prepare("UPDATE cars SET status='rented' WHERE id=?")->execute([$car_id]);
}

// حذف تأجير
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    // إعادة حالة السيارة إلى available قبل الحذف
    $rental = $pdo->prepare("SELECT car_id FROM rentals WHERE id=?");
    $rental->execute([$id]);
    $car_id = $rental->fetchColumn();
    if($car_id){
        $pdo->prepare("UPDATE cars SET status='available' WHERE id=?")->execute([$car_id]);
    }

    $pdo->prepare("DELETE FROM rentals WHERE id=?")->execute([$id]);
}

// تعديل تأجير
if(isset($_POST['edit_rental'])){
    $id = $_POST['id'];
    $car_id = $_POST['car_id'];
    $user_id = $_POST['user_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $price = $_POST['price'];

    $stmt = $pdo->prepare("UPDATE rentals SET car_id=?, user_id=?, start_date=?, end_date=?, price=? WHERE id=?");
    $stmt->execute([$car_id,$user_id,$start_date,$end_date,$price]);
}

// جلب جميع التأجيرات مع أسماء السيارات والمستخدمين
$rental_list = $pdo->query("
    SELECT r.id, r.start_date, r.end_date, r.price, u.username, c.name as car_name
    FROM rentals r
    JOIN users u ON r.user_id=u.id
    JOIN cars c ON r.car_id=c.id
")->fetchAll();

// جلب السيارات المتاحة للتأجير
$cars = $pdo->query("SELECT * FROM cars WHERE status='available' AND type='rent'")->fetchAll();
$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة التأجيرات</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<h2>إدارة التأجيرات</h2>
<p><a href="dashboard.php">العودة للوحة التحكم</a></p>

<h3>إضافة تأجير جديد:</h3>
<form method="POST">
    <label>اختر السيارة:</label>
    <select name="car_id" required>
        <?php foreach($cars as $car): ?>
            <option value="<?php echo $car['id']; ?>"><?php echo htmlspecialchars($car['name']); ?></option>
        <?php endforeach; ?>
    </select>

    <label>اختر المستخدم:</label>
    <select name="user_id" required>
        <?php foreach($users as $user): ?>
            <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['username']); ?></option>
        <?php endforeach; ?>
    </select>

    <label>تاريخ البداية:</label><input type="date" name="start_date" required>
    <label>تاريخ النهاية:</label><input type="date" name="end_date" required>
    <label>السعر:</label><input type="number" step="0.01" name="price" required>

    <button type="submit" name="add_rental">إضافة</button>
</form>

<h3>قائمة التأجيرات الحالية:</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>السيارة</th>
        <th>المستخدم</th>
        <th>تاريخ البداية</th>
        <th>تاريخ النهاية</th>
        <th>السعر</th>
        <th>التحكم</th>
    </tr>
    <?php foreach($rental_list as $r): ?>
    <tr>
        <form method="POST">
            <td>
                <select name="car_id">
                    <?php foreach($cars as $car): ?>
                        <option value="<?php echo $car['id']; ?>" <?php if($car['id']==$r['id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($car['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td>
                <select name="user_id">
                    <?php foreach($users as $user): ?>
                        <option value="<?php echo $user['id']; ?>" <?php if($user['username']==$r['username']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($user['username']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td><input type="date" name="start_date" value="<?php echo $r['start_date']; ?>"></td>
            <td><input type="date" name="end_date" value="<?php echo $r['end_date']; ?>"></td>
            <td><input type="number" step="0.01" name="price" value="<?php echo $r['price']; ?>"></td>
            <td>
                <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                <button type="submit" name="edit_rental">تعديل</button>
                <a href="?delete=<?php echo $r['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
            </td>
        </form>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
