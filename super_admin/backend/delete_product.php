<?php
require_once '../classes/ClassLoader.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $productObj->deleteProduct((int)$_POST['id']);
    header("Location: ../index.php#manage-menu");
    exit;
}
?>
