<?php
require_once __DIR__ . '/../classes/ClassLoader.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $price = $_POST['price'];


    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $upload_dir = realpath(__DIR__ . '/../../');

    if ($upload_dir !== false) {
        $upload_dir = $upload_dir . '/uploads/';
    } else {

        $upload_dir = __DIR__ . '/../../uploads/';
    }

    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }


    $target_path = $upload_dir . basename($image_name);
    move_uploaded_file($image_tmp, $target_path);
    $added_by = $_SESSION['user_id'] ?? 1;

    $data = [
        'name' => $name,
        'price' => $price,
        'image_path' => $image_name,
        'added_by' => $added_by,
    ];

    $success = $productObj->addProduct($data);

  
    if ($success) {
        header('Location: ../index.php?success=1');
        exit;
    } else {
        echo "Failed to add product.";
    }
}
