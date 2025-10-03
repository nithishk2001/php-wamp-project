<?php 
// ✅ Securely include database connection
$path = __DIR__ . '/../../includes/db_connect.php';
if (!file_exists($path)) {
    die("<div class='alert alert-danger text-center'>❌ Error: Database connection file not found at $path</div>");
}
require_once $path;

// ✅ Check database connection
if (!isset($conn) || $conn->connect_error) {
    die("<div class='alert alert-danger text-center'>❌ Database connection failed: " . $conn->connect_error . "</div>");
}

// ✅ Check if 'file_path' column exists
$column_check = $conn->query("SHOW COLUMNS FROM tenders LIKE 'file_path'");
$has_file_path = ($column_check && $column_check->num_rows > 0);

// ✅ Fetch tenders (Dynamically includes file_path if available)
$sql = $has_file_path 
    ? "SELECT id, title, closing_date, file_path FROM tenders ORDER BY closing_date DESC" 
    : "SELECT id, title, closing_date FROM tenders ORDER BY closing_date DESC";

$result = $conn->query($sql);
if (!$result) {
    die("<div class='alert alert-danger text-center'>❌ SQL Error: " . $conn->error . "</div>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Available Tenders</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2 class="text-center">📢 Available Tenders</h2>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Title</th>
                    <th>Closing Date</th>
                    <?php if ($has_file_path): ?>
                        <th>Document</th>
                    <?php endif; ?>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($tender = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($tender['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($tender['closing_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                        
                        <?php if ($has_file_path): ?>
                            <td>
                                <?php 
                                $file_path = realpath(__DIR__ . "/../../uploads/" . $tender['file_path']);
                                if (!empty($tender['file_path']) && $file_path && file_exists($file_path)) : ?>
                                    📄 <a href="<?= "/uploads/" . htmlspecialchars($tender['file_path'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-success btn-sm" download>Download</a>
                                <?php else: ?>
                                    <span class="text-danger">❌ No File</span>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>

                        <td>
                            <a href="view_tenders.php?tender_id=<?= urlencode($tender['id']); ?>" class="btn btn-info btn-sm">View</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning text-center">❗ No tenders available at the moment.</div>
    <?php endif; ?>

    <a href="../../index.php" class="btn btn-secondary">🔙 Back to Home</a>

    <?php 
    // ✅ Close database connection
    $conn->close();
    ?>
</body>
</html>
