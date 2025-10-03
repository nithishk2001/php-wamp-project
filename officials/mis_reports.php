<?php 
session_start();
require_once '../includes/db_connect.php'; // Ensure DB connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MIS Reports Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css"> <!-- Custom CSS -->
</head>
<body>
    <div class="container mt-5">
        <div class="card mx-auto" style="max-width: 400px;">
            <div class="card-header bg-dark text-white text-center">
                <h4>Welcome to MIS Reports</h4>
            </div>
            <div class="card-body">
                <form action="mis_reports_auth.php" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="captcha" class="form-label">Enter the Captcha</label>
                        <div class="d-flex align-items-center">
                            <input type="text" id="captcha" name="captcha" class="form-control me-2" required>
                            <button type="button" class="btn btn-secondary">Refresh</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <p class="mt-3 text-center text-muted">Note: Verification Code sent to Registered Email ID/Mobile Number</p>
            </div>
        </div>
    </div>
</body>
</html>
