<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Helpers/Response.php';

if (!isset($_SESSION['user_id'])) { Response::redirect('login.php'); }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <title>الملف الشخصي</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="container navbar-content">
        <ul class="navbar-nav"><li><a href="home.php">الرئيسية</a></li></ul>
    </div>
</nav>
<div class="container" style="padding: 50px;">
    <h1>👤 الملف الشخصي</h1>
    <div class="card" style="padding: 20px; margin-top: 20px;">
        <p><strong>الاسم:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
        <p><strong>البريد:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
        <p><strong>الدور:</strong> <?php echo htmlspecialchars($_SESSION['role']); ?></p>
    </div>
    <br>
    <a href="home.php" class="btn btn-outline">عودة</a>
</div>
</body>
</html>
