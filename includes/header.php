<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;
$role = $user['role'] ?? null;
$scriptDir = str_replace("\\", "/", dirname($_SERVER['SCRIPT_NAME']));
$currentFolder = basename($scriptDir);
$basePath = in_array($currentFolder, ['admin', 'agence', 'client']) ? dirname($scriptDir) : $scriptDir;
$basePath = rtrim($basePath, "/");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Car Rental</title>
    <link rel="stylesheet" href="<?= $basePath ?>/css/style.css">
</head>
<body>

<nav>
    <h2>Car Rental</h2>

    <ul>

        <!-- ALWAYS visible -->
        

        <?php if(!$user): ?>

            <!-- NOT logged in -->
            <li><a href="<?= $basePath ?>/login.php">Connexion</a></li>
            <li><a href="<?= $basePath ?>/register.php">Inscription</a></li>

        <?php else: ?>

            <!-- CLIENT -->
            <?php if($role == "client"): ?>

                <li><a href="<?= $basePath ?>/client/dashboard.php">Dashboard</a></li>

                <li class="dropdown">

                    <a href="#">Mon Profil ▼</a>

                    <ul class="dropdown-menu">
                        <li><a href="<?= $basePath ?>/client/dashboard.php">Tableau de bord</a></li>
                        <li><a href="<?= $basePath ?>/client/profile.php">Mon Profil</a></li>
                        <li><a href="<?= $basePath ?>/logout.php">Déconnexion</a></li>
                    </ul>

                </li>

            <?php endif; ?>

            <!-- AGENCE -->
            <?php if($role == "agence"): ?>

               
                <li><a href="<?= $basePath ?>/agence/dashboard.php">Dashboard</a></li>
                <li><a href="<?= $basePath ?>/agence/reservations.php">Réservations</a></li>
                <li><a href="<?= $basePath ?>/agence/add_car.php">Ajouter voiture</a></li>
                <li><a href="<?= $basePath ?>/logout.php">Logout</a></li>

            <?php endif; ?>

            <!-- ADMIN -->
            <?php if($role == "admin"): ?>

                <li><a href="<?= $basePath ?>/admin/dashboard.php">Admin</a></li>
                <li><a href="<?= $basePath ?>/logout.php">Logout</a></li>

            <?php endif; ?>

        <?php endif; ?>

    </ul>
</nav>
