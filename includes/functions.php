<?php
// ✅ Securely include database connection
$path = realpath(__DIR__ . '/db_connect.php');
if ($path && file_exists($path)) {
    require_once $path;
} else {
    die("❌ Error: Database connection file not found.");
}

// ✅ Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Load PHPMailer for secure email sending
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php'; // Ensure vendor autoload is included

// ✅ Generate a Secure OTP (6-digit)
function generateOTP($length = 6) {
    return rand(pow(10, $length - 1), pow(10, $length) - 1);
}

// ✅ Generate a Secure CSRF Token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// ✅ Verify CSRF Token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// ✅ Check if User Can Request OTP (Rate Limiting)
function canRequestOTP($user_id) {
    global $conn;
    if (!$conn) return false;

    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM otp_requests WHERE user_id = ? AND created_at > NOW() - INTERVAL 5 MINUTE");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    return $result['count'] < 3;
}

// ✅ Generate and Store OTP Securely
function generateAndStoreOTP($user_id, $user_email) {
    global $conn;
    if (!$conn) return "❌ Database connection error.";

    if (!canRequestOTP($user_id)) {
        return "⚠️ Too many OTP requests. Try again later.";
    }

    $otp = generateOTP();
    $expiry_time = date("Y-m-d H:i:s", strtotime("+5 minutes"));

    $stmt = $conn->prepare("INSERT INTO otp_requests (user_id, otp_code, expires_at) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $otp, $expiry_time);
    $stmt->execute();

    sendOTPEmail($user_email, $otp);

    return "✅ OTP sent to $user_email";
}

// ✅ Verify OTP (Check if it is Valid & Not Expired)
function verifyOTP($user_id, $entered_otp) {
    global $conn;
    if (!$conn) return false;

    $stmt = $conn->prepare("SELECT otp_code FROM otp_requests WHERE user_id = ? AND expires_at > NOW() ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->num_rows > 0 && $result->fetch_assoc()['otp_code'] == $entered_otp;
}

// ✅ Secure Password Hashing
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// ✅ Verify Password
function verifyPassword($password, $hashedPassword) {
    return password_verify($password, $hashedPassword);
}

// ✅ Sanitize User Input
function sanitizeInput($input) {
    global $conn;
    return $conn ? htmlspecialchars(mysqli_real_escape_string($conn, trim($input))) : htmlspecialchars(trim($input));
}

// ✅ Redirect Helper
function redirect($url) {
    header("Location: $url");
    exit();
}

// ✅ Get User's Real IP Address
function getUserIP() {
    return $_SERVER['HTTP_CLIENT_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
}

// ✅ Log Login Attempt (Success or Failure)
function logLoginAttempt($user_id, $status) {
    global $conn;
    if (!$conn) return;

    $ip_address = getUserIP();

    $stmt = $conn->prepare("INSERT INTO login_attempts (user_id, status, timestamp, ip_address) VALUES (?, ?, NOW(), ?)");
    $stmt->bind_param("iss", $user_id, $status, $ip_address);
    $stmt->execute();
}

// ✅ Send Secure Emails using PHPMailer
function sendEmail($to_email, $subject, $message) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.your-email.com'; // 🔹 Replace with your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'your-email@example.com'; // 🔹 Your email address
        $mail->Password = 'your-email-password'; // 🔹 Your email password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('admin@tendersite.com', 'Tender System');
        $mail->addAddress($to_email);

        $mail->isHTML(false);
        $mail->Subject = $subject;
        $mail->Body = $message;

        $mail->send();
        return "✅ Email sent to $to_email";
    } catch (Exception $e) {
        return "❌ Email error: " . $mail->ErrorInfo;
    }
}

// ✅ Send OTP Email
function sendOTPEmail($user_email, $otp) {
    $subject = "Your OTP Code";
    $message = "Your One-Time Password (OTP) is: $otp. This code is valid for 5 minutes.";
    return sendEmail($user_email, $subject, $message);
}

// ✅ Brute-force Protection - Check Login Attempts
function isBruteForce($email) {
    global $conn;
    $stmt = $conn->prepare("SELECT COUNT(*) as attempts FROM login_attempts WHERE email = ? AND timestamp > NOW() - INTERVAL 10 MINUTE");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    return $result['attempts'] >= 5; // More than 5 failed attempts in 10 mins
}

// ✅ Send Warning Email After Multiple Failed Login Attempts
function sendFailedLoginWarning($user_email) {
    $subject = "⚠️ Multiple Failed Login Attempts Detected";
    $message = "Dear User,\n\nWe detected multiple failed login attempts on your account. If this wasn't you, please reset your password immediately.\n\nBest Regards,\nTender System Security Team";
    sendEmail($user_email, $subject, $message);
}
?>
