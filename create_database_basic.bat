@echo off
chcp 65001 > nul
echo ====================================
echo إنشاء قاعدة بيانات Car Company (نسخة أساسية)
echo Creating Car Company Database (Basic Version)
echo ====================================
echo.

REM تحديد مسار MySQL
SET MYSQL_PATH="C:\Users\%USERNAME%\.config\herd\bin\mysql.exe"

REM للـ XAMPP:
REM SET MYSQL_PATH="C:\xampp\mysql\bin\mysql.exe"

echo.
echo جاري إنشاء قاعدة البيانات الأساسية...
echo Creating basic database...
echo.

%MYSQL_PATH% -u root -psqllogin < "Car_Company.sql"

IF %ERRORLEVEL% EQU 0 (
    echo.
    echo ✓ تم إنشاء قاعدة البيانات الأساسية بنجاح!
    echo Basic database created successfully!
    echo.
    echo Database: car_company
    echo Username: root
    echo Password: sqllogin
) ELSE (
    echo.
    echo ✗ حدث خطأ
    echo Error occurred
)

echo.
pause
