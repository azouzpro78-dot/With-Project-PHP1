<?php
require_once '../config/db.php';

try {
    $stmt = $pdo->query("SELECT NOW()"); // مجرد استعلام بسيط
    $row = $stmt->fetch();
    echo "✅ تم الاتصال بقاعدة البيانات بنجاح! الوقت الحالي: " . $row[0];
} catch (PDOException $e) {
    echo "❌ فشل الاتصال بقاعدة البيانات: " . $e->getMessage();
}
?>
