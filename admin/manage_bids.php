<?php
session_start();
include '../includes/auth-check.php';
checkRole(['admin']); // Only allow admins
// Only allow admins
if ($_SESSION['role'] != 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

// Fetch all pending bids grouped by tender
$query = "SELECT b.id, b.tender_id, b.bidder_id, b.bid_amount, t.title, u.name
          FROM bids b
          JOIN tenders t ON b.tender_id = t.id
          JOIN users u ON b.bidder_id = u.id
          WHERE b.bid_status = 'pending'
          ORDER BY b.tender_id, b.bid_amount ASC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Bids</title>
</head>
<body>
    <h2>Manage Bids</h2>
    <table border="1">
        <tr>
            <th>Tender</th>
            <th>Bidder</th>
            <th>Bid Amount</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['title']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['bid_amount']; ?></td>
            <td>
                <form method="POST" action="approve_bid.php">
                    <input type="hidden" name="bid_id" value="<?= $row['id']; ?>">
                    <input type="hidden" name="tender_id" value="<?= $row['tender_id']; ?>">
                    <input type="hidden" name="bidder_id" value="<?= $row['bidder_id']; ?>">
                    <input type="hidden" name="bid_amount" value="<?= $row['bid_amount']; ?>">
                    <button type="submit">Approve</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
