<?php  
require_once 'Database.php';
require_once 'Order.php';
require_once 'User.php';
require_once 'Product.php';

$databaseObj= new Database();
$conn = $databaseObj->getPdo();
$orderObj = new Order($conn);
$userObj = new User();
$productObj = new Product();
$userObj->startSession();
?>