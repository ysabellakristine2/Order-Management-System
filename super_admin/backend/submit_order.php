<?php
require_once __DIR__ . '/../classes/ClassLoader.php'; // make sure path is correct

if (!isset($_POST['cart'])) {
    exit("No cart received");
}

if (!isset($_SESSION['user_id'])) {
    exit("Not logged in.");
}

$cart = json_decode($_POST['cart'], true);

// calculate total
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

// convert cart to text
$itemsText = "";
foreach ($cart as $item) {
    $itemsText .= $item['name'] . " x" . $item['quantity'] . ", ";
}
$itemsText = rtrim($itemsText, ", ");

$cashier_id = $_SESSION['user_id'];

try {
    $stmt = $conn->prepare("
        INSERT INTO orders (items, total_amount, cashier_id)
        VALUES (:items, :total, :cashier_id)
    ");
    $stmt->execute([
        ':items' => $itemsText,
        ':total' => $total,
        ':cashier_id' => $cashier_id
    ]);

    echo "Order Saved";

} catch (PDOException $e) {
    echo "DB Error: " . $e->getMessage();
}
