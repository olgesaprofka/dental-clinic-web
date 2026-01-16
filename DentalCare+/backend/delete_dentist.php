<?php
session_start();
if (!isset($_SESSION['admin'])) {
    echo 'Unauthorized';
    exit();
}
include "db.php";

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    mysqli_query($conn, "DELETE FROM dentists WHERE id=$id LIMIT 1");
}

header('Location: ../admin/dentists_manage.php');
exit();
?>
