<?php
require_once '../include/db_connect.php'; // Adjust path

header('Content-Type: application/json');

session_start();
$user_id = $_SESSION['user_id']; // Get logged-in user ID

$sql = "SELECT * FROM notifications WHERE user_id = ? AND status = 'unread' ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($notifications);
?>
