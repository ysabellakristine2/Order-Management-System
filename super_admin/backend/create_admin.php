<?php
require_once '../classes/ClassLoader.php';


if (!$userObj->isSuperAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$result = $userObj->registerAdminUser($username, $email, $password, 'admin', $_SESSION['user_id']);
if ($result) {
    echo json_encode(['success' => true, 'message' => 'Admin created successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to create admin']);
}
?>
