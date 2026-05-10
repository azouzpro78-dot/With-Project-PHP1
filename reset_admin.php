<?php
/**
 * سكربت إعادة تعيين حساب المدير
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/app/Models/User.php';

try {
    $userModel = new User($pdo);
    
    // بيانات المدير
    $adminData = [
        'name' => 'Admin',
        'email' => 'admin@company.com',
        'password' => 'admin123',
        'role' => 'admin',
        'is_active' => 1
    ];
    
    echo "<h1>Admin Reset Tool</h1>";
    
    // التحقق مما إذا كان موجوداً
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$adminData['email']]);
    $existingAdmin = $stmt->fetch();
    
    if ($existingAdmin) {
        echo "<p>Admin user exists. Updating password...</p>";
        // تحديث كلمة المرور
        $hashedPassword = password_hash($adminData['password'], PASSWORD_BCRYPT);
        $updateStmt = $pdo->prepare("UPDATE users SET password = ?, role = 'admin', is_active = 1 WHERE email = ?");
        $updateStmt->execute([$hashedPassword, $adminData['email']]);
        echo "<p style='color: green;'>✅ Password updated successfully!</p>";
    } else {
        echo "<p>Admin user does not exist. Creating new one...</p>";
        // إنشاء مستخدم جديد
        $userModel->create(
            $adminData['name'],
            $adminData['email'],
            $adminData['password'],
            null,
            'admin'
        );
        echo "<p style='color: green;'>✅ Admin account created successfully!</p>";
    }

    echo "<hr>";
    echo "<h3>Admin Credentials:</h3>";
    echo "Email: <strong>admin@company.com</strong><br>";
    echo "Password: <strong>admin123</strong><br>";
    
    echo "<br><a href='app/user/login.php'>Go to Login Page</a>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
