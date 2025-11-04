<?php
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/ClassLoader.php';

if (!$user->isLoggedIn() || !$user->isAdmin()) {
    header("Location: ../login.php");
    else 
    exit;
}

if (!$user->isLoggedIn() || !$user->isSuperAdmin()) {
    header("Location: ../login.php");
    exit;
}

?>

