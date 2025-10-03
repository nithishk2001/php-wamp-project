<?php
session_start();
include '../includes/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // ✅ Check if user exists and is locked
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND is_locked = TRUE");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // ✅ Generate Secure Unlock Token
        $unlock_token = bin2hex(random_bytes(50));

        // ✅ Store Unlock Token in Database
        $stmt = $conn->prepare("UPDATE users SET unlock_token = ? WHERE email = ?");
        $stmt->bind_param("ss", $unlock_token, $email);
        $stmt->execute();

        // ✅ Send Unlock Link via Email
        $unlock_link = "http://yourwebsite.com/auth/unlock_account.php?token=$unlock_token";
        mail($email, "Unlock Your Account", "Click here to unlock your account: $unlock_link", "From: security@tendersite.com");

        echo "✅ Unlock link sent to your email!";
    } else {
        echo "❌ No locked account found with this email.";
    }
}
?>

<h2>Request Account Unlock</h2>
<form method="post">
    Email: <input type="email" name="email" required><br>
    <input type="submit" value="Send Unlock Link">
</form>
