<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: login.php");
include 'db.php';
$diets = mysqli_query($conn, "SELECT * FROM diet_plans ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
<h2>User Dashboard</h2>
<a href="logout.php">Logout</a>
<h3>Available Diet Plans:</h3>
<ul>
<?php while($diet = mysqli_fetch_assoc($diets)): ?>
    <li><strong><?= $diet['title'] ?></strong>: <?= $diet['description'] ?></li>
<?php endwhile; ?>
</ul>
</body>
</html>
