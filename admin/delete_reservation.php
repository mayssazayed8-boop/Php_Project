<?php
include("../includes/role_guard.php");
requireRole("admin");

include("../includes/db.php");

$id = (int) ($_GET['id'] ?? 0);

mysqli_query($conn, "DELETE FROM reservations WHERE id = $id");

header("Location: reservations.php");
exit();
?>
