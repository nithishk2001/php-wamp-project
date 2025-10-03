<?php
session_start();
include '../includes/db_connect.php';  // Database connection
include '../includes/functions.php';   // Include email & SMS functions

// Only allow admins
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Validate POST data
if (!isset($_POST['bid_id'], $_POST['tender_id'], $_POST['bidder_id'], $_POST['bid_amount'])) {
    $_SESSION['error'] = "❌ Invalid request.";
    header("Location: view_bids.php");
    exit;
}

$bid_id = intval($_POST['bid_id']);
$tender_id = intval($_POST['tender_id']);
$bidder_id = intval($_POST['bidder_id']);
$bid_amount = floatval($_POST['bid_amount']);

$conn->begin_transaction();

try {
    // ✅ Mark bid as approved
    $stmt = $conn->prepare("UPDATE bids SET bid_status = 'approved', approved_by_admin = TRUE WHERE id = ?");
    $stmt->bind_param("i", $bid_id);
    $stmt->execute();

    // ✅ Insert into allotted_tenders
    $stmt = $conn->prepare("INSERT INTO allotted_tenders (tender_id, bidder_id, bid_amount) VALUES (?, ?, ?)");
    $stmt->bind_param("iid", $tender_id, $bidder_id, $bid_amount);
    $stmt->execute();

    // ✅ Reject other bids
    $stmt = $conn->prepare("UPDATE bids SET bid_status = 'rejected' WHERE tender_id = ? AND id != ?");
    $stmt->bind_param("ii", $tender_id, $bid_id);
    $stmt->execute();

    // ✅ Fetch bidder email & phone
    $stmt = $conn->prepare("SELECT email, phone FROM users WHERE id = ?");
    $stmt->bind_param("i", $bidder_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $bidder_info = $result->fetch_assoc();
    $bidder_email = $bidder_info['email'];
    $bidder_phone = $bidder_info['phone'];

    // ✅ Fetch tender title
    $stmt = $conn->prepare("SELECT title FROM tenders WHERE id = ?");
    $stmt->bind_param("i", $tender_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tender_title = $result->fetch_assoc()['title'];

    // ✅ Commit transaction
    $conn->commit();

    // ✅ Send Email & SMS Notification
    $email_status = sendEmail($bidder_email, $tender_title, $bid_amount);
    $sms_status = sendSMS($bidder_phone, $tender_title, $bid_amount);

    $_SESSION['success'] = "✅ Bid approved successfully! $email_status | $sms_status";
    header("Location: view_bids.php");
    exit;
} catch (Exception $e) {
    $conn->rollback();
    error_log("❌ Error assigning tender: " . $e->getMessage());
    $_SESSION['error'] = "❌ Error assigning tender. Please try again.";
    header("Location: view_bids.php");
    exit;
}

$conn->close();
?>
