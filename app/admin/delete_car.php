<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Models/Car.php';
require_once __DIR__ . '/../Helpers/Response.php';

if (isset($_GET['id'])) {
    $carModel = new Car($pdo);
    $result = $carModel->delete($_GET['id']);
    
    if ($result) {
        Response::redirect('cars.php', 'تم حذف السيارة بنجاح', 'success');
    } else {
        Response::redirect('cars.php', 'حدث خطأ أثناء الحذف', 'danger');
    }
} else {
    Response::redirect('cars.php');
}
