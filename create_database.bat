@echo off
chcp 65001 > nul
echo ====================================
echo إنشاء قاعدة بيانات Car Company
echo Creating Car Company Database
echo ====================================
echo.

REM تحديد مسار MySQL - تعديل حسب تثبيت MySQL لديك
REM MySQL Path - modify according to your MySQL installation

REM إذا كنت تستخدم Laravel Herd
SET MYSQL_PATH="C:\Users\%USERNAME%\.config\herd\bin\mysql.exe"

REM إذا كنت تستخدم XAMPP، استخدم هذا بدلاً:
REM SET MYSQL_PATH="C:\xampp\mysql\bin\mysql.exe"

REM إذا كنت تستخدم WAMP، استخدم هذا:
REM SET MYSQL_PATH="C:\wamp64\bin\mysql\mysql8.0.31\bin\mysql.exe"

echo.
echo [1/3] جاري الاتصال بـ MySQL...
echo Connecting to MySQL...
echo.

REM تنفيذ ملف SQL المحسن
echo [2/3] جاري إنشاء قاعدة البيانات...
echo Creating database...
echo.

%MYSQL_PATH% -u root -psqllogin < "Car_Company_Enhanced.sql"

IF %ERRORLEVEL% EQU 0 (
    echo.
    echo [3/3] ✓ تم إنشاء قاعدة البيانات بنجاح!
    echo Database created successfully!
    echo.
    echo ====================================
    echo تفاصيل الاتصال:
    echo Connection Details:
    echo ====================================
    echo Database Name: car_company
    echo Host: localhost
    echo Username: root
    echo Password: sqllogin
    echo ====================================
    echo.
    echo المستخدمين الافتراضيين:
    echo Default Users:
    echo ====================================
    echo Admin:
    echo   Email: admin@company.com
    echo   Password: admin123
    echo.
    echo User:
    echo   Email: user@example.com
    echo   Password: user123
    echo ====================================
) ELSE (
    echo.
    echo ✗ حدث خطأ أثناء إنشاء قاعدة البيانات
    echo Error creating database
    echo.
    echo تأكد من:
    echo Please check:
    echo 1. MySQL يعمل
    echo 2. اسم المستخدم وكلمة المرور صحيحة
    echo 3. مسار MySQL صحيح في السكريبت
)

echo.
pause
