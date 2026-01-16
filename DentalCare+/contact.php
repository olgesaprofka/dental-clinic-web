<?php
include "backend/db.php";
// get contact info
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS contact (
  id INT PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(255),
  phone VARCHAR(50),
  hours VARCHAR(255)
)");
$res = mysqli_query($conn, "SELECT * FROM contact LIMIT 1");
$c = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact | DentalCare+</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div style="text-align:right; margin:8px 16px;">
  <a href="admin/login.php" style="padding:6px 10px; background:#007bff; color:#fff; text-decoration:none; border-radius:4px;">Admin Login</a>
</div>

<h2>Contact Us</h2>
<p>Email: <?= htmlspecialchars($c['email'] ?? 'dentalcare@email.com') ?></p>
<p>Phone: <?= htmlspecialchars($c['phone'] ?? '+355 00 000 000') ?></p>
<p>Working Hours: <?= htmlspecialchars($c['hours'] ?? 'Mon–Fri, 09:00–17:00') ?></p>

<a href="index.html">Back to Home</a>

</body>
</html>
