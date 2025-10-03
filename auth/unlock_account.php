<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_GET['token'])) {
    die("Invalid unlock link.");
}

$unlock_token = $_GET['token'];

// ✅ Find user with this unlock token
$stmt = $conn->prepare("SELECT id FROM users WHERE unlock_token = ?");
$stmt->bind_param("s", $unlock_token);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    // ✅ Unlock the account
    $stmt = $conn->prepare("UPDATE users SET is_locked = FALSE, unlock_token = NULL WHERE id = ?");
    $stmt->bind_param("i", $user['id']);
    $stmt->execute();

    echo "✅ Your account has been unlocked! You can now log in.";
} else {
    echo "❌ Invalid or expired unlock token.";
}
?>
