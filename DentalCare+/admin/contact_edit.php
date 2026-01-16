<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}
include "../backend/db.php";

// Ensure contact table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS contact (
  id INT PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(255),
  phone VARCHAR(50),
  hours VARCHAR(255)
)");

$res = mysqli_query($conn, "SELECT * FROM contact LIMIT 1");
$contact = mysqli_fetch_assoc($res);

?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Contact Details</title>
</head>
<body>
<h2>Edit Contact Details</h2>
<a href="dashboard.php">Back to Dashboard</a>

<form action="../backend/update_contact.php" method="POST">
  <label>Email:</label><br>
  <input type="email" name="email" value="<?= htmlspecialchars($contact['email'] ?? '') ?>" required><br>
  <label>Phone:</label><br>
  <input type="text" name="phone" value="<?= htmlspecialchars($contact['phone'] ?? '') ?>" required><br>
  <label>Working Hours:</label><br>
  <input type="text" name="hours" value="<?= htmlspecialchars($contact['hours'] ?? '') ?>" required><br>
  <button type="submit">Save</button>
</form>

</body>
</html>
