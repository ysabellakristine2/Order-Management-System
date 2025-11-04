<?php
require_once '../classes/ClassLoader.php';

if (!$userObj->isSuperAdmin()) {
    echo json_encode([]);
    exit;
}

// Fetch all admins except superadmins
$admins = $userObj->executeQuery("SELECT user_id, username, role, account_status FROM users WHERE role IN ('admin')");
echo json_encode($admins);

?>
