<?php
session_start();
include '../includes/db_connect.php';

// Ensure only admin can access
if ($_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ✅ Fetch all bids
$sql = "SELECT b.id, b.tender_id, b.bidder_id, t.title AS tender_title, u.namess AS bidder_name, 
               b.bid_amount, b.bid_status 
        FROM bids b 
        JOIN tenders t ON b.tender_id = t.id 
        JOIN users u ON b.bidder_id = u.id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Bids</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <h2>All Bids</h2>

    <!-- ✅ Show Success/Error Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div style="color: green; font-weight: bold;"><?= $_SESSION['success']; ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div style="color: red; font-weight: bold;"><?= $_SESSION['error']; ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <table border="1">
        <tr>
            <th>Tender Title</th>
            <th>Bidder Name</th>
            <th>Bid Amount</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['tender_title']); ?></td>
            <td><?= htmlspecialchars($row['bidder_name']); ?></td>
            <td>₹<?= number_format($row['bid_amount'], 2); ?></td>
            <td><?= ucfirst($row['bid_status']); ?></td>
            <td>
                <!-- ✅ If bid is pending, allow admin to approve or reject -->
                <?php if ($row['bid_status'] == 'pending'): ?>
                    <form action="approvebid.php" method="post" style="display:inline;">
                        <input type="hidden" name="bid_id" value="<?= $row['id']; ?>">
                        <input type="hidden" name="tender_id" value="<?= $row['tender_id']; ?>">
                        <input type="hidden" name="bidder_id" value="<?= $row['bidder_id']; ?>">
                        <input type="hidden" name="bid_amount" value="<?= $row['bid_amount']; ?>">
                        <button type="submit" style="background-color:green; color:white;">Approve</button>
                    </form>

                    <form action="rejectbid.php" method="post" style="display:inline;">
                        <input type="hidden" name="bid_id" value="<?= $row['id']; ?>">
                        <input type="hidden" name="bidder_id" value="<?= $row['bidder_id']; ?>">
                        <button type="submit" style="background-color:red; color:white;">Reject</button>
                    </form>
                <?php else: ?>
                    ✅ <?= ucfirst($row['bid_status']); ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
