<?php 
session_start();
require '../vendor/autoload.php';
include '../includes/db_connect.php';
include '../includes/functions.php'; // Include security functions

use RobThree\Auth\TwoFactorAuth;

// ✅ Ensure user is logged in
if (!isset($_SESSION['temp_user_id'])) {
    die("Unauthorized access.");
}

$user_id = $_SESSION['temp_user_id'];
$tfa = new TwoFactorAuth("Tender System");

// ✅ Fetch stored 2FA secret and backup codes
$stmt = $conn->prepare("SELECT twofa_secret, backup_codes, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || empty($user['twofa_secret'])) {
    die("No 2FA setup found.");
}

$secret = $user['twofa_secret'];
$backup_codes = json_decode($user['backup_codes'], true) ?? [];
$user_email = $user['email'];

// ✅ Prevent Brute-force OTP Attempts
if (!isset($_SESSION['otp_attempts'])) {
    $_SESSION['otp_attempts'] = 0;
}
if ($_SESSION['otp_attempts'] >= 5) {
    die("⚠️ Too many failed OTP attempts. Try again later.");
}

// ✅ CSRF Protection
$csrf_token = generateCSRFToken();

// ✅ Process OTP Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        die("❌ Invalid CSRF Token.");
    }

    $otp = $_POST['otp'];

    // ✅ Check OTP from Google Authenticator
    if ($tfa->verifyCode($secret, $otp)) {
        $_SESSION['2fa_verified'] = true;
        $_SESSION['otp_attempts'] = 0; // Reset attempts

        // ✅ "Remember Me" Feature (Using Secure Cookies)
        if (isset($_POST['remember_me'])) {
            setcookie("2fa_verified", hash("sha256", $user_id . $secret), time() + (30 * 24 * 60 * 60), "/"); // 30 days
        }

        // ✅ Log Successful Login
        $stmt = $conn->prepare("INSERT INTO login_attempts (user_id, status, timestamp) VALUES (?, 'success', NOW())");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        header("Location: ../dashboard.php");
        exit;
    } 
    // ✅ Check if OTP matches a backup code
    elseif (in_array($otp, $backup_codes)) {
        $_SESSION['2fa_verified'] = true;

        // ✅ Remove used backup code
        $backup_codes = array_diff($backup_codes, [$otp]);
        $stmt = $conn->prepare("UPDATE users SET backup_codes = ? WHERE id = ?");
        $stmt->bind_param("si", json_encode($backup_codes), $user_id);
        $stmt->execute();

        header("Location: ../dashboard.php");
        exit;
    } 
    else {
        $_SESSION['otp_attempts'] += 1;

        // ✅ Log Failed OTP Attempt
        $stmt = $conn->prepare("INSERT INTO login_attempts (user_id, status, timestamp) VALUES (?, 'failed', NOW())");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        // ✅ Send Warning Email if User Fails 5 Times
        if ($_SESSION['otp_attempts'] >= 5) {
            $subject = "⚠️ Multiple Failed OTP Attempts";
            $message = "Dear User,\n\nWe detected multiple failed OTP attempts on your account. If this was not you, please reset your password immediately.\n\nBest Regards,\nTender System Security Team";
            $headers = "From: security@tendersite.com";

            mail($user_email, $subject, $message, $headers);
        }

        $error_message = "❌ Invalid OTP. Try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h2>Enter OTP</h2>
                </div>
                <div class="card-body">
                    <?php if (isset($error_message)) { ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php } ?>
                    <form method="post">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <div class="mb-3">
                            <label class="form-label">OTP Code</label>
                            <input type="text" name="otp" class="form-control" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="remember_me">
                            <label class="form-check-label">Remember me for 30 days</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Verify OTP</button>
                    </form>
                    <hr>
                    <h5>Backup Codes</h5>
                    <p>If you lost access to your authenticator, use a backup code:</p>
                    <ul>
                        <?php foreach ($backup_codes as $code) { ?>
                            <li><?php echo htmlspecialchars($code); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
