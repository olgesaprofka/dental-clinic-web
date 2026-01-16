<?php
session_start();
if (!isset($_SESSION['admin'])) {
    echo 'Unauthorized';
    exit();
}
include "db.php";

$email = mysqli_real_escape_string($conn, $_POST['email']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$hours = mysqli_real_escape_string($conn, $_POST['hours']);

// ensure table
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS contact (
  id INT PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(255),
  phone VARCHAR(50),
  hours VARCHAR(255)
)");

$res = mysqli_query($conn, "SELECT id FROM contact LIMIT 1");
if (mysqli_num_rows($res) > 0) {
    mysqli_query($conn, "UPDATE contact SET email='$email', phone='$phone', hours='$hours' LIMIT 1");
} else {
    mysqli_query($conn, "INSERT INTO contact (email,phone,hours) VALUES ('$email','$phone','$hours')");
}

header('Location: ../admin/contact_edit.php');
exit();
?>
