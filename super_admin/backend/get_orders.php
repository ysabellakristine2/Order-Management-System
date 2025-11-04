<?php
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/ClassLoader.php';

$stmt = $conn->prepare("
    SELECT o.order_id, o.items, o.total_amount, o.date_added, u.username AS cashier
    FROM orders o
    JOIN users u ON o.cashier_id = u.user_id
    ORDER BY o.date_added ASC
");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($orders);