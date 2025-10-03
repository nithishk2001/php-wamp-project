<?php
session_start();
include '../includes/auth_check.php';
checkRole(['bidder']); // Only allow bidders
// Ensure user is logged in as a bidder
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'bidder') {
    header("Location: ../dashboard.php");
    exit;
}

// Get form data
$tender_id = $_POST['tender_id'];
$bid_amount = $_POST['bid_amount'];
$bidder_id = $_SESSION['user_id']; // Logged-in bidder ID

// Prevent duplicate bids
$check = $conn->prepare("SELECT id FROM bids WHERE tender_id = ? AND bidder_id = ?");
$check->bind_param("ii", $tender_id, $bidder_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "❌ You have already placed a bid for this tender.";
    exit;
}

// Insert the bid
$stmt = $conn->prepare("INSERT INTO bids (tender_id, bidder_id, bid_amount, bid_status) VALUES (?, ?, ?, 'pending')");
$stmt->bind_param("iid", $tender_id, $bidder_id, $bid_amount);

if ($stmt->execute()) {
    echo "✅ Bid submitted successfully!";
} else {
    echo "❌ Error submitting bid.";
}

$stmt->close();
$conn->close();
?>
