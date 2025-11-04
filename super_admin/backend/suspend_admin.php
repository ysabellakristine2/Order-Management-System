<?php
require_once '../classes/ClassLoader.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

if (!$userObj->isSuperAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

$user_id = $_POST['user_id'];
$result = $userObj->suspendUser($user_id);

echo json_encode(['success' => true, 'message' => 'User suspended successfully']);
?>
