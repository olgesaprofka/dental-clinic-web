<?php
include "db.php";

$name = $_POST['full_name'];
$email = $_POST['email'];
$service = $_POST['service'];
$date = $_POST['appointment_date'];

$sql = "INSERT INTO appointments (full_name, email, service, appointment_date)
        VALUES ('$name', '$email', '$service', '$date')";

mysqli_query($conn, $sql);

header("Location: ../appointment.html");
?>
