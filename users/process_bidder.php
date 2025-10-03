<?php
session_start();
include("../includes/db_connect.php"); // Ensure this file exists and correctly connects to the database

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate CAPTCHA
    if (!isset($_SESSION['captcha_text']) || $_POST['captcha'] != $_SESSION['captcha_text']) {
        echo "<script>alert('Invalid CAPTCHA. Please try again!'); window.history.back();</script>";
        exit();
    }

    // Collect & Trim Form Inputs
    $login_id = trim($_POST['login_id']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $company_name = trim($_POST['company_name']);
    $preferential = isset($_POST['preferential']) ? 1 : 0;
    $reg_number = trim($_POST['reg_number']);
    $address = trim($_POST['address']);
    $directors = trim($_POST['directors']);
    $bidder_type = trim($_POST['bidder_type']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $postal_code = trim($_POST['postal_code']);
    $pan_number = trim($_POST['pan_number']);
    $establishment_year = trim($_POST['establishment_year']);
    $business_nature = trim($_POST['business_nature']);
    $legal_status = trim($_POST['legal_status']);
    $company_category = trim($_POST['company_category']);
    $title = trim($_POST['title']);
    $contact_name = trim($_POST['contact_name']);
    $dob = trim($_POST['dob']);
    $designation = trim($_POST['designation']);
    $phone = trim($_POST['phone']);

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format!'); window.history.back();</script>";
        exit();
    }

    // Validate mobile number (Indian format: 10 digits, starts with 6-9)
    if (!preg_match('/^[6-9]\d{9}$/', $mobile)) {
        echo "<script>alert('Invalid mobile number!'); window.history.back();</script>";
        exit();
    }

    // Validate postal code (6 digits)
    if (!preg_match('/^\d{6}$/', $postal_code)) {
        echo "<script>alert('Invalid postal code!'); window.history.back();</script>";
        exit();
    }

    // Validate PAN number (Example: ABCDE1234F)
    if (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $pan_number)) {
        echo "<script>alert('Invalid PAN number!'); window.history.back();</script>";
        exit();
    }

    // Validate DOB format (YYYY-MM-DD)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
        echo "<script>alert('Invalid Date of Birth format! Please use YYYY-MM-DD.'); window.history.back();</script>";
        exit();
    }

    // Insert into `bidders` table
    $stmt = $conn->prepare("INSERT INTO bidders 
        (login_id, email, mobile, company_name, preferential, reg_number, address, directors, bidder_type, city, state, postal_code, pan_number, establishment_year, business_nature, legal_status, company_category, title, contact_name, dob, designation, phone) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        error_log("MySQL Prepare Error: " . $conn->error);
        echo "<script>alert('Database Error! Please try again later.'); window.history.back();</script>";
        exit();
    }

    $stmt->bind_param("ssssisssssssssssssssss", 
        $login_id, $email, $mobile, $company_name, $preferential, $reg_number, $address, $directors, $bidder_type, 
        $city, $state, $postal_code, $pan_number, $establishment_year, $business_nature, $legal_status, 
        $company_category, $title, $contact_name, $dob, $designation, $phone
    );

    if ($stmt->execute()) {
        $_SESSION["captcha_text"] = rand(1000, 9999); // Reset CAPTCHA after successful submission
        echo "<script>alert('Bidder Registered Successfully!'); window.location.href='../users/bidder_enrollment.php';</script>";
    } else {
        error_log("MySQL Execute Error: " . $stmt->error);
        echo "<script>alert('Registration failed! Please try again later.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
