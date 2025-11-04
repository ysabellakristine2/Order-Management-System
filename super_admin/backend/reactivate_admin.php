<?php
require_once '../classes/ClassLoader.php';


if (!$userObj->isSuperAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

$user_id = $_POST['user_id'];
$result = $userObj->activateUser($user_id);

echo json_encode(['success' => true, 'message' => 'User reactivated successfully!']);
?>
