<?php 
session_start();
require_once '../../includes/db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government of Tamil Nadu | Tender Search by Organisation</title>

    <!-- Bootstrap & Custom CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/eprocurement/assets/css/organisation.css?v=<?= time(); ?>"> 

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
            max-width: 700px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .table-container {
            max-width: 900px;
            margin: auto;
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
    </style>
</head>
<body>

    <header class="header">
        <h1>Government of Tamil Nadu</h1>
        <p>Public Procurement Portal</p>
    </header>

    <div class="container">
        <h3 class="text-center">Tender Search By Organisation</h3>
        <p class="text-center">Find tenders by selecting the organisation below.</p>
        
        <form action="search_organisation.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Tender Category</label>
                <select name="tender_category" class="form-control">
                    <option value="">- Select -</option>
                    <option value="Works">Works</option>
                    <option value="Goods">Goods</option>
                    <option value="Services">Services</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Product Category</label>
                <select name="product_category" class="form-control">
                    <option value="">- Select -</option>
                    <option value="Construction">Construction</option>
                    <option value="Electrical">Electrical</option>
                    <option value="IT">IT</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tender Expiry</label>
                <select name="tender_expiry" class="form-control">
                    <option value="">- Select -</option>
                    <option value="Upcoming">Upcoming</option>
                    <option value="Expired">Expired</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Enter Captcha</label>
                <div class="d-flex">
                    <input type="text" id="captcha" name="captcha" class="form-control" required>
                    <button type="button" class="btn btn-outline-secondary ms-2" onclick="refreshCaptcha()">🔄 Refresh</button>
                </div>
            </div>

            <p class="text-muted">Provide Captcha and click on Search button to list tenders by Organisation.</p>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Search</button>
                <button type="reset" class="btn btn-secondary">Clear</button>
            </div>
        </form>

        <div class="text-center mt-3">
            <a href="dashboard.php" class="btn btn-outline-secondary">⬅ Back</a>
        </div>
    </div>

    <div class="table-container mt-4">
        <h4 class="text-center">Tenders by Organisation</h4>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>S.No</th>
                    <th>Organisation Name</th>
                    <th>Tender Count</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch data from database
                $query = "SELECT organisation_name, COUNT(*) as tender_count FROM tenders GROUP BY organisation_name";
                $result = mysqli_query($conn, $query);
                $sn = 1;
                
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$sn}</td>
                            <td>{$row['organisation_name']}</td>
                            <td>{$row['tender_count']}</td>
                          </tr>";
                    $sn++;
                }
                ?>
            </tbody>
        </table>
    </div>

    <footer class="footer">
        <p>Visitor No: 6644721</p>
        <p>Contents owned and maintained by concerned Departments in coordination with Finance & IT Department, Government of Tamil Nadu</p>
        <p>Designed, Developed, and Hosted by National Informatics Centre</p>
        <p>&copy; 2025 Government of Tamil Nadu, All rights reserved.</p>
    </footer>

    <script>
        function refreshCaptcha() {
            document.getElementById('captcha').value = ''; // Clear input
            alert('New captcha generated! (Implement server-side logic)');
        }
    </script>

</body>
</html>
