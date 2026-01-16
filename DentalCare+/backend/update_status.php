<?php
include "db.php";

$id = $_GET['id'];

mysqli_query($conn, "UPDATE appointments SET status='Viewed' WHERE id=$id");

header("Location: ../admin/dashboard.php");
?>
