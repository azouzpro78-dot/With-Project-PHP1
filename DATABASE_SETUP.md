# تعليمات إنشاء قاعدة البيانات
# Database Creation Instructions

## الطريقة الأولى: باستخدام الملفات الدفعية (موصى بها)

### 1. إنشاء قاعدة البيانات المحسنة (مع بيانات تجريبية)
- انقر نقراً مزدوجاً على ملف: `create_database.bat`
- أو من موجه الأوامر:
```cmd
create_database.bat
```

هذا الملف سينشئ:
- قاعدة بيانات car_company
- جميع الجداول المحسنة
- بيانات تجريبية (مستخدمين، سيارات)
- حسابات افتراضية للتجربة

### 2. إنشاء قاعدة البيانات الأساسية (بدون بيانات)
- انقر نقراً مزدوجاً على ملف: `create_database_basic.bat`
- أو من موجه الأوامر:
```cmd
create_database_basic.bat
```

---

## الطريقة الثانية: يدوياً من سطر أوامر MySQL

### الخطوة 1: فتح موجه الأوامر
اضغط `Win + R` ثم اكتب `cmd` واضغط Enter

### الخطوة 2: الانتقال لمجلد المشروع
```cmd
cd "d:\مشروع\مشروع php 2\Car_Company_Project_Herd"
```

### الخطوة 3: تنفيذ أحد الأوامر التالية

#### لـ Laravel Herd:
```cmd
"C:\Users\%USERNAME%\.config\herd\bin\mysql.exe" -u root -psqllogin < Car_Company_Enhanced.sql
```

#### لـ XAMPP:
```cmd
"C:\xampp\mysql\bin\mysql.exe" -u root -p < Car_Company_Enhanced.sql
```
ثم أدخل كلمة المرور عند الطلب (غالباً فارغة في XAMPP)

#### لـ WAMP:
```cmd
"C:\wamp64\bin\mysql\mysql8.0.31\bin\mysql.exe" -u root -p < Car_Company_Enhanced.sql
```

---

## الطريقة الثالثة: باستخدام MySQL Command Line Client

### الخطوة 1: فتح MySQL من قائمة Start
ابحث عن "MySQL Command Line Client" وافتحه

### الخطوة 2: إدخال كلمة المرور
أدخل كلمة مرور root (في حالتك: `sqllogin`)

### الخطوة 3: تنفيذ الملف
```sql
source d:/مشروع/مشروع php 2/Car_Company_Project_Herd/Car_Company_Enhanced.sql
```

أو:
```sql
\. d:/مشروع/مشروع php 2/Car_Company_Project_Herd/Car_Company_Enhanced.sql
```

---

## التحقق من نجاح الإنشاء

بعد تنفيذ أي من الطرق السابقة، تحقق من القاعدة:

```cmd
mysql -u root -psqllogin -e "SHOW DATABASES LIKE 'car_company';"
```

أو ادخل لـ MySQL وشاهد الجداول:
```sql
mysql -u root -psqllogin car_company

SHOW TABLES;
```

يجب أن ترى:
- users
- cars
- car_images
- purchases
- rentals
- favorites
- activity_logs
- settings

---

## بيانات الاتصال

📌 **معلومات قاعدة البيانات:**
- **اسم القاعدة:** car_company
- **المضيف:** localhost
- **اسم المستخدم:** root
- **كلمة المرور:** sqllogin
- **الترميز:** utf8mb4

---

## الحسابات الافتراضية (في النسخة المحسنة)

### 👤 حساب المدير (Admin)
- **البريد:** admin@company.com
- **كلمة المرور:** admin123

### 👤 حساب مستخدم (User)
- **البريد:** user@example.com
- **كلمة المرور:** user123

---

## حل المشاكل الشائعة

### المشكلة 1: "mysql: command not found"
**الحل:** تأكد من مسار MySQL في الملف الدفعي

### المشكلة 2: "Access denied for user 'root'"
**الحل:** تأكد من كلمة مرور MySQL الصحيحة

### المشكلة 3: "Database already exists"
**الحل:** احذف القاعدة القديمة أولاً:
```sql
mysql -u root -psqllogin -e "DROP DATABASE IF EXISTS car_company;"
```
ثم أعد تنفيذ السكريبت

### المشكلة 4: يظهر رموز غريبة بدل العربية
**الحل:** تأكد من:
- الملف محفوظ بترميز UTF-8
- MySQL يستخدم utf8mb4
- تنفيذ الأمر: `chcp 65001` قبل التشغيل

---

## ملاحظات مهمة

⚠️ **تحذير:** إذا كانت القاعدة موجودة مسبقاً، سيتم استبدالها!

✅ **نصيحة:** استخدم النسخة المحسنة (Enhanced) للحصول على جميع المميزات

📝 **تذكر:** احفظ نسخة احتياطية من بياناتك قبل إعادة إنشاء القاعدة

---

## للمزيد من المساعدة

إذا واجهت أي مشكلة، تأكد من:
1. ✅ MySQL يعمل بشكل صحيح
2. ✅ اسم المستخدم وكلمة المرور صحيحة
3. ✅ المسار للـ mysql.exe صحيح
4. ✅ لديك صلاحيات إنشاء قواعد بيانات
