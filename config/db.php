<?php
/**
 * Database Connection Configuration
 * ملف الاتصال بقاعدة البيانات
 */

// إعدادات الاتصال
$host = 'localhost';
$db   = 'car_company';
$user = 'root';
$pass = 'Azouz779149654';
$charset = 'utf8mb4';

// DSN String
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// خيارات PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    die("خطأ في الاتصال بقاعدة البيانات.");
}
