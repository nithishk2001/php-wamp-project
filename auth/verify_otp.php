<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php'; // Include security functions

// ✅ If form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['temp_user_id'])) {
        die("Session expired. Please login again.");
    }

    $user_id = $_SESSION['temp_user_id'];
    $otp = $_POST['otp'];

    // ✅ CSRF Protection
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        die("❌ Invalid CSRF Token.");
    }

    // ✅ Prevent Brute-force OTP Attempts
    if (!isset($_SESSION['otp_attempts'])) {
        $_SESSION['otp_attempts'] = 0;
    }
    if ($_SESSION['otp_attempts'] >= 5) {
        die("⚠️ Too many failed attempts. Try again later.");
    }

    // ✅ Fetch OTP & Expiry from Database Securely
    $stmt = $conn->prepare("SELECT otp_code, otp_expires FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // ✅ Validate OTP & Expiry
    if ($user && $user['otp_code'] == $otp && time() < strtotime($user['otp_expires'])) {
        // ✅ Successful OTP Verification
        $_SESSION['user_id'] = $user_id;
        $_SESSION['otp_attempts'] = 0; // Reset OTP attempts
        unset($_SESSION['temp_user_id']); // Remove temporary session

        // ✅ Clear OTP from Database After Successful Login
        $stmt = $conn->prepare("UPDATE users SET otp_code = NULL, otp_expires = NULL WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        // ✅ Redirect to Dashboard
        header("Location: ../dashboard.php");
        exit;
    } else {
        // ✅ Log Failed Attempts
        $_SESSION['otp_attempts'] += 1;
        error_log("Failed OTP attempt for user ID: $user_id");

        // ✅ Check if OTP is expired
        if ($user && time() > strtotime($user['otp_expires'])) {
            echo "❌ OTP Expired! Request a new one.";
        } else {
            echo "❌ Invalid OTP. Attempts left: " . (5 - $_SESSION['otp_attempts']);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Verify OTP</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        form { display: inline-block; padding: 20px; border: 1px solid #ddd; background: #f9f9f9; }
        input { padding: 8px; margin: 10px; width: 80%; }
        input[type="submit"] { background: green; color: white; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Enter OTP</h2>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        OTP: <input type="text" name="otp" required><br>
        <input type="submit" value="Verify OTP">
    </form>
</body>
</html>
