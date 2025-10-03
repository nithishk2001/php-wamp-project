<?php
session_start();
require_once '../../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $location = trim($_POST['location']);
    $captcha_input = trim($_POST['captcha']);

    // Validate captcha
    if ($captcha_input !== $_SESSION['captcha']) {
        echo "<script>alert('Invalid captcha! Please try again.'); window.history.back();</script>";
        exit;
    }

    // Prevent SQL injection
    $location = mysqli_real_escape_string($conn, $location);
    
    $query = "SELECT * FROM tenders WHERE location LIKE '%$location%'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        echo "<h2>Results for '$location'</h2>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<p>Tender: " . htmlspecialchars($row['title']) . " - Location: " . htmlspecialchars($row['location']) . "</p>";
        }
    } else {
        echo "<p>No tenders found for '$location'.</p>";
    }
}
?>
