<?php
require_once __DIR__ . '/config/db.php';
$stmt = $pdo->query("DESCRIBE cars");
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>";
print_r($columns);
echo "</pre>";
