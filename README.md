# 🚗 Car Company Management System

## نظام إدارة شركة السيارات المتطور

نظام شامل لإدارة شركة سيارات يشمل البيع والتأجير مع لوحة تحكم احترافية.

---

## 🎯 المميزات الرئيسية

### 📊 لوحة تحكم شاملة
- إحصائيات تفصيلية ومباشرة
- تتبع المبيعات والتأجيرات
- إدارة متكاملة للمستخدمين

### 🚗 إدارة السيارات
- إضافة وتعديل وحذف السيارات (CRUD)
- رفع صور متعددة للسيارات
- نظام بحث وفلترة متقدم
- تصنيف السيارات (بيع/تأجير/كلاهما)

### 👥 إدارة المستخدمين
- نظام تسجيل دخول آمن
- تشفير كلمات المرور (bcrypt)
- CSRF Protection
- صلاحيات متعددة (Admin/User)

### 🎨 تصميم UI/UX احترافي
- تصميم عصري وجذاب
- متجاوب مع جميع الأجهزة
- تأثيرات وانتقالات سلسة
- نظام ألوان متناسق

---

## 🛠️ التقنيات المستخدمة

- **Backend**: PHP 8+ (MVC Architecture)
- **Database**: MySQL 8+
- **Frontend**: HTML5, CSS3 (Modern Design System)
- **Security**: PDO Prepared Statements, CSRF Protection, Password Hashing
- **Server**: Laravel Herd (Local Development)

---

## 📁 هيكل المشروع

```
Car_Company_Project_Herd/
├── app/
│   ├── Helpers/              # Security, Validation, Response
│   ├── Models/               # User, Car, Rental, Purchase
│   ├── admin/                # Admin Dashboard & Management
│   └── user/                 # User Pages
├── assets/
│   ├── css/                  # Modern CSS Design System
│   ├── js/                   # JavaScript Files
│   └── uploads/              # Uploaded Images
├── config/
│   └── db.php                # Database Configuration
├── Car_Company_Enhanced.sql  # Database Schema
└── index.php                 # Entry Point
```

---

## 🚀 التثبيت والتشغيل

### المتطلبات
- Laravel Herd (أو XAMPP/WAMP)
- PHP 8.0+
- MySQL 8.0+

### خطوات التثبيت

1. **استيراد قاعدة البيانات**
```bash
mysql -u root -p < Car_Company_Enhanced.sql
```

2. **تحديث إعدادات قاعدة البيانات**
افتح `config/db.php` وتأكد من:
```php
$user = 'root';
$pass = 'sqllogin';  // كلمة مرورك
```

3. **إنشاء مجلد الرفع**
تأكد من وجود مجلد `assets/uploads/` مع صلاحيات الكتابة

4. **تشغيل المشروع**
- باستخدام Laravel Herd: المشروع جاهز مباشرة
- أو افتح المتصفح على: `http://localhost/car-company/`

---

## 👤 حسابات التجربة

### حساب المشرف (Admin)
- **البريد**: admin@company.com
- **كلمة المرور**: admin123

### حساب المستخدم (User)
- **البريد**: user@example.com
- **كلمة المرور**: user123

---

## 🔐 الأمان

تم تطبيق أفضل ممارسات الأمان:
- ✅ تشفير كلمات المرور (bcrypt)
- ✅ Prepared Statements لمنع SQL Injection
- ✅ CSRF Protection
- ✅ Input Validation & Sanitization
- ✅ Session Management محسن
- ✅ File Upload Validation

---

## 📱 الواجهات

### للمستخدم العادي
- تسجيل دخول/إنشاء حساب
- عرض السيارات المتاحة
- بحث وفلترة متقدم
- عرض تفاصيل السيارة

### للمشرف
- لوحة تحكم شاملة
- إدارة السيارات (إضافة/تعديل/حذف)
- إدارة المستخدمين
- إدارة التأجيرات والمبيعات

---

## 🎨 نظام التصميم

### الألوان الرئيسية
- **Primary**: Gradient (Purple to Blue)
- **Success**: Green (#48bb78)
- **Warning**: Orange (#ed8936)
- **Error**: Red (#f56565)

### الخطوط
- Cairo & Tajawal (Arabic Support)
- Modern, Clean Typography

### المكونات
- Cards, Buttons, Forms
- Tables, Alerts, Badges
- Sidebar, Navbar
- Responsive Grid System

---

## 📊 قاعدة البيانات

### الجداول
1. **users** - المستخدمين
2. **cars** - السيارات
3. **car_images** - صور السيارات
4. **purchases** - المبيعات
5. **rentals** - التأجيرات
6. **favorites** - المفضلة
7. **activity_logs** - سجل النشاطات
8. **settings** - الإعدادات

---

## 🔧 التطوير المستقبلي

- [ ] نظام المفضلة كامل
- [ ] نظام الإشعارات
- [ ] تقارير وإحصائيات متقدمة
- [ ] نظام الدفع الإلكتروني
- [ ] API RESTful
- [ ] تطبيق الموبايل

---

## 📞 الدعم

للمساعدة والدعم، يرجى التواصل عبر:
- Email: support@carcompany.com
- GitHub Issues

---

## 📄 الترخيص

هذا المشروع مفتوح المصدر ومتاح للاستخدام التعليمي والتجاري.

---

**تم التطوير بواسطة فريق شركة السيارات المتميزة** 🚗✨
