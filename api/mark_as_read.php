<?php
require_once '../include/db_connect.php';

session_start();
$user_id = $_SESSION['user_id'];

$sql = "UPDATE notifications SET status = 'read' WHERE user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);

echo json_encode(["success" => true]);
?>
