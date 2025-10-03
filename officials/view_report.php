<?php
include '../includes/auth_check.php';
checkRole(['official']); // Only allow officials
// Only allow officials
if ($_SESSION['role'] !== 'official') {
    header("Location: ../dashboard.php"); // Redirect non-officials
    exit;
}
?>

<h2>View Reports</h2>
<p>Only government officials can see this data.</p>
