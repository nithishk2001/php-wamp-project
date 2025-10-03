<?php
session_start();
require '../vendor/autoload.php';
include '../includes/db_connect.php';

use RobThree\Auth\TwoFactorAuth;

if (!isset($_SESSION['temp_user_id'])) {
    die("Unauthorized access. Please log in.");
}

$user_id = $_SESSION['temp_user_id'];
$tfa = new TwoFactorAuth("Tender System");

// ✅ Generate or fetch existing secret key
$stmt = $conn->prepare("SELECT twofa_secret FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (empty($user['twofa_secret'])) {
    $secret = $tfa->createSecret();
    $stmt = $conn->prepare("UPDATE users SET twofa_secret = ? WHERE id = ?");
    $stmt->bind_param("si", $secret, $user_id);
    $stmt->execute();
} else {
    $secret = $user['twofa_secret'];
}

// ✅ Generate QR Code URL
$qrCodeUrl = $tfa->getQRCodeImageAsDataUri("Tender System ($user_id)", $secret);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Setup 2FA</title>
</head>
<body>
    <h2>Set Up Two-Factor Authentication</h2>
    <p>Scan the QR code below using **Google Authenticator** or **Authy**:</p>
    <img src="<?php echo $qrCodeUrl; ?>" alt="QR Code">
    
    <form action="verify_2fa.php" method="post">
        <label>Enter the 6-digit OTP from your app:</label>
        <input type="text" name="otp" required>
        <input type="submit" value="Verify">
    </form>
</body>
</html>
