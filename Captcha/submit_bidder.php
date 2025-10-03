<?php
session_start();
$conn = new mysqli("localhost", "root", "", "tenders");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $captcha = $_POST['captcha'] ?? '';

    // Validate CAPTCHA
    if ($captcha != $_SESSION["captcha"]) {
        echo "<script>alert('Incorrect Captcha! Please try again.'); window.location.href='bidder_enrollment.php';</script>";
        exit;
    }

    // Reset CAPTCHA after successful submission
    $_SESSION["captcha"] = rand(1, 10) + rand(1, 10);

    // Collect form data
    $stmt = $conn->prepare("INSERT INTO bidders (login_id, email, mobile, company_name) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['login_id'], $_POST['email'], $_POST['mobile'], $_POST['company_name']);

    if ($stmt->execute()) {
        echo "<script>alert('Bidder Registered Successfully!'); window.location.href='bidder_enrollment.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>
