<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include "../backend/db.php";
$result = mysqli_query($conn, "SELECT * FROM appointments");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Dashboard | DentalCare+</title>
</head>
<body>

<h2>Admin Panel – Appointments</h2>
<a href="logout.php">Logout</a>
 | <a href="contact_edit.php">Edit Contact</a>
 | <a href="dentists_manage.php">Manage Dentists</a>

<table border="1">
<tr>
  <th>Name</th>
  <th>Email</th>
  <th>Service</th>
  <th>Date</th>
  <th>Status</th>
  <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
  <td><?= $row['full_name'] ?></td>
  <td><?= $row['email'] ?></td>
  <td><?= $row['service'] ?></td>
  <td><?= $row['appointment_date'] ?></td>
  <td><?= $row['status'] ?></td>
  <td>
    <a href="../backend/update_status.php?id=<?= $row['id'] ?>">
      Mark as Viewed
    </a>
  </td>
</tr>
<?php } ?>

</table>

</body>
</html>
