<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Diet Platform</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1>Welcome to Online Diet Platform</h1>
<?php if(isset($_SESSION['user_id'])): ?>
    <a href="dashboard.php">Dashboard</a> |
    <a href="logout.php">Logout</a>
<?php else: ?>
    <a href="login.php">Login</a> |
    <a href="register.php">Register</a>
<?php endif; ?>
</body>
</html>
