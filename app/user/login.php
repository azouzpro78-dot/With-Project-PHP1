<?php
/**
 * صفحة تسجيل الدخول - محسنة
 */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(0, '/');
    session_start();
}

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Helpers/Security.php';
require_once __DIR__ . '/../Helpers/Validation.php';
require_once __DIR__ . '/../Helpers/Response.php';
require_once __DIR__ . '/../Models/User.php';

// إذا كان مسجل الدخول بالفعل، إعادة توجيه
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        Response::redirect('../admin/dashboard.php');
    } else {
        Response::redirect('home.php');
    }
}

$errors = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // التحقق من CSRF Token
    if (!isset($_POST['csrf_token']) || !Security::verifyCSRFToken($_POST['csrf_token'])) {
        $message = 'هناك مشكلة في التحقق من الأمان، يرجى تحديث الصفحة والمحاولة مرة أخرى.';
    } else {
        $email = Security::sanitizeEmail($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $validator = new Validation();
        
        if (!$validator->required('email', $email, 'البريد الإلكتروني')) {
            $errors = array_merge($errors, $validator->getErrors());
        }
        
        if (!$validator->required('password', $password, 'كلمة المرور')) {
            $errors = array_merge($errors, $validator->getErrors());
        }
        
        if (empty($errors)) {
            try {
                $userModel = new User($pdo);
                $user = $userModel->authenticate($email, $password);
                
                if ($user) {
                    Security::regenerateSession();
                    
                    $_SESSION['loggedin'] = true;
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['name'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['last_activity'] = time();
                    
                    if ($user['role'] === 'admin') {
                        Response::redirect('../admin/dashboard.php', 'مرحباً بك في لوحة الإدارة', 'success');
                    } else {
                        Response::redirect('home.php', 'مرحباً بك!', 'success');
                    }
                } else {
                    $message = 'البريد الإلكتروني أو كلمة المرور غير صحيحة';
                }
                
            } catch (Exception $e) {
                $message = $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - شركة السيارات</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: var(--space-xl);
        }
        .login-card {
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-2xl);
            padding: var(--space-3xl);
            max-width: 480px;
            width: 100%;
            animation: slideInUp 0.6s ease-out;
        }
        .login-header {
            text-align: center;
            margin-bottom: var(--space-2xl);
        }
        .login-logo {
            font-size: var(--font-size-3xl);
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: var(--space-sm);
        }
        .login-subtitle {
            color: var(--gray);
            font-size: var(--font-size-base);
        }
        .form-footer {
            margin-top: var(--space-xl);
            text-align: center;
            color: var(--gray);
        }
        .form-footer a {
            color: var(--primary);
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">🚗 شركة السيارات</div>
            <p class="login-subtitle">تسجيل الدخول إلى حسابك</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-error">
                <span>⚠️</span>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <?php echo Security::csrfField(); ?>
            
            <div class="form-group">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control" 
                    placeholder="example@email.com"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required
                    autocomplete="username">
                <?php if (isset($errors['email'])): ?>
                    <div class="form-error"><?php echo $errors['email']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">كلمة المرور</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="••••••••"
                    required
                    autocomplete="current-password">
                <?php if (isset($errors['password'])): ?>
                    <div class="form-error"><?php echo $errors['password']; ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                تسجيل الدخول
            </button>
        </form>

        <div class="form-footer">
            ليس لديك حساب؟ <a href="register.php">إنشاء حساب جديد</a>
        </div>
        
        <!-- معلومات تجريبية -->
        <div style="margin-top: var(--space-2xl); padding: var(--space-lg); background: var(--light); border-radius: var(--radius-md); text-align: center;">
            <p style="font-size: var(--font-size-sm); color: var(--gray-dark); margin: 0;">
                <strong>للتجربة:</strong><br>
                Admin: admin@company.com / admin123<br>
                User: user@example.com / user123
            </p>
        </div>
    </div>
</div>

</body>
</html>