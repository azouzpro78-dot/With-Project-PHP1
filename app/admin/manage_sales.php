<?php
require_once '../config/db.php';
require_once '../user/session.php';

// تأكد من Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../user/login.php");
    exit();
}

// إضافة عملية شراء جديدة
if(isset($_POST['add_sale'])){
    $car_id = $_POST['car_id'];
    $user_id = $_POST['user_id'];
    $price = $_POST['price'];
    $date = date('Y-m-d H:i:s');

    $stmt = $pdo->prepare("INSERT INTO purchases (car_id,user_id,price,date) VALUES (?,?,?,?)");
    $stmt->execute([$car_id,$user_id,$price,$date]);

    // تحديث حالة السيارة إلى "sold"
    $pdo->prepare("UPDATE cars SET status='sold' WHERE id=?")->execute([$car_id]);
}

// حذف عملية شراء
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    // إعادة حالة السيارة إلى available قبل الحذف
    $sale = $pdo->prepare("SELECT car_id FROM purchases WHERE id=?");
    $sale->execute([$id]);
    $car_id = $sale->fetchColumn();
    if($car_id){
        $pdo->prepare("UPDATE cars SET status='available' WHERE id=?")->execute([$car_id]);
    }

    $pdo->prepare("DELETE FROM purchases WHERE id=?")->execute([$id]);
}

// تعديل عملية شراء
if(isset($_POST['edit_sale'])){
    $id = $_POST['id'];
    $car_id = $_POST['car_id'];
    $user_id = $_POST['user_id'];
    $price = $_POST['price'];

    $stmt = $pdo->prepare("UPDATE purchases SET car_id=?, user_id=?, price=? WHERE id=?");
    $stmt->execute([$car_id,$user_id,$price,$id]);
}

// جلب كل المبيعات مع أسماء السيارات والمستخدمين
$sales_list = $pdo->query("
    SELECT p.id, p.price, p.date, u.username, c.name as car_name
    FROM purchases p
    JOIN users u ON p.user_id=u.id
    JOIN cars c ON p.car_id=c.id
")->fetchAll();

// جلب السيارات المتاحة للبيع
$cars = $pdo->query("SELECT * FROM cars WHERE status='available' AND type='sale'")->fetchAll();
$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة المبيعات</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<h2>إدارة المبيعات</h2>
<p><a href="dashboard.php">العودة للوحة التحكم</a></p>

<h3>إضافة عملية شراء:</h3>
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

    <label>السعر:</label><input type="number" step="0.01" name="price" required>

    <button type="submit" name="add_sale">إضافة</button>
</form>

<h3>قائمة المبيعات:</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>السيارة</th>
        <th>المستخدم</th>
        <th>السعر</th>
        <th>التاريخ</th>
        <th>التحكم</th>
    </tr>
    <?php foreach($sales_list as $s): ?>
    <tr>
        <form method="POST">
            <td>
                <select name="car_id">
                    <?php foreach($cars as $car): ?>
                        <option value="<?php echo $car['id']; ?>" <?php if($car['id']==$s['id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($car['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td>
                <select name="user_id">
                    <?php foreach($users as $user): ?>
                        <option value="<?php echo $user['id']; ?>" <?php if($user['username']==$s['username']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($user['username']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td><input type="number" step="0.01" name="price" value="<?php echo $s['price']; ?>"></td>
            <td><?php echo $s['date']; ?></td>
            <td>
                <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                <button type="submit" name="edit_sale">تعديل</button>
                <a href="?delete=<?php echo $s['id']; ?>" onclick="return confirm('هل تريد حذف هذه العملية؟')">حذف</a>
            </td>
        </form>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
