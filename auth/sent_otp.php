<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php'; // For sendEmail()

if (!isset($_SESSION['temp_user_id'])) {
    die(json_encode(["status" => "error", "message" => "Session expired. Please login again."]));
}

$user_id = $_SESSION['temp_user_id'];
$otp = rand(100000, 999999); // Generate a secure 6-digit OTP
$expires_at = time() + 300; // OTP expires in 5 minutes

// ✅ Prevent multiple OTP requests within 1 minute
$stmt = $conn->prepare("SELECT otp_expires FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && time() < strtotime($user['otp_expires']) - 240) { // Check if last OTP was sent within 1 min
    die(json_encode(["status" => "error", "message" => "⚠️ OTP already sent! Try again later."]));
}

// ✅ Store OTP securely (hashed)
$hashed_otp = password_hash($otp, PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE users SET otp_code = ?, otp_expires = FROM_UNIXTIME(?) WHERE id = ?");
$stmt->bind_param("sii", $hashed_otp, $expires_at, $user_id);
$stmt->execute();

// ✅ Fetch user email
$stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_email = $result->fetch_assoc()['email'];

// ✅ Send OTP via Email
$subject = "Your Login OTP";
$message = "Your One-Time Password (OTP) is: $otp. It is valid for 5 minutes.";
sendEmail($user_email, $subject, $message);

// ✅ Log OTP Request
error_log("OTP sent to user ID: $user_id at " . date("Y-m-d H:i:s"));

echo json_encode(["status" => "success", "message" => "✅ OTP sent to your email!"]);
?>
