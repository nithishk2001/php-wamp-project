<?php
session_start();
include '../includes/db_connect.php';  // Database connection

// ✅ Generate CSRF token if not set
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ✅ If form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ✅ CSRF Protection
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("❌ CSRF token validation failed.");
    }
    unset($_SESSION['csrf_token']); // Invalidate CSRF token after use

    $email = trim($_POST['email']);

    // ✅ Rate Limiting: Prevent multiple reset attempts within 10 minutes
    $stmt = $conn->prepare("SELECT COUNT(*) AS reset_count FROM password_resets WHERE email = ? AND created_at > NOW() - INTERVAL 10 MINUTE");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $reset_count = $result->fetch_assoc()['reset_count'];

    if ($reset_count > 3) {
        die("⚠️ Too many reset attempts. Please try again later.");
    }

    // ✅ Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // ✅ Generate Secure Reset Token
        $reset_token = bin2hex(random_bytes(50));
        $expiry_time = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // ✅ Store Reset Token in Database
        $stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE email = ?");
        $stmt->bind_param("sss", $reset_token, $expiry_time, $email);
        $stmt->execute();

        // ✅ Log Reset Attempt
        $stmt = $conn->prepare("INSERT INTO password_resets (email, token, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $email, $reset_token);
        $stmt->execute();

        // ✅ Send Reset Link via Email
        $reset_link = "http://yourwebsite.com/auth/reset_password.php?token=$reset_token";
        $subject = "Password Reset Request";
        $message = "Click the link below to reset your password:\n$reset_link\n\nThis link expires in 1 hour.";
        $headers = "From: admin@tendersite.com\r\nReply-To: admin@tendersite.com\r\nContent-Type: text/plain";

        if (mail($email, $subject, $message, $headers)) {
            echo "✅ Reset link sent to your email!";
        } else {
            echo "❌ Failed to send reset email. Please try again.";
        }
    } else {
        echo "❌ Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Forgot Password</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        form { display: inline-block; padding: 20px; border: 1px solid #ddd; background: #f9f9f9; }
        input { padding: 8px; margin: 10px; width: 80%; }
        input[type="submit"] { background: blue; color: white; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Forgot Password</h2>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        Email: <input type="email" name="email" required><br>
        <input type="submit" value="Send Reset Link">
    </form>
</body>
</html>
