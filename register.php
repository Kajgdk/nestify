<?php
require_once __DIR__ . '/db.php';

$message = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($name === "" || $email === "" || $password === "") {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if ($check) {
            $check->bind_param("s", $email);
            $check->execute();
            $result = $check->get_result();

            if ($result->num_rows > 0) {
                $message = "Email already registered.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                if ($stmt) {
                    $stmt->bind_param("sss", $name, $email, $hashedPassword);

                    if ($stmt->execute()) {
                        $success = "Registration successful. Please login.";
                    } else {
                        $message = "Something went wrong.";
                    }

                    $stmt->close();
                } else {
                    $message = "Database query error.";
                }
            }

            $check->close();
        } else {
            $message = "Database query error.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nestify | Register</title>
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

            <span class="auth-tag">CREATE ACCOUNT</span>
            <h2>Join Nestify and find your ideal student stay with ease</h2>
            <p class="auth-text">
                Create your account to explore premium PGs, hostels, villas, and flats.
                Enjoy a safer and smarter student accommodation experience.
            </p>

            <ul class="auth-features">
                <li>Easy account creation</li>
                <li>Verified stays and better choices</li>
                <li>Fast booking experience</li>
            </ul>
        </div>

        <div class="auth-right">
            <div class="auth-card">
                <h3>Create Account</h3>
                <p class="auth-subtitle">Register to continue with Nestify</p>

                <?php if ($message !== ""): ?>
                    <div class="auth-message"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>

                <?php if ($success !== ""): ?>
                    <div class="auth-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Create password" required>
                    </div>

                    <button type="submit" class="btn btn-gold auth-btn">Register Now</button>
                </form>

                <div class="auth-links">
                    <p>Already have an account? <a href="login.php">Login</a></p>
                    <a href="index.php" class="back-home">← Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
</html>