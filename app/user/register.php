<?php
/**
 * صفحة التسجيل - محسنة
 * مع أمان وتحقق كامل
 */

session_start();

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Helpers/Security.php';
require_once __DIR__ . '/../Helpers/Validation.php';
require_once __DIR__ . '/../Helpers/Response.php';
require_once __DIR__ . '/../Models/User.php';

// إذا كان مسجل الدخول بالفعل، إعادة توجيه
if (isset($_SESSION['user_id'])) {
    Response::redirect('home.php');
}

$errors = [];
$message = '';
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // التحقق من CSRF Token
    if (!isset($_POST['csrf_token']) || !Security::verifyCSRFToken($_POST['csrf_token'])) {
        Response::error('خطأ في التحقق من الأمان', null, 403);
    }
    
    // جمع البيانات
    $formData = [
        'name' => Security::clean($_POST['name'] ?? ''),
        'email' => Security::sanitizeEmail($_POST['email'] ?? ''),
        'phone' => Security::clean($_POST['phone'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'password_confirm' => $_POST['password_confirm'] ?? ''
    ];
    
    // التحقق من صحة البيانات
    $validator = new Validation();
    
    $validator->required('name', $formData['name'], 'الاسم');
    $validator->minLength('name', $formData['name'], 3, 'الاسم');
    
    $validator->required('email', $formData['email'], 'البريد الإلكتروني');
    $validator->email('email', $formData['email'], 'البريد الإلكتروني');
    
    if (!empty($formData['phone'])) {
        $validator->phone('phone', $formData['phone'], 'رقم الهاتف');
    }
    
    $validator->required('password', $formData['password'], 'كلمة المرور');
    $validator->strongPassword('password', $formData['password'], 'كلمة المرور');
    
    $validator->required('password_confirm', $formData['password_confirm'], 'تأكيد كلمة المرور');
    $validator->matches('password_confirm', $formData['password_confirm'], $formData['password'], 'تأكيد كلمة المرور', 'كلمة المرور');
    
    $errors = $validator->getErrors();
    
    if (empty($errors)) {
        try {
            $userModel = new User($pdo);
            
            // إنشاء المستخدم
            $userId = $userModel->create(
                $formData['name'],
                $formData['email'],
                $formData['password'],
                $formData['phone'] ?: null,
                'user'
            );
            
            if ($userId) {
                Response::redirect('login.php', 'تم إنشاء الحساب بنجاح! يمكنك تسجيل الدخول الآن', 'success');
            }
            
        } catch (Exception $e) {
            $message = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - شركة السيارات</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: var(--space-xl);
        }
        
        .register-card {
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-2xl);
            padding: var(--space-3xl);
            max-width: 580px;
            width: 100%;
            animation: slideInUp 0.6s ease-out;
        }
        
        .register-header {
            text-align: center;
            margin-bottom: var(--space-2xl);
        }
        
        .register-logo {
            font-size: var(--font-size-3xl);
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: var(--space-sm);
        }
        
        .register-subtitle {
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
        
        .password-requirements {
            font-size: var(--font-size-xs);
            color: var(--gray);
            margin-top: var(--space-xs);
            padding: var(--space-sm);
            background: var(--light);
            border-radius: var(--radius-sm);
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-card">
        <div class="register-header">
            <div class="register-logo">🚗 شركة السيارات</div>
            <p class="register-subtitle">إنشاء حساب جديد</p>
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
                <label for="name" class="form-label">الاسم الكامل</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    class="form-control" 
                    placeholder="أدخل اسمك الكامل"
                    value="<?php echo htmlspecialchars($formData['name'] ?? ''); ?>"
                    required>
                <?php if (isset($errors['name'])): ?>
                    <div class="form-error"><?php echo $errors['name']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control" 
                    placeholder="example@email.com"
                    value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>"
                    required
                    autocomplete="username">
                <?php if (isset($errors['email'])): ?>
                    <div class="form-error"><?php echo $errors['email']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">رقم الهاتف (اختياري)</label>
                <input 
                    type="tel" 
                    id="phone" 
                    name="phone" 
                    class="form-control" 
                    placeholder="05xxxxxxxx"
                    value="<?php echo htmlspecialchars($formData['phone'] ?? ''); ?>">
                <?php if (isset($errors['phone'])): ?>
                    <div class="form-error"><?php echo $errors['phone']; ?></div>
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
                    autocomplete="new-password">
                <div class="password-requirements">
                    يجب أن تحتوي على 8 أحرف على الأقل، حرف كبير، حرف صغير، ورقم
                </div>
                <?php if (isset($errors['password'])): ?>
                    <div class="form-error"><?php echo $errors['password']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password_confirm" class="form-label">تأكيد كلمة المرور</label>
                <input 
                    type="password" 
                    id="password_confirm" 
                    name="password_confirm" 
                    class="form-control" 
                    placeholder="••••••••"
                    required
                    autocomplete="new-password">
                <?php if (isset($errors['password_confirm'])): ?>
                    <div class="form-error"><?php echo $errors['password_confirm']; ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                إنشاء الحساب
            </button>
        </form>

        <div class="form-footer">
            لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a>
        </div>
    </div>
</div>

</body>
</html>
