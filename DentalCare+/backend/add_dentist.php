<?php
session_start();
if (!isset($_SESSION['admin'])) {
    echo 'Unauthorized';
    exit();
}
include "db.php";

$name = mysqli_real_escape_string($conn, $_POST['name']);
$specialty = mysqli_real_escape_string($conn, $_POST['specialty']);
$experience = mysqli_real_escape_string($conn, $_POST['experience']);
$bio = mysqli_real_escape_string($conn, $_POST['bio']);

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS dentists (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  specialty VARCHAR(255),
  experience VARCHAR(100),
  bio TEXT
)");

mysqli_query($conn, "INSERT INTO dentists (name,specialty,experience,bio) VALUES ('$name','$specialty','$experience','$bio')");

header('Location: ../admin/dentists_manage.php');
exit();
?>
