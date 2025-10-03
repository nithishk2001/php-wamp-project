<?php 
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php'; // Include helper functions

// ✅ Ensure only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ✅ Validate POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['bid_id'], $_POST['bidder_id'])) {
    $_SESSION['error'] = "❌ Invalid request.";
    header("Location: view_bids.php");
    exit;
}

$bid_id = intval($_POST['bid_id']);
$bidder_id = intval($_POST['bidder_id']);

// ✅ Start transaction
$conn->begin_transaction();

try {
    // ✅ Reject the bid
    $stmt = $conn->prepare("UPDATE bids SET bid_status = 'rejected' WHERE id = ?");
    $stmt->bind_param("i", $bid_id);
    $stmt->execute();

    // ✅ Fetch bidder email
    $stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
    $stmt->bind_param("i", $bidder_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $bidder_email = $result->fetch_assoc()['email'];

    // ✅ Commit the transaction
    $conn->commit();

    // ✅ Send Email Notification
    sendEmail($bidder_email, "Bid Rejected", "Unfortunately, your bid has been rejected. Better luck next time!");

    $_SESSION['success'] = "✅ Bid rejected successfully. Notification sent!";
    header("Location: view_bids.php");
    exit;
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error'] = "❌ Error rejecting bid. Please try again.";
    header("Location: view_bids.php");
    exit;
}

$conn->close();
?>
