<?php
session_start();
include '../includes/db_connect.php';

// Only allow admins
if ($_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Ensure the uploads folder exists
$upload_dir = "../uploads/tenders/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $closing_date = $_POST['closing_date'];
    $file_path = null;

    // ✅ Handle File Upload
    if (isset($_FILES['tender_document']) && $_FILES['tender_document']['error'] == 0) {
        $file_name = basename($_FILES['tender_document']['name']);
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $allowed_types = ['pdf', 'doc', 'docx'];

        // ✅ Validate File Type
        if (!in_array(strtolower($file_ext), $allowed_types)) {
            echo "❌ Invalid file type. Only PDF, DOC, and DOCX are allowed.";
            exit;
        }

        // ✅ Move file to upload directory
        $new_file_name = uniqid("tender_") . "." . $file_ext;
        $file_path = $upload_dir . $new_file_name;
        if (!move_uploaded_file($_FILES['tender_document']['tmp_name'], $file_path)) {
            echo "❌ Error uploading file.";
            exit;
        }

        // Store only relative path
        $file_path = "uploads/tenders/" . $new_file_name;
    }

    // ✅ Insert into database
    $stmt = $conn->prepare("INSERT INTO tenders (title, description, closing_date, file_path) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $description, $closing_date, $file_path);
    
    if ($stmt->execute()) {
        echo "✅ Tender added successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add New Tender</title>
</head>
<body>
    <h2>Add New Tender</h2>
    <form method="post" enctype="multipart/form-data">
        Title: <input type="text" name="title" required><br>
        Description: <textarea name="description" required></textarea><br>
        Closing Date: <input type="date" name="closing_date" required><br>
        Upload Tender Document (PDF/DOCX): <input type="file" name="tender_document" accept=".pdf,.doc,.docx" required><br>
        <input type="submit" value="Add Tender">
    </form>
    <a href="manage_tenders.php">🔙 Back to Manage Tenders</a>
</body>
</html>
