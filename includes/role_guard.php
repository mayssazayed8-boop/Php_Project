<?php
include("init.php");

function requireRole($role_required) {
    $scriptDir = str_replace("\\", "/", dirname($_SERVER['SCRIPT_NAME']));
    $currentFolder = basename($scriptDir);
    $basePath = in_array($currentFolder, ['admin', 'agence', 'client']) ? dirname($scriptDir) : $scriptDir;
    $basePath = rtrim($basePath, "/");

    if (!isset($_SESSION['user'])) {
        header("Location: $basePath/login.php");
        exit();
    }

    $user_role = $_SESSION['user']['role'];

    if ($user_role !== $role_required) {
        header("Location: $basePath/index.php");
        exit();
    }
}
?>
