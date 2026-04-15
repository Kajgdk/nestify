<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
    <link rel="stylesheet" href="login css.css">
</head>
<body>
<div class="container">
    <h2>Verify OTP</h2>
    <div class="subtitle">Enter the OTP sent to your email</div>

    <div class="info-box">
        For testing, you can also check latest OTP in phpMyAdmin.
    </div>

    <form action="verify_otp.php" method="POST">
        <input type="text" name="otp" maxlength="6" placeholder="Enter 6-digit OTP" required>
        <button type="submit">Verify OTP</button>
    </form>

    <p><a href="login.php">Back to Login</a></p>
</div>
</body>
</html>