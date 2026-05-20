<?php
include("../includes/role_guard.php");
requireRole("admin");

include("../includes/db.php");

$id = (int) ($_GET['id'] ?? 0);
$role = $_GET['role'] ?? 'client';

if($role === 'client'){
    mysqli_query($conn, "DELETE FROM reservations WHERE client_id = $id");
    mysqli_query($conn, "DELETE FROM users WHERE id = $id AND role = 'client'");
    header("Location: clients.php");
    exit();
}

if($role === 'agence'){
    mysqli_query($conn, "
        DELETE r FROM reservations r
        INNER JOIN cars c ON r.car_id = c.id
        WHERE c.agence_id = $id
    ");
    mysqli_query($conn, "DELETE FROM cars WHERE agence_id = $id");
    mysqli_query($conn, "DELETE FROM users WHERE id = $id AND role = 'agence'");
    header("Location: agences.php");
    exit();
}

header("Location: dashboard.php");
exit();
?>
