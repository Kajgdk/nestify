<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once __DIR__ . '/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === "" || $password === "") {
        $message = "Email and password are required.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");

        if (!$stmt) {
            $message = "Database query error.";
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password'])) {
                    $_SESSION['temp_email'] = $user['email'];
                    $_SESSION['temp_name'] = $user['name'];

                    header("Location: send_otp.php");
                    exit();
                } else {
                    $message = "Wrong password.";
                }
            } else {
                $message = "Email not found.";
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nestify | Login</title>
    <link rel="stylesheet" href="style.css?v=10">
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

            <span class="auth-tag">WELCOME BACK</span>
            <h2>Login to continue your premium student stay experience</h2>
            <p class="auth-text">
                Access PGs, hostels, villas, and flats with a modern booking experience.
                Secure login with OTP verification for better safety.
            </p>

            <ul class="auth-features">
                <li>Verified student stays</li>
                <li>Meal and non-meal options</li>
                <li>Secure OTP login</li>
            </ul>
        </div>

        <div class="auth-right">
            <div class="auth-card">
                <h3>Login</h3>
                <p class="auth-subtitle">Enter your email and password</p>

                <?php if ($message !== ""): ?>
                    <div class="auth-message"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>

                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <button type="submit" class="btn btn-gold auth-btn">Login &amp; Send OTP</button>
                </form>

                <div class="auth-links">
                    <p>New here? <a href="register.php">Create account</a></p>
                    <a href="index.php" class="back-home">← Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
</html>