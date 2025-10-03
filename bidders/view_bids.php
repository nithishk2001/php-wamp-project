<?php
session_start();
include '../includes/db_connect.php';

// Ensure only logged-in bidders can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'bidder') {
    header("Location: ../auth/login.php");
    exit;
}

// ✅ Fetch only bids for the logged-in bidder
$bidder_id = $_SESSION['user_id'];
$sql = "SELECT b.id, t.title AS tender_title, b.bid_amount, b.bid_status 
        FROM bids b 
        JOIN tenders t ON b.tender_id = t.id 
        WHERE b.bidder_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $bidder_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Bids</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <h2>My Submitted Bids</h2>

    <table border="1">
        <tr>
            <th>Tender Title</th>
            <th>Bid Amount</th>
            <th>Status</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['tender_title']); ?></td>
            <td>₹<?= number_format($row['bid_amount'], 2); ?></td>
            <td><?= ucfirst($row['bid_status']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>
