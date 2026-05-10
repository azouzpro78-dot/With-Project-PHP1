<?php
/**
 * معالج عمليات السلة
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Helpers/Cart.php';
require_once __DIR__ . '/../Helpers/Response.php';
require_once __DIR__ . '/../Models/Car.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    Response::redirect('login.php', 'يجب تسجيل الدخول لإضافة عناصر للسلة', 'warning');
}

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;
$type = $_GET['type'] ?? 'sale'; // sale or rent
$days = $_GET['days'] ?? 1;

if (!$id && $action !== 'clear') {
    Response::redirect('home.php');
}

$carModel = new Car($pdo);

switch ($action) {
    case 'add':
        $car = $carModel->findById($id);
        if ($car) {
            $price = ($type === 'rent') ? $car['rental_price_per_day'] : $car['price'];
            
            // التأكد من أن النوع متاح
            if ($type === 'rent' && $car['type'] === 'sale') {
                Response::redirect('home.php', 'هذه السيارة للبيع فقط', 'error');
            }
            if ($type === 'sale' && $car['type'] === 'rent') {
                Response::redirect('home.php', 'هذه السيارة للإيجار فقط', 'error');
            }
            
            if (Cart::add($id, $type, $price, $car['name'], $car['image'], $days)) {
                Response::redirect('cart.php', 'تمت الإضافة للسلة بنجاح', 'success');
            } else {
                Response::redirect('cart.php', 'السيارة موجودة بالفعل في السلة', 'info');
            }
        }
        break;
        
    case 'remove':
        $key = $_GET['key'] ?? '';
        Cart::remove($key);
        Response::redirect('cart.php', 'تم حذف العنصر من السلة', 'success');
        break;
        
    case 'clear':
        Cart::clear();
        Response::redirect('cart.php', 'تم تفريغ السلة', 'success');
        break;
        
    default:
        Response::redirect('home.php');
}
