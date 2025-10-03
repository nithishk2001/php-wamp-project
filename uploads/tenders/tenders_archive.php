<?php 
session_start();
require_once '../../includes/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government of Tamil Nadu | Tenders in Archive</title>

    <!-- Bootstrap & Custom CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/eprocurement/assets/css/archive.css?v=<?= time(); ?>"> 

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
            max-width: 1100px;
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
        <h3 class="text-center">Tenders in Archive</h3>
        <p class="text-center">Search for archived tenders by entering details below.</p>
        
        <form action="tenders_archive.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Tender ID</label>
                <input type="text" name="tender_id" class="form-control" placeholder="Enter Tender ID">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Keyword</label>
                <input type="text" name="keyword" class="form-control" placeholder="Enter keyword (Title/Ref No.)">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Enter Captcha</label>
                <div class="d-flex">
                    <input type="text" id="captcha" name="captcha" class="form-control" required>
                    <button type="button" class="btn btn-outline-secondary ms-2" onclick="refreshCaptcha()">🔄 Refresh</button>
                </div>
            </div>

            <p class="text-muted">Provide Captcha and click on Search button to list By Tenders in Archive.</p>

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
        <h4 class="text-center">Archived Tenders</h4>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>S.No</th>
                    <th>e-Published Date</th>
                    <th>Closing Date</th>
                    <th>Opening Date</th>
                    <th>Title & Ref.No./Tender ID</th>
                    <th>Name of Dept./Orgn.</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Check if form submitted
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $tender_id = $_POST['tender_id'] ?? '';
                    $keyword = $_POST['keyword'] ?? '';
                    
                    $query = "SELECT * FROM tenders WHERE closing_date < CURDATE()"; // Archived tenders
                    
                    if (!empty($tender_id)) {
                        $query .= " AND id = '$tender_id'";
                    }

                    if (!empty($keyword)) {
                        $query .= " AND (title LIKE '%$keyword%' OR id LIKE '%$keyword%')";
                    }

                    $query .= " ORDER BY closing_date DESC";
                    $result = mysqli_query($conn, $query);
                    
                    $sn = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$sn}</td>
                                <td>{$row['created_at']}</td>
                                <td>{$row['closing_date']}</td>
                                <td>{$row['closing_date']}</td>
                                <td>{$row['title']} (Ref No: {$row['id']})</td>
                                <td>{$row['organisation_name']}</td>
                              </tr>";
                        $sn++;
                    }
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
