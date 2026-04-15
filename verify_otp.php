<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['otp']) || !isset($_SESSION['temp_email']) || !isset($_SESSION['temp_name'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $enteredOtp = trim($_POST['otp'] ?? "");

    if ($enteredOtp === "") {
        $message = "Please enter OTP.";
    } elseif ($enteredOtp == $_SESSION['otp']) {
        $_SESSION['user_email'] = $_SESSION['temp_email'];
        $_SESSION['user_name'] = $_SESSION['temp_name'];

        unset($_SESSION['otp']);
        unset($_SESSION['temp_email']);
        unset($_SESSION['temp_name']);

        header("Location: index.php");
        exit();
    } else {
        $message = "Invalid OTP.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nestify | Verify OTP</title>
    <link rel="stylesheet" href="style.css?v=6">
</head>
<body>

<section class="auth-page">
    <div class="auth-overlay"></div>

    <div class="auth-wrapper">
        <div class="auth-left">
            <div class="auth-brand">
                <div class="auth-logo-circle">N</div>
                <div>
                    <h1>Nestify</h1>
                    <p>Student Stay Solutions</p>
                </div>
            </div>

            <span class="auth-tag">OTP VERIFICATION</span>
            <h2>Verify your secure login code</h2>
            <p class="auth-text">
                We sent a one-time password to your email address.
                Enter it below to continue securely.
            </p>

            <ul class="auth-features">
                <li>Email-based secure verification</li>
                <li>Fast and simple login process</li>
                <li>Protected student dashboard access</li>
            </ul>
        </div>

        <div class="auth-right">
            <div class="auth-card">
                <h3>Verify OTP</h3>
                <p class="auth-subtitle">Enter the OTP sent to your email</p>

                <?php if ($message !== ""): ?>
                    <div class="auth-message"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>

                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label>OTP Code</label>
                        <input type="text" name="otp" placeholder="Enter 6-digit OTP" maxlength="6" required>
                    </div>

                    <button type="submit" class="btn btn-gold auth-btn">Verify OTP</button>
                </form>

                <div class="auth-links">
                    <a href="login.php" class="back-home">← Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
</html>