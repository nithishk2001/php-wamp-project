<?php
session_start();
include '../includes/db_connect.php';

// ✅ Only allow admin users
if ($_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ✅ Fetch all tenders securely
$stmt = $conn->prepare("SELECT * FROM tenders ORDER BY closing_date DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Tenders</title>
    <link rel="stylesheet" href="../public/css/styles.css"> <!-- ✅ Include CSS -->
</head>
<body>
    <h2>Manage Tenders</h2>
    
    <a href="create_tender.php" class="btn btn-success">➕ Create New Tender</a> <br><br>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Closing Date</th>
            <th>Actions</th>
        </tr>
        <?php while ($tender = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $tender['id']; ?></td>
                <td><?= htmlspecialchars($tender['title']); ?></td>
                <td><?= date("d-m-Y H:i", strtotime($tender['closing_date'])); ?></td> <!-- ✅ Proper date format -->
                <td>
                    <a href="edit_tender.php?tender_id=<?= $tender['id']; ?>" class="btn btn-warning">✏️ Edit</a> | 
                    <a href="delete_tender.php?tender_id=<?= $tender['id']; ?>" onclick="return confirm('Are you sure?');" class="btn btn-danger">❌ Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
