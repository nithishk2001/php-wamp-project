<?php
// ✅ Start session
session_start();

// ✅ Ensure the database connection file exists before including it
$path = realpath(__DIR__ . '/../../includes/db_connect.php');
if (!$path || !file_exists($path)) {
    die("<div class='alert alert-danger text-center'>❌ Error: Database connection file not found.</div>");
}
require_once $path;

// ✅ Debugging: Check if tender_id exists
if (!isset($_GET['tender_id']) || empty($_GET['tender_id'])) {
    die("<div class='alert alert-danger text-center'>❌ Invalid Tender ID (Missing).</div>");
}

// ✅ Validate tender_id is a valid number
$tender_id = $_GET['tender_id'];
if (!ctype_digit($tender_id)) {
    die("<div class='alert alert-danger text-center'>❌ Invalid Tender ID (Not a Number).</div>");
}

$tender_id = (int) $tender_id; // Convert to integer

// ✅ Secure SQL Query using Prepared Statements
$stmt = $conn->prepare("SELECT id, title, description, closing_date, file_path FROM tenders WHERE id = ?");
$stmt->bind_param("i", $tender_id);
$stmt->execute();
$result = $stmt->get_result();

// ✅ Check if tender exists
if ($result->num_rows > 0) {
    $tender = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Tender Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h2>Tender Details</h2>
        </div>
        <div class="card-body">
            <p><strong>Title:</strong> <?= htmlspecialchars($tender['title'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Closing Date:</strong> <?= htmlspecialchars($tender['closing_date'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($tender['description'], ENT_QUOTES, 'UTF-8')); ?></p>

            <!-- ✅ Display Document Download Link -->
            <?php 
            $file_path = "../../uploads/" . htmlspecialchars($tender['file_path'], ENT_QUOTES, 'UTF-8');
            if (!empty($tender['file_path']) && file_exists($file_path)): ?>
                <p><strong>Document:</strong> 
                    <a href="<?= $file_path; ?>" class="btn btn-success" download>📄 Download Tender Document</a>
                </p>
            <?php else: ?>
                <p class="text-danger"><strong>Document:</strong> ❌ No File Available</p>
            <?php endif; ?>

            <a href="list_tenders.php" class="btn btn-secondary">🔙 Back to Tenders List</a>
        </div>
    </div>
</body>
</html>
<?php
} else {
    die("<div class='alert alert-danger text-center'>❌ No tender found with the given ID.</div>");
}

// ✅ Close statement and connection
$stmt->close();
$conn->close();
?>
