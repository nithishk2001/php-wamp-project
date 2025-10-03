<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php'; // ✅ Include CSRF & security functions

// ✅ Only allow admins
if ($_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ✅ Validate tender ID
if (!isset($_GET['tender_id']) || !is_numeric($_GET['tender_id'])) {
    $_SESSION['error_message'] = "❌ Invalid Tender ID.";
    header("Location: manage_tenders.php");
    exit;
}
$tender_id = intval($_GET['tender_id']);

// ✅ Fetch Tender Details Before Deletion
$stmt = $conn->prepare("SELECT title, file_path FROM tenders WHERE id = ?");
$stmt->bind_param("i", $tender_id);
$stmt->execute();
$result = $stmt->get_result();
$tender = $result->fetch_assoc();
$stmt->close();

if (!$tender) {
    $_SESSION['error_message'] = "❌ Tender not found.";
    header("Location: manage_tenders.php");
    exit;
}

// ✅ CSRF Protection
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        $_SESSION['error_message'] = "❌ Invalid CSRF Token.";
        header("Location: manage_tenders.php");
        exit;
    }

    $admin_id = $_SESSION['user_id'];
    $tender_title = $tender['title'];
    $ip_address = getUserIP();
    $file_path = "../" . $tender['file_path']; // Ensure correct path

    // ✅ Start Transaction
    $conn->begin_transaction();
    try {
        // ✅ Log Deletion
        $log_stmt = $conn->prepare("INSERT INTO audit_logs (admin_id, tender_id, tender_title, ip_address) VALUES (?, ?, ?, ?)");
        $log_stmt->bind_param("iiss", $admin_id, $tender_id, $tender_title, $ip_address);
        $log_stmt->execute();
        $log_stmt->close();

        // ✅ Delete Tender
        $del_stmt = $conn->prepare("DELETE FROM tenders WHERE id = ?");
        $del_stmt->bind_param("i", $tender_id);
        $del_stmt->execute();
        $del_stmt->close();

        // ✅ Delete Associated File if Exists
        if (!empty($tender['file_path']) && file_exists($file_path)) {
            unlink($file_path); // Remove the file
        }

        $conn->commit();
        $_SESSION['success_message'] = "✅ Tender and document deleted successfully!";
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error_message'] = "❌ Error deleting tender: " . $e->getMessage();
    }

    $conn->close();
    header("Location: manage_tenders.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Delete Tender</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="text-danger text-center">⚠️ Confirm Delete</h2>
    <p class="text-center">Are you sure you want to delete this tender: <strong><?php echo htmlspecialchars($tender['title']); ?></strong>?</p>

    <form method="post" class="text-center">
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        <button type="submit" class="btn btn-danger">Yes, Delete</button>
        <a href="manage_tenders.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
