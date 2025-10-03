<?php
session_start();
include '../includes/db_connect.php';

// ✅ Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Remove 2FA Secret from Database
$stmt = $conn->prepare("UPDATE users SET twofa_secret = NULL WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

// ✅ Remove 2FA Session & Cookies
unset($_SESSION['2fa_verified']);
setcookie("2fa_verified", "", time() - 3600, "/"); // Expire the cookie

echo "✅ Two-Factor Authentication has been disabled.";
?>
