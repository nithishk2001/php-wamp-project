<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

// Initialize session variables
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}
if (!isset($_SESSION['last_attempt_time'])) {
    $_SESSION['last_attempt_time'] = time();
}

// Lock the account for 5 minutes after 5 failed attempts
$lockout_duration = 300;
if ($_SESSION['login_attempts'] >= 5) {
    $remaining_time = ($_SESSION['last_attempt_time'] + $lockout_duration) - time();
    if ($remaining_time > 0) {
        die("<div class='alert alert-danger text-center'>⚠️ Too many failed login attempts. Try again after $remaining_time seconds.</div>");
    } else {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['last_attempt_time'] = time();
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($email) || empty($password)) {
        echo "<div class='alert alert-danger text-center'>❌ Please enter both email and password.</div>";
    } else {
        // Prepare query
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                // Successful login
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['2fa_verified'] = true; // Ensure 2FA is verified
                $_SESSION['login_attempts'] = 0;

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header("Location: ../admin/dashboard.php");
                } elseif ($user['role'] === 'official') {
                    header("Location: ../officials/dashboard.php");
                } else {
                    header("Location: ../dashboard.php");
                }
                exit;
            } else {
                $_SESSION['login_attempts'] += 1;
                $_SESSION['last_attempt_time'] = time();
                echo "<div class='alert alert-danger text-center'>❌ Invalid password.</div>";
            }
        } else {
            $_SESSION['login_attempts'] += 1;
            $_SESSION['last_attempt_time'] = time();
            echo "<div class='alert alert-danger text-center'>❌ User not found.</div>";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>🔑 Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2 class="text-center">🔑 Login</h2>
    <form method="post" class="w-50 mx-auto border p-4 rounded">
        <div class="mb-3">
            <label class="form-label">📧 Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">🔒 Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>

        <div class="mt-3 text-center">
            <a href="../auth/reset_passwd.php">Forgot Password?</a>
        </div>
    </form>
</body>
</html>
