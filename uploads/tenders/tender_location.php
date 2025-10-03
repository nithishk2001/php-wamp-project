<?php 
session_start();
require_once '../../includes/db_connect.php';

// Function to generate captcha
function generateCaptcha() {
    return substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789"), 0, 6);
}

// Generate a new captcha if not already set
if (!isset($_SESSION["captcha"])) {
    $_SESSION["captcha"] = generateCaptcha();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government of Tamil Nadu | Tender Location Search</title>

    <!-- Bootstrap & Custom CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/eprocurement/assets/css/location.css?v=<?= time(); ?>"> 

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
        }
        .header {
            background: #003366;
            color: white;
            padding: 15px 0;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-weight: bold;
            font-size: 1.8rem;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .footer {
            background: #003366;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 30px;
        }
        .btn-primary {
            background-color: #0056b3;
            border: none;
        }
        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }
        .captcha-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .captcha-text {
            font-size: 20px;
            font-weight: bold;
            background: #f1f1f1;
            padding: 5px 10px;
            border-radius: 5px;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>

    <header class="header">
        <h1>Government of Tamil Nadu</h1>
        <p>Public Procurement Portal - Tender Location Search</p>
    </header>

    <div class="container">
        <h3 class="text-center">Search Tender By Location</h3>
        <p class="text-center">Find tenders in your area by entering a location below.</p>
        
        <form action="search_location.php" method="POST">
            <div class="mb-3">
                <label for="location" class="form-label fw-bold">Enter City/Location *</label>
                <input type="text" id="location" name="location" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="captcha" class="form-label fw-bold">Enter Captcha *</label>
                <div class="captcha-box">
                    <span class="captcha-text" id="captcha-text"><?php echo $_SESSION["captcha"]; ?></span>
                    <button type="button" class="btn btn-outline-secondary" onclick="refreshCaptcha()">🔄</button>
                </div>
                <input type="text" id="captcha" name="captcha" class="form-control mt-2" required>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Search</button>
                <button type="reset" class="btn btn-secondary">Clear</button>
            </div>
        </form>

        <div class="text-center mt-3">
            <button class="btn btn-outline-secondary" onclick="window.history.back()">⬅ Back</button>
        </div>
    </div>

    <footer class="footer">
        <p>Visitor No: 6644721</p>
        <p>Contents owned and maintained by concerned Departments in coordination with Finance & IT Department, Government of Tamil Nadu</p>
        <p>Designed, Developed, and Hosted by National Informatics Centre</p>
        <p>&copy; 2025 Government of Tamil Nadu, All rights reserved.</p>
    </footer>

    <script>
        function refreshCaptcha() {
            fetch('refresh_captcha.php')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('captcha-text').innerText = data;
                })
                .catch(error => console.error('Error refreshing captcha:', error));
        }
    </script>

</body>
</html>
