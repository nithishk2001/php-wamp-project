<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);


// Generate a new CAPTCHA if not set
if (!isset($_SESSION["captcha"])) {
    $_SESSION["captcha"] = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789"), 0, 6);
}

$conn = new mysqli("localhost", "root", "", "tenders");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $captcha = $_POST['captcha'] ?? '';

    // Validate CAPTCHA
    if ($captcha !== $_SESSION["captcha"]) {
        $_SESSION["captcha"] = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789"), 0, 6);
        echo "<script>alert('Incorrect Captcha!'); window.location.href='bidder_enrollment.php';</script>";
        exit;
    }

    // Collect form data
    $login_id = $_POST['login_id'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $company_name = $_POST['company_name'];
    $preferential = isset($_POST['preferential']) ? 1 : 0;
    $reg_number = $_POST['reg_number'];
    $address = $_POST['address'];
    $directors = $_POST['directors'];
    $bidder_type = $_POST['bidder_type'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $postal_code = $_POST['postal_code'];
    $pan_number = $_POST['pan_number'];
    $establishment_year = $_POST['establishment_year'];
    $business_nature = $_POST['business_nature'];
    $legal_status = $_POST['legal_status'];
    $company_category = $_POST['company_category'];
    $title = $_POST['title'];
    $contact_name = $_POST['contact_name'];
    $dob = $_POST['dob'];
    $designation = $_POST['designation'];
    $phone = $_POST['phone'];

    // Prepared statement for security
    $stmt = $conn->prepare("INSERT INTO bidders (login_id, email, mobile, company_name, preferential, reg_number, address, directors, bidder_type, city, state, postal_code, pan_number, establishment_year, business_nature, legal_status, company_category, title, contact_name, dob, designation, phone) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssissssssisssssssss", $login_id, $email, $mobile, $company_name, $preferential, $reg_number, $address, $directors, $bidder_type, $city, $state, $postal_code, $pan_number, $establishment_year, $business_nature, $legal_status, $company_category, $title, $contact_name, $dob, $designation, $phone);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Registration successful!";
        header("Location: success.php"); // Redirect to success page
        exit();
    } else {
        $_SESSION['error_message'] = "Registration failed.";
        header("Location: bidder_enrollment.php"); // Stay on the same page
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bidder Enrollment - Tamil Nadu eTender</title>
    <link rel="stylesheet" href=".../eprocurement/assets/css/bidder.css?v=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* General Styles */
body {
    font-family: 'Roboto', sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    padding: 0;
}

/* Header */
header {
    background-color: #0056b3;
    color: #fff;
    padding: 15px 20px;
    text-align: center;
}

.logo-container {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.logo {
    height: 60px;
}

/* Form Container */
.form-container {
    max-width: 800px;
    background: #fff;
    margin: 20px auto;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
}

/* Form Headings */
h2 {
    text-align: center;
    color: #333;
}

/* Fieldset Styling */
fieldset {
    border: 2px solid #ddd;
    border-radius: 5px;
    padding: 15px;
    margin-bottom: 20px;
    background: #f9f9f9;
}

legend {
    font-weight: bold;
    color: #0056b3;
}

/* Labels */
label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
    color: #333;
}

/* Input Fields */
input, select, textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
}

textarea {
    height: 80px;
}

/* Small Text */
small {
    font-size: 12px;
    color: #666;
}

/* Captcha Section */
.captcha-box {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 5px;
}

.captcha-text {
    font-weight: bold;
    font-size: 18px;
    color: #d9534f;
    background: #f1f1f1;
    padding: 5px 10px;
    border-radius: 5px;
}

button.refresh-captcha {
    border: none;
    background: #28a745;
    color: #fff;
    font-size: 14px;
    padding: 5px 10px;
    border-radius: 5px;
    cursor: pointer;
}

button.refresh-captcha:hover {
    background: #218838;
}

/* Submit Button */
.submit-btn {
    width: 100%;
    background-color: #007bff;
    color: #fff;
    font-size: 18px;
    padding: 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 15px;
}

.submit-btn:hover {
    background-color: #0056b3;
}

/* Footer */
footer {
    text-align: center;
    padding: 15px;
    background: #343a40;
    color: #fff;
    font-size: 14px;
    margin-top: 20px;
}

    </style>
</head>
<body>

    <header>
        <div class="logo-container">
            <img src="/ETender/assets/images/Reg.webp" alt="Logo" class="logo">
            <h1>E-Tender System</h1>
        </div>
    </header>

    <main>
        <div class="form-container">
            <h2>Bidder Registration Portal</h2>
            <form action="/ETender/users/process_bidder.php" method="POST">

                
                <!-- Login Information -->
                <fieldset>
                    <legend>🔑 Login Information</legend>
                    <label>Login ID *</label>
                    <input type="email" name="login_id" placeholder="abc@xyz.com" required>
                    <small>(Login ID cannot be changed once registered.)</small>

                    <label>Correspondence Email *</label>
                    <input type="email" name="email" required>
                    <small>(Email ID can be the same as your Login ID.)</small>

                    <label>Mobile *</label>
                    <input type="text" name="mobile" placeholder="+91 XXXXXXXXXX" required>
                    <small>(Ensure this number is correct for verification codes.)</small>
                </fieldset>

                <!-- Company Details -->
                <fieldset>
                    <legend>🏢 Company Details</legend>
                    <label>Company Name / Licence Holder Name *</label>
                    <input type="text" name="company_name" required>

                    <label>Preferential Bidder</label>
                    <input type="checkbox" name="preferential"> Yes

                    <label>Registration Number *</label>
                    <input type="text" name="reg_number" required>

                    <label>Registered Address *</label>
                    <textarea name="address" required></textarea>

                    <label>Name of Partners / Directors</label>
                    <textarea name="directors"></textarea>

                    <label>Bidder Type *</label>
                    <select name="bidder_type" required>
                        <option value="Indian">Indian</option>
                        <option value="Foreign">Foreign</option>
                    </select>

                    <label>City *</label>
                    <input type="text" name="city" required>

                    <label>State *</label>
                    <select name="state" required>
                        <option value="">- Select -</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                        <option value="Karnataka">Karnataka</option>
                        <option value="Kerala">Kerala</option>
                    </select>

                    <label>Postal Code *</label>
                    <input type="text" name="postal_code" required>

                    <label>PAN Number *</label>
                    <input type="text" name="pan_number" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" required>
                    <small>Example: AESTG2458A</small>

                    <label>Establishment Year</label>
                    <input type="text" name="establishment_year" value="2025" readonly>

                    <label>Nature of Business *</label>
                    <input type="text" name="business_nature" required>

                    <label>Legal Status *</label>
                    <select name="legal_status" required>
                        <option value="">- Select -</option>
                        <option value="Private Ltd">Private Ltd</option>
                        <option value="Public Ltd">Public Ltd</option>
                        <option value="Proprietorship">Proprietorship</option>
                    </select>

                    <label>Company Category *</label>
                    <select name="company_category" required>
                        <option value="">- Select -</option>
                        <option value="Manufacturing">Manufacturing</option>
                        <option value="Service Provider">Service Provider</option>
                    </select>
                </fieldset>

                <!-- Contact Details -->
                <fieldset>
                    <legend>📞 Contact Details</legend>
                    <label>Title *</label>
                    <select name="title" required>
                        <option value="Mr">Mr.</option>
                        <option value="Ms">Ms.</option>
                        <option value="Dr">Dr.</option>
                    </select>

                    <label>Contact Name *</label>
                    <input type="text" name="contact_name" required>

                    <label>Date of Birth *</label>
                    <input type="date" name="dob" required>

                    <label>Designation</label>
                    <input type="text" name="designation">

                    <label>Phone *</label>
                    <input type="text" name="phone" placeholder="+91 044 22272449" required>
                    <form action="/ETender/users/process_bidder.php" method="POST">
                    <!-- CAPTCHA Section -->
<fieldset>
    <legend>🔢 CAPTCHA Verification</legend>
    <label>Enter CAPTCHA:</label>
    <span id="captcha-text"><?php echo isset($_SESSION["captcha_text"]) ? $_SESSION["captcha_text"] : ''; ?></span>
    <input type="text" id="captcha-input" name="captcha" required>
    <button type="button" onclick="refreshCaptcha()">Refresh CAPTCHA</button>
    <small id="captcha-error" style="color: red; display: none;">Incorrect CAPTCHA!</small>
</fieldset>

        <!-- Final Submit Button -->
        
    </form>

    <script>
    function refreshCaptcha() {
        fetch('/ETender/Captcha/refresh_captcha.php')
            .then(response => response.text())
            .then(data => {
                document.getElementById('captcha-text').textContent = data;
            });
    }

    // Validate CAPTCHA before form submission
    function validateCaptcha() {
        let enteredCaptcha = document.getElementById('captcha-input').value;
        let actualCaptcha = document.getElementById('captcha-text').textContent;

        if (enteredCaptcha !== actualCaptcha) {
            document.getElementById('captcha-error').style.display = "block";
            return false; // Prevent form submission
        }
        return true; // Allow form submission
    }
    </script>
                
                <button type="submit" class="submit-btn">Submit</button>
            </form>
        </div>
    </main>

    <footer>
        <p>Visitor No: 6644721</p>
        <p>Contents maintained by Tamil Nadu Government.</p>
        <p>&copy; 2025 Tenders NIC, All rights reserved.</p>
    </footer>

    <script>
        function refreshCaptcha() {
            fetch('/ETender/Captcha/refresh_captcha.php')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('captcha-text').innerText = data;
                })
                .catch(error => console.error('Error refreshing captcha:', error));
        }
    </script>

</body>
</html>
