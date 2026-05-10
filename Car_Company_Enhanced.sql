-- ==================================================
-- Car Company - Enhanced Database Schema
-- ==================================================
-- هذا الملف يحتوي على القاعدة المحسنة مع جميع التحسينات
-- يمكن تنفيذه مباشرة على MySQL
-- ==================================================

-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS car_company CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE car_company;

-- ==================================================
-- 1. جدول المستخدمين (Users) - محسن
-- ==================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes للأداء
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================================================
-- 2. جدول السيارات (Cars) - محسن
-- ==================================================
CREATE TABLE IF NOT EXISTS cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    model VARCHAR(100) NOT NULL,
    year YEAR DEFAULT NULL,
    color VARCHAR(50) DEFAULT NULL,
    mileage INT DEFAULT 0 COMMENT 'المسافة المقطوعة بالكيلومتر',
    description TEXT DEFAULT NULL,
    features TEXT DEFAULT NULL COMMENT 'JSON array of features',
    
    -- الأسعار
    price DECIMAL(10, 2) NOT NULL COMMENT 'سعر البيع',
    rental_price_per_day DECIMAL(10, 2) DEFAULT NULL COMMENT 'سعر التأجير اليومي',
    
    -- التصنيف والحالة
    type ENUM('sale', 'rent', 'both') NOT NULL DEFAULT 'sale',
    status ENUM('available', 'sold', 'rented', 'maintenance') NOT NULL DEFAULT 'available',
    
    -- الصورة الرئيسية
    image VARCHAR(255) DEFAULT 'default-car.jpg',
    
    -- التواريخ
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes للأداء
    INDEX idx_status (status),
    INDEX idx_type (type),
    INDEX idx_price (price),
    INDEX idx_year (year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================================================
-- 3. جدول صور السيارات (Car Images)
-- ==================================================
CREATE TABLE IF NOT EXISTS car_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id INT NOT NULL,
    filename VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE COMMENT 'الصورة الرئيسية',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE,
    INDEX idx_car_id (car_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================================================
-- 4. جدول المشتريات (Purchases)
-- ==================================================
CREATE TABLE IF NOT EXISTS purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT DEFAULT NULL,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL DEFAULT NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE RESTRICT,
    INDEX idx_user_id (user_id),
    INDEX idx_car_id (car_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================================================
-- 5. جدول التأجيرات (Rentals)
-- ==================================================
CREATE TABLE IF NOT EXISTS rentals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    rent_start DATE NOT NULL,
    rent_end DATE NOT NULL,
    days_count INT GENERATED ALWAYS AS (DATEDIFF(rent_end, rent_start) + 1) STORED,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'active', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE RESTRICT,
    INDEX idx_user_id (user_id),
    INDEX idx_car_id (car_id),
    INDEX idx_status (status),
    INDEX idx_dates (rent_start, rent_end)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================================================
-- 6. جدول المفضلة (Favorites) - جديد
-- ==================================================
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (user_id, car_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================================================
-- 7. جدول سجل النشاطات (Activity Logs) - جديد
-- ==================================================
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    action VARCHAR(100) NOT NULL COMMENT 'نوع العملية',
    entity_type VARCHAR(50) DEFAULT NULL COMMENT 'نوع الكيان (car, user, etc)',
    entity_id INT DEFAULT NULL COMMENT 'معرف الكيان',
    description TEXT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================================================
-- 8. جدول الإعدادات (Settings) - جديد
-- ==================================================
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT DEFAULT NULL,
    description VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================================================
-- إدخال البيانات الأولية
-- ==================================================

-- مستخدم Admin افتراضي (كلمة المرور: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@company.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE name = name;

-- مستخدم تجريبي (كلمة المرور: user123)
INSERT INTO users (name, email, phone, password, role) VALUES
('محمد أحمد', 'user@example.com', '0501234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user')
ON DUPLICATE KEY UPDATE name = name;

-- بيانات تجريبية للسيارات
INSERT INTO cars (name, model, year, color, mileage, description, features, price, rental_price_per_day, type, status, image) VALUES
('تويوتا كامري', '2024', 2024, 'أبيض', 5000, 'سيارة عائلية فاخرة بحالة ممتازة', '["مكيف هواء", "نظام ملاحة GPS", "كاميرا خلفية", "مقاعد جلدية"]', 95000.00, 150.00, 'both', 'available', 'camry-2024.jpg'),
('هوندا أكورد', '2023', 2023, 'أسود', 12000, 'سيارة سيدان رياضية', '["مكيف هواء", "نظام صوتي متطور", "فتحة سقف"]', 85000.00, 130.00, 'both', 'available', 'accord-2023.jpg'),
('BMW X5', '2024', 2024, 'رمادي', 3000, 'سيارة SUV فاخرة', '["دفع رباعي", "مقاعد جلدية", "نظام ملاحة", "شاشة كبيرة"]', 250000.00, 350.00, 'both', 'available', 'bmw-x5.jpg'),
('مرسيدس C-Class', '2023', 2023, 'فضي', 8000, 'سيارة سيدان فاخرة', '["مقاعد جلدية", "نظام صوتي Burmester", "أضواء LED"]', 180000.00, 250.00, 'sale', 'available', 'mercedes-c.jpg'),
('نيسان باترول', '2024', 2024, 'ذهبي', 2000, 'سيارة دفع رباعي قوية', '["دفع رباعي", "7 مقاعد", "نظام تحكم بالتضاريس"]', 210000.00, 300.00, 'rent', 'available', 'patrol-2024.jpg')
ON DUPLICATE KEY UPDATE name = name;

-- إعدادات النظام الافتراضية
INSERT INTO settings (setting_key, setting_value, description) VALUES
('site_name', 'شركة السيارات المتميزة', 'اسم الموقع'),
('site_email', 'info@carcompany.com', 'البريد الإلكتروني'),
('site_phone', '0500000000', 'رقم الهاتف'),
('max_rental_days', '30', 'أقصى عدد أيام للتأجير'),
('min_rental_days', '1', 'أدنى عدد أيام للتأجير')
ON DUPLICATE KEY UPDATE setting_value = setting_value;

-- ==================================================
-- نهاية السكريبت
-- ==================================================

-- رسالة نجاح
SELECT 'تم إنشاء قاعدة البيانات المحسنة بنجاح!' AS Status;
