<?php
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/ClassLoader.php';

if (!$userObj->isLoggedIn() || !$userObj->isAdmin()) {
    header("Location: login.php");
    exit;
}

if (!$userObj->isLoggedIn() || !$userObj->isSuperAdmin()) {
    header("Location: login.php");
    exit;
}

?>

