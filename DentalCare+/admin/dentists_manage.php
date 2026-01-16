<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}
include "../backend/db.php";

// Ensure dentists table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS dentists (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  specialty VARCHAR(255),
  experience VARCHAR(100),
  bio TEXT
)");

$res = mysqli_query($conn, "SELECT * FROM dentists ORDER BY id DESC");

?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Dentists</title>
</head>
<body>
<h2>Manage Dentists</h2>
<a href="dashboard.php">Back to Dashboard</a>

<h3>Add New Dentist</h3>
<form action="../backend/add_dentist.php" method="POST">
  <input type="text" name="name" placeholder="Full Name" required><br>
  <input type="text" name="specialty" placeholder="Specialty"><br>
  <input type="text" name="experience" placeholder="Experience (e.g. 8 years)"><br>
  <textarea name="bio" placeholder="Short bio"></textarea><br>
  <button type="submit">Add Dentist</button>
</form>

<h3>Existing Dentists</h3>
<table border="1">
  <tr><th>Name</th><th>Specialty</th><th>Experience</th><th>Action</th></tr>
  <?php while($row = mysqli_fetch_assoc($res)) { ?>
  <tr>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['specialty']) ?></td>
    <td><?= htmlspecialchars($row['experience']) ?></td>
    <td>
      <a href="../backend/delete_dentist.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this dentist?')">Delete</a>
    </td>
  </tr>
  <?php } ?>
</table>

</body>
</html>
