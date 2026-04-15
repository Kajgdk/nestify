<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$message = "";

// Check session values first
if (!isset($_SESSION['temp_email']) || !isset($_SESSION['temp_name'])) {
    die("Session expired or user data not found. Please login again.");
}

$email = $_SESSION['temp_email'];
$name  = $_SESSION['temp_name'];

$otp = rand(100000, 999999);
$_SESSION['otp'] = $otp;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'nestifyn@gmail.com';
    $mail->Password   = 'smihtxobbdgaopwr';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('nestifyn@gmail.com', 'Nestify');
    $mail->addAddress($email, $name);

    $mail->isHTML(true);
    $mail->Subject = 'Your OTP Code - Nestify';
    $mail->Body    = "
        <div style='font-family: Arial, sans-serif; padding: 20px;'>
            <h2 style='color:#163055;'>Hello, " . htmlspecialchars($name) . "</h2>
            <p>Your OTP for login is:</p>
            <h1 style='color:#163055; letter-spacing: 3px;'>$otp</h1>
            <p>This OTP is valid for one login session.</p>
            <br>
            <p>Regards,<br><strong>Nestify</strong></p>
        </div>
    ";

    $mail->send();

    header("Location: verify_otp.php");
    exit();

} catch (Exception $e) {
    $message = "OTP email could not be sent. Mailer Error: " . $mail->ErrorInfo;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send OTP</title>
    <link rel="stylesheet" href="style.css?v=6">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #163055, #1f4b7a);
            color: #fff;
        }
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-wrapper {
            width: 100%;
            max-width: 1100px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(255,255,255,0.08);
            border-radius: 20px;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        .auth-left, .auth-right {
            padding: 50px;
        }
        .auth-left {
            background: rgba(0,0,0,0.15);
        }
        .auth-logo-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #d6b36a;
            color: #163055;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 24px;
            margin-bottom: 15px;
        }
        .auth-tag {
            display: inline-block;
            background: #d6b36a;
            color: #163055;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin: 15px 0;
        }
        .auth-card {
            background: #fff;
            color: #163055;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .auth-message {
            background: #ffe5e5;
            color: #b30000;
            padding: 12px;
            border-radius: 8px;
            margin-top: 15px;
        }
        .auth-subtitle {
            color: #555;
        }
        .back-home {
            display: inline-block;
            margin-top: 15px;
            color: #163055;
            text-decoration: none;
            font-weight: bold;
        }
        @media (max-width: 768px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<section class="auth-page">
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
            <h2>We are sending a secure OTP to your email</h2>
            <p class="auth-text">
                Please wait while we verify your login request.
            </p>
        </div>

        <div class="auth-right">
            <div class="auth-card">
                <h3>Sending OTP</h3>

                <?php if ($message !== ""): ?>
                    <div class="auth-message"><?= htmlspecialchars($message) ?></div>
                    <div class="auth-links">
                        <a href="login.php" class="back-home">← Back to Login</a>
                    </div>
                <?php else: ?>
                    <p class="auth-subtitle">Redirecting to OTP verification...</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
</body>
</html>