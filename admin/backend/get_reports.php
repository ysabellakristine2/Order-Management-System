<?php
require_once __DIR__ . '/../classes/ClassLoader.php'; // This loads Database.php and sets $conn

if (!isset($conn)) {
    die(json_encode(['error' => 'Database connection not found']));
}

// Get optional date filters
$startDate = !empty($_GET['start']) ? $_GET['start'] : null;
$endDate   = !empty($_GET['end']) ? $_GET['end'] : null;

$sql = "
    SELECT o.order_id, o.items, o.total_amount, o.date_added, u.username AS cashier
    FROM orders o
    JOIN users u ON o.cashier_id = u.user_id
";

$params = [];
if ($startDate && $endDate) {
    $sql .= " WHERE DATE(o.date_added) BETWEEN :start AND :end";
    $params[':start'] = $startDate;
    $params[':end'] = $endDate;
}

$sql .= " ORDER BY o.date_added ASC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($orders);
