<?php 
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php'; // ✅ Include CSRF functions

// ✅ Only allow admins
if ($_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ✅ Validate tender ID
if (!isset($_GET['tender_id']) || !is_numeric($_GET['tender_id'])) {
    die("❌ Invalid Tender ID.");
}
$tender_id = intval($_GET['tender_id']);

// ✅ Fetch tender details
$stmt = $conn->prepare("SELECT * FROM tenders WHERE id = ?");
$stmt->bind_param("i", $tender_id);
$stmt->execute();
$tender = $stmt->get_result()->fetch_assoc();

// ✅ CSRF Token
$csrf_token = generateCSRFToken();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        die("❌ Invalid CSRF Token.");
    }

    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $closing_date = $_POST['closing_date'];

    // ✅ Update query
    $update_stmt = $conn->prepare("UPDATE tenders SET title = ?, description = ?, closing_date = ? WHERE id = ?");
    $update_stmt->bind_param("sssi", $title, $description, $closing_date, $tender_id);
    
    if ($update_stmt->execute()) {
        $_SESSION['success_message'] = "✅ Tender updated successfully!";
        header("Location: manage_tenders.php");
        exit;
    } else {
        $error_message = "❌ Error: " . $conn->error;
    }

    $update_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Tender</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="text-center">Edit Tender</h2>

    <?php if (isset($error_message)) { ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php } ?>

    <form method="post" class="border p-4 shadow">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($tender['title']); ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?php echo htmlspecialchars($tender['description']); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Closing Date</label>
            <input type="datetime-local" name="closing_date" value="<?php echo date('Y-m-d\TH:i', strtotime($tender['closing_date'])); ?>" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Update Tender</button>
    </form>

    <div class="mt-3">
        <a href="manage_tenders.php" class="btn btn-secondary">🔙 Back to Manage Tenders</a>
    </div>
</body>
</html>
