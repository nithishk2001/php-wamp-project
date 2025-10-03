<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

$user_id = $_GET['user_id'];
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
if ($stmt->execute()) {
    echo "✅ User deleted successfully!";
} else {
    echo "❌ Error deleting user.";
}
header("Location: manage_users.php");
?>
