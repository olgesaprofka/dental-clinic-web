<?php
include "backend/db.php";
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
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dentists | DentalCare+</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div style="text-align:right; margin:8px 16px;">
  <a href="admin/login.php" style="padding:6px 10px; background:#007bff; color:#fff; text-decoration:none; border-radius:4px;">Admin Login</a>
</div>

<h2>Our Dentists</h2>

<?php if (mysqli_num_rows($res) == 0) { ?>
  <p>No dentists listed yet.</p>
<?php } else {
  while($row = mysqli_fetch_assoc($res)) { ?>
    <div>
      <h4><?= htmlspecialchars($row['name']) ?></h4>
      <p><?= htmlspecialchars($row['specialty']) ?> – <?= htmlspecialchars($row['experience']) ?></p>
      <p><?= nl2br(htmlspecialchars($row['bio'])) ?></p>
    </div>
<?php  }
} ?>

<a href="index.html">Back to Home</a>

</body>
</html>
