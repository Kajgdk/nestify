<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="login css.css">
</head>
<body>
<div class="container">
    <h2>Dashboard</h2>
    <div class="subtitle">You have logged in successfully</div>

    <div class="dashboard-box">
        <p><strong>Name:</strong> <?php echo $_SESSION['user_name']; ?></p>
        <p><strong>Email:</strong> <?php echo $_SESSION['user_email']; ?></p>
        <p><strong>Status:</strong> Logged In</p>
    </div>

    <p><a href="logout.php">Logout</a></p>
</div>
</body>
</html>