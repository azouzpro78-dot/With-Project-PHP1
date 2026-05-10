<?php
require_once __DIR__ . '/config/db.php';
$stmt = $pdo->query("SHOW COLUMNS FROM cars LIKE 'rental_price_per_day'");
$col = $stmt->fetch(PDO::FETCH_ASSOC);
print_r($col);
