<?php
include("../includes/role_guard.php");
requireRole("admin");

include("../includes/db.php");

$id = (int) ($_GET['id'] ?? 0);

mysqli_query($conn, "DELETE FROM reservations WHERE car_id = $id");
mysqli_query($conn, "DELETE FROM cars WHERE id = $id");

header("Location: cars.php");
exit();
?>
